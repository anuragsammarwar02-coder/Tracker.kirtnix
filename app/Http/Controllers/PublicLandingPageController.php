<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use App\Services\TrackingService;
use App\Services\MetaCapiService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class PublicLandingPageController extends Controller
{
    protected TrackingService $trackingService;
    protected MetaCapiService $metaCapiService;
    protected TelegramService $telegramService;

    public function __construct(
        TrackingService $trackingService,
        MetaCapiService $metaCapiService,
        TelegramService $telegramService
    ) {
        $this->trackingService = $trackingService;
        $this->metaCapiService = $metaCapiService;
        $this->telegramService = $telegramService;
    }

    public function show(string $slug, Request $request)
    {
        $loadPageData = function () use ($slug) {
            $landingPage = LandingPage::with(['ctas', 'client'])
                ->where('slug', $slug)
                ->where('is_active', true)
                ->firstOrFail();

            $channel = \App\Models\TelegramChannel::where('landing_page_id', $landingPage->id)
                ->where('is_active', true)
                ->first(['id', 'username', 'client_id', 'telegram_bot_id', 'telegram_chat_id']);
            if (!$channel && $landingPage->client_id) {
                $channel = \App\Models\TelegramChannel::where('client_id', $landingPage->client_id)
                    ->where('is_active', true)
                    ->latest('id')
                    ->first(['id', 'username', 'client_id', 'telegram_bot_id', 'telegram_chat_id']);
            }

            $channelDestination = null;
            if ($channel) {
                if (!empty($channel->username)) {
                    $channelDestination = 'https://t.me/' . ltrim($channel->username, '@');
                } else {
                    $channelDestination = \App\Models\TelegramInvite::where('telegram_channel_id', $channel->id)
                        ->where('status', 'active')
                        ->latest('id')
                        ->value('invite_link');
                }
            }

            return compact('landingPage', 'channel', 'channelDestination');
        };

        $cachedData = !app()->runningUnitTests()
            ? \Illuminate\Support\Facades\Cache::store('file')->remember('lp_pub_render_' . md5($slug), 60, $loadPageData)
            : $loadPageData();

        $landingPage = $cachedData['landingPage'];
        $channel = $cachedData['channel'];
        $channelDestination = $cachedData['channelDestination'];

        // 1. Resolve Visitor ID & Instant Pre-warmed Invite (<1ms from visitor cache or pool)
        $initialWebUrl = null;
        $initialDeepLink = null;
        $instantInvite = null;

        if (app()->runningUnitTests()) {
            $trackingData = $this->trackingService->recordLandingPageView($landingPage, $request);
            $visitorId = $trackingData['visitor_id'];
            $trackingSessionId = $trackingData['session']->id;
        } else {
            $visitorId = $this->trackingService->getVisitorId($request);
            $trackingSessionId = null;

            if ($this->trackingService->parseDeviceType($request->userAgent()) !== 'bot') {
                $instantInvite = $this->telegramService->getOrPreclaimInstantInvite($landingPage, $channel, $visitorId);
                if ($instantInvite) {
                    $initialWebUrl = $instantInvite['web_url'] ?? null;
                    $initialDeepLink = $instantInvite['deep_link'] ?? null;
                }
            }
        }

        // 2. Generate unique Meta Event ID for PageView deduplication with browser pixel
        $metaEventId = 'pv_' . Str::random(16) . '_' . time();

        // 3. Background post-response tasks (persist view/invite, refill channel pool, send CAPI PageView)
        if (app()->runningUnitTests()) {
            if (!empty($landingPage->meta_pixel_id) && !empty($landingPage->meta_access_token)) {
                $this->metaCapiService->sendEvent(
                    landingPage: $landingPage,
                    eventName: 'PageView',
                    eventId: $metaEventId,
                    request: $request,
                    customData: [
                        'page_title' => $landingPage->title,
                        'client' => $landingPage->client?->company_name,
                    ]
                );
            }
        } else {
            $trackingService = $this->trackingService;
            $telegramService = $this->telegramService;
            $metaCapiService = $this->metaCapiService;

            app()->terminating(function () use (
                $trackingService,
                $telegramService,
                $metaCapiService,
                $landingPage,
                $channel,
                $visitorId,
                $instantInvite,
                $metaEventId,
                $request
            ) {
                if (function_exists('litespeed_finish_request')) {
                    @litespeed_finish_request();
                } elseif (function_exists('fastcgi_finish_request')) {
                    @fastcgi_finish_request();
                }

                // Persist tracking view + claimed invite if server already handed out instant CTA link
                if ($instantInvite) {
                    try {
                        $td = $trackingService->recordLandingPageView($landingPage, $request);
                        if (!empty($instantInvite['needs_persist']) && !empty($instantInvite['invite_link'])) {
                            $telegramService->generateInviteLink(
                                $landingPage,
                                $td['session'],
                                $visitorId,
                                $instantInvite['invite_link']
                            );
                        }
                    } catch (\Throwable $e) {
                        // Non-fatal background persistence
                    }
                }

                // Always keep private channel pool topped up (3 ready-to-use links) for instant 0.01s loads
                if ($channel && empty($channel->username)) {
                    try {
                        $bot = $telegramService->resolveBotForChannel($channel, $landingPage);
                        $telegramService->refillInvitePool($channel, $bot, 3);
                    } catch (\Throwable $e) {
                        // Ignore Telegram pool refill errors
                    }
                }

                if (!empty($landingPage->meta_pixel_id) && !empty($landingPage->meta_access_token)) {
                    try {
                        $metaCapiService->sendEvent(
                            landingPage: $landingPage,
                            eventName: 'PageView',
                            eventId: $metaEventId,
                            request: $request,
                            customData: [
                                'page_title' => $landingPage->title,
                                'client' => $landingPage->client?->company_name,
                            ]
                        );
                    } catch (\Throwable $e) {
                        // Never crash on Graph API latency
                    }
                }
            });
        }

        // 4. Dynamically apply resolved Telegram Channel destination
        if ($channel && !empty($channelDestination)) {
            $landingPage->telegram_destination = $channelDestination;
        }

        // 5. Resolve CTAs for dynamic insertion into template
        $primaryCta = $landingPage->ctas->where('button_type', 'primary')->first() ?? $landingPage->ctas->first();
        $secondaryCta = $landingPage->ctas->where('button_type', 'secondary')->first() ?? $primaryCta;

        if ($channel && !empty($channelDestination)) {
            if ($primaryCta) $primaryCta->telegram_destination = $channelDestination;
            if ($secondaryCta) $secondaryCta->telegram_destination = $channelDestination;
        }

        $template = match (true) {
            !empty($landingPage->blocks_json) || $landingPage->template_type === 'visual_builder' => 'templates.visual_builder',
            $landingPage->template_type === 'gujarati_trader' => 'templates.gujarati_trader',
            default => 'templates.forex_focus',
        };

        // Queue 1-year visitor tracking cookie
        Cookie::queue('kx_visitor_id', $visitorId, 60 * 24 * 365);

        return response()->view($template, compact(
            'landingPage',
            'primaryCta',
            'secondaryCta',
            'metaEventId',
            'visitorId',
            'trackingSessionId',
            'initialWebUrl',
            'initialDeepLink'
        ));
    }
}
