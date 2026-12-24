<?php

namespace App\Http\Controllers;

use App\Models\AdAccount;
use App\Models\Campaign;
use App\Models\CampaignInsight;
use App\Models\Client;
use App\Models\MetaConnection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with(['adAccount.metaBusiness', 'campaigns' => function ($q) {
            $q->select('id', 'client_id', 'spend', 'status');
        }])->withCount([
            'landingPages',
            'campaigns',
            'views',
            'clicks',
            'telegramEvents as joins_count' => function ($q) {
                $q->where('event_type', 'join');
            },
        ]);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('client_name', 'like', "%{$search}%")
                  ->orWhere('kx_code', 'like', "%{$search}%")
                  ->orWhere('industry', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $clients = $query->latest('id')->paginate(12)->withQueryString();
        $availableAdAccounts = AdAccount::with('metaBusiness')->orderBy('name')->get();
        $hasGlobalMetaConnection = MetaConnection::where('status', 'active')->exists();
        $categories = Client::categories();

        $legacyDbCandidate = null;
        if (
            auth()->user()?->role === 'owner' &&
            Client::count() <= 1 &&
            \App\Models\TelegramBot::count() === 0
        ) {
            $candidatePath = $this->resolveLegacyDomainDatabasePath();
            if ($candidatePath) {
                $legacyDbCandidate = [
                    'path' => $candidatePath,
                    'size_gb' => round(@filesize($candidatePath) / (1024 * 1024 * 1024), 2),
                ];
            }
        }

        return view('clients.index', compact('clients', 'availableAdAccounts', 'hasGlobalMetaConnection', 'categories', 'legacyDbCandidate'));
    }

    /**
     * Safely restore the SQLite database from the previous tracker.kirtnix.in domain folder.
     */
    public function restoreLegacyDatabase(Request $request)
    {
        abort_unless(auth()->user()?->role === 'owner', 403);

        $sourceDb = $this->resolveLegacyDomainDatabasePath();
        if (!$sourceDb) {
            return redirect()->route('clients.index')
                ->with('error', 'Legacy tracker.kirtnix.in database file was not found on this server.');
        }

        $destDb = (string) config('database.connections.sqlite.database');
        if (empty($destDb) || $destDb === ':memory:') {
            return redirect()->route('clients.index')
                ->with('error', 'Active SQLite database path is not configured for file restoration.');
        }

        $srcSize = (int) @filesize($sourceDb);
        $destDir = dirname($destDb);
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0775, true);
        }

        $freeSpace = @disk_free_space($destDir);
        if ($freeSpace !== false && $freeSpace < ($srcSize + 104857600)) {
            $freeGb = round($freeSpace / (1024 * 1024 * 1024), 2);
            $needGb = round(($srcSize + 104857600) / (1024 * 1024 * 1024), 2);
            return redirect()->route('clients.index')
                ->with('error', "Not enough free disk space to copy database ({$freeGb} GB free, {$needGb} GB needed). Please move it via Hostinger File Manager or SSH.");
        }

        @set_time_limit(0);
        @ignore_user_abort(true);

        $tempDb = $destDb . '.importing';
        if (!@copy($sourceDb, $tempDb) || (int) @filesize($tempDb) !== $srcSize) {
            @unlink($tempDb);
            return redirect()->route('clients.index')
                ->with('error', 'Failed to copy legacy database file cleanly. Please copy it manually in Hostinger File Manager.');
        }

        @chmod($tempDb, 0664);

        foreach (['-wal', '-shm'] as $suffix) {
            if (@file_exists($sourceDb . $suffix) && @filesize($sourceDb . $suffix) > 0) {
                @copy($sourceDb . $suffix, $destDb . $suffix);
                @chmod($destDb . $suffix, 0664);
            } elseif (@file_exists($destDb . $suffix)) {
                @unlink($destDb . $suffix);
            }
        }

        if (DB::transactionLevel() === 0) {
            DB::disconnect('sqlite');
        }

        if (!@rename($tempDb, $destDb)) {
            @unlink($tempDb);
            return redirect()->route('clients.index')
                ->with('error', 'Could not replace destination database file. Check folder permissions.');
        }

        @chmod($destDb, 0664);
        \Illuminate\Support\Facades\Cache::flush();

        return redirect()->route('clients.index')
            ->with('success', 'Purana database successfully restore ho gaya! Sabhi clients, landing pages aur Telegram bots wapas aa gaye hain.');
    }

    protected function resolveLegacyDomainDatabasePath(): ?string
    {
        $envOverride = env('LEGACY_DOMAIN_SQLITE_PATH');
        if (!empty($envOverride) && @file_exists($envOverride) && @filesize($envOverride) > 0) {
            return $envOverride;
        }

        if (DIRECTORY_SEPARATOR !== '/' || (!str_contains(base_path(), 'public_html') && !str_contains(base_path(), 'domains'))) {
            return null;
        }

        $candidate = dirname(dirname(base_path())) . '/tracker.kirtnix.in/data/database.sqlite';
        $currentDb = (string) config('database.connections.sqlite.database');

        if ($candidate !== $currentDb && @file_exists($candidate) && @filesize($candidate) > 1000000) {
            return $candidate;
        }

        return null;
    }

    public function create()
    {
        $count = Client::count() + 1;
        $suggestedKxCode = 'KX-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        while (Client::where('kx_code', $suggestedKxCode)->exists()) {
            $count++;
            $suggestedKxCode = 'KX-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        }
        $availableAdAccounts = AdAccount::with('metaBusiness')->orderBy('name')->get();
        $hasGlobalMetaConnection = MetaConnection::where('status', 'active')->exists();
        $categories = Client::categories();

        return view('clients.create', compact('suggestedKxCode', 'availableAdAccounts', 'hasGlobalMetaConnection', 'categories'));
    }

    public function store(Request $request)
    {
        if ($request->filled('kx_code')) {
            // Clean up any soft-deleted legacy record holding this code
            Client::withTrashed()->where('kx_code', trim($request->kx_code))->whereNotNull('deleted_at')->forceDelete();
        }

        $validated = $request->validate([
            'kx_code' => ['nullable', 'string', 'max:32', \Illuminate\Validation\Rule::unique('clients', 'kx_code')->whereNull('deleted_at')],
            'company_name' => ['required', 'string', 'max:255'],
            'client_name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'ad_account_id' => ['nullable', 'exists:ad_accounts,id'],
            'meta_ads_connected' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'status' => ['required', 'in:active,paused,archived'],
            'notes' => ['nullable', 'string'],
            'timezone' => ['nullable', 'string'],
        ]);

        if (!empty($validated['category']) && empty($validated['industry'])) {
            $validated['industry'] = $validated['category'];
        } elseif (!empty($validated['industry']) && empty($validated['category'])) {
            $validated['category'] = $validated['industry'];
        }

        if (empty($validated['kx_code'])) {
            $count = Client::count() + 1;
            $code = 'KX-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            while (Client::where('kx_code', $code)->exists()) {
                $count++;
                $code = 'KX-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
            $validated['kx_code'] = $code;
        }

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('clients/logos', 'public');
            $validated['logo_path'] = $path;
        }

        $adAccountId = $request->input('ad_account_id');
        $customAdAccountId = $request->input('custom_ad_account_id');

        if (!empty($customAdAccountId)) {
            $syncService = app(\App\Services\MetaSyncService::class);
            $fetchedAcc = $syncService->fetchAndSaveSingleAdAccount($customAdAccountId);
            if ($fetchedAcc) {
                $adAccountId = $fetchedAcc->id;
            }
        }

        $validated['ad_account_id'] = $adAccountId ?: null;
        $validated['meta_ads_connected'] = !empty($adAccountId) || $request->has('meta_ads_connected');

        if (!\Illuminate\Support\Facades\Schema::hasColumn('clients', 'category')) {
            try {
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE clients ADD COLUMN category VARCHAR(100) NULL DEFAULT 'Stock Market & Options Trading';");
                \Illuminate\Support\Facades\DB::statement("UPDATE clients SET category = industry WHERE (category IS NULL OR category = '') AND industry IS NOT NULL AND industry != '';");
            } catch (\Throwable $e) {
                unset($validated['category']);
            }
        }

        $client = Client::create($validated);

        if ($adAccountId) {
            AdAccount::where('id', $adAccountId)->update(['client_id' => $client->id]);
        }

        return redirect()->route('clients.show', $client)
            ->with('success', "Client {$client->company_name} ({$client->kx_code}) onboarded successfully.");
    }

    public function show(Client $client)
    {
        $client->load([
            'adAccount.metaBusiness',
            'adAccount.campaigns.insights',
            'landingPages' => fn($q) => $q->withCount(['views', 'clicks'])->with('ctas'),
            'campaigns',
            'telegramBots',
            'reports',
        ]);

        $fetchClientCounts = function () use ($client) {
            return [
                'viewsCount' => $client->views()->count(),
                'uniqueViewsCount' => $client->views()->where('is_unique', true)->count(),
                'clicksCount' => $client->clicks()->count(),
                'joinsCount' => $client->telegramEvents()->whereIn('event_type', ['join', 'join_request'])->count(),
                'leavesCount' => $client->telegramEvents()->where('event_type', 'leave')->count(),
            ];
        };

        $counts = app()->runningUnitTests()
            ? $fetchClientCounts()
            : Cache::store('file')->remember("client_show_counts:{$client->id}", 30, $fetchClientCounts);

        $viewsCount = $counts['viewsCount'];
        $uniqueViewsCount = $counts['uniqueViewsCount'];
        $clicksCount = $counts['clicksCount'];
        $joinsCount = $counts['joinsCount'];
        $leavesCount = $counts['leavesCount'];
        $recentTelegramEvents = $client->telegramEvents()->latest('event_time')->take(50)->get();
        $recentClicks = $client->clicks()->latest('clicked_at')->take(50)->get();

        // Scoped Meta Ads Account Details and Real Data Metrics
        $assignedAdAccount = $client->adAccount;
        $metaMetrics = [
            'connected' => false,
            'account_name' => 'Not Assigned',
            'account_id' => 'None',
            'business_name' => 'Not available from Meta',
            'currency' => 'INR',
            'currency_symbol' => '₹',
            'status' => 'Inactive',
            'timezone' => 'Asia/Kolkata',
            'last_sync' => 'Never',
            'spend_today' => 0.00,
            'spend_month' => 0.00,
            'spend_total' => 0.00,
            'clicks' => 0,
            'impressions' => 0,
            'reach' => 0,
            'leads' => 0,
            'ctr' => 0.00,
            'cpc' => 0.00,
            'cpm' => 0.00,
            'roas' => 0.00,
            'campaigns_count' => 0,
        ];

        if ($assignedAdAccount) {
            $metaMetrics = app(\App\Services\MetaSyncService::class)->getAdAccountMetrics($assignedAdAccount);
        }

        $ctr = $viewsCount > 0 ? round(($clicksCount / $viewsCount) * 100, 2) : 0.00;
        $joinRate = $clicksCount > 0 ? round(($joinsCount / $clicksCount) * 100, 2) : 0.00;
        $costPerJoin = $joinsCount > 0 ? round(($metaMetrics['spend_total'] ?? 0.00) / $joinsCount, 2) : 0.00;

        $availableAdAccounts = AdAccount::with('metaBusiness')->orderBy('name')->get();
        $hasGlobalMetaConnection = MetaConnection::where('status', 'active')->exists();

        return view('clients.show', compact(
            'client',
            'viewsCount',
            'uniqueViewsCount',
            'clicksCount',
            'joinsCount',
            'leavesCount',
            'recentTelegramEvents',
            'recentClicks',
            'ctr',
            'joinRate',
            'costPerJoin',
            'assignedAdAccount',
            'metaMetrics',
            'availableAdAccounts',
            'hasGlobalMetaConnection'
        ));
    }

    public function edit(Client $client)
    {
        $availableAdAccounts = AdAccount::with('metaBusiness')->orderBy('name')->get();
        $hasGlobalMetaConnection = MetaConnection::where('status', 'active')->exists();
        $categories = Client::categories();

        return view('clients.edit', compact('client', 'availableAdAccounts', 'hasGlobalMetaConnection', 'categories'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'kx_code' => ['required', 'string', 'max:32', \Illuminate\Validation\Rule::unique('clients', 'kx_code')->ignore($client->id)->whereNull('deleted_at')],
            'company_name' => ['required', 'string', 'max:255'],
            'client_name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'ad_account_id' => ['nullable', 'exists:ad_accounts,id'],
            'meta_ads_connected' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'status' => ['required', 'in:active,paused,archived'],
            'notes' => ['nullable', 'string'],
            'timezone' => ['nullable', 'string'],
        ]);

        if (!empty($validated['category']) && empty($validated['industry'])) {
            $validated['industry'] = $validated['category'];
        } elseif (!empty($validated['industry']) && empty($validated['category'])) {
            $validated['category'] = $validated['industry'];
        }

        if ($request->hasFile('logo')) {
            if ($client->logo_path && !str_starts_with($client->logo_path, 'assets/')) {
                Storage::disk('public')->delete($client->logo_path);
            }
            $path = $request->file('logo')->store('clients/logos', 'public');
            $validated['logo_path'] = $path;
        }

        $adAccountId = $request->input('ad_account_id');
        $customAdAccountId = $request->input('custom_ad_account_id');

        if (!empty($customAdAccountId)) {
            $syncService = app(\App\Services\MetaSyncService::class);
            $fetchedAcc = $syncService->fetchAndSaveSingleAdAccount($customAdAccountId);
            if ($fetchedAcc) {
                $adAccountId = $fetchedAcc->id;
            }
        }

        $validated['ad_account_id'] = $adAccountId ?: null;
        $validated['meta_ads_connected'] = !empty($adAccountId) || $request->has('meta_ads_connected');

        if (!\Illuminate\Support\Facades\Schema::hasColumn('clients', 'category')) {
            try {
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE clients ADD COLUMN category VARCHAR(100) NULL DEFAULT 'Stock Market & Options Trading';");
                \Illuminate\Support\Facades\DB::statement("UPDATE clients SET category = industry WHERE (category IS NULL OR category = '') AND industry IS NOT NULL AND industry != '';");
            } catch (\Throwable $e) {
                unset($validated['category']);
            }
        }

        $client->update($validated);

        if ($adAccountId) {
            AdAccount::where('id', $adAccountId)->update(['client_id' => $client->id]);
            AdAccount::where('client_id', $client->id)->where('id', '!=', $adAccountId)->update(['client_id' => null]);
        } else {
            AdAccount::where('client_id', $client->id)->update(['client_id' => null]);
        }

        return redirect()->route('clients.show', $client)
            ->with('success', "Client {$client->company_name} updated successfully.");
    }

    /**
     * Dedicated action to assign or change Meta Ad Account from client overview.
     */
    public function assignAdAccount(Request $request, Client $client)
    {
        $adAccountId = $request->input('ad_account_id');
        $customAdAccountId = $request->input('custom_ad_account_id');

        if (!empty($customAdAccountId)) {
            $syncService = app(\App\Services\MetaSyncService::class);
            $fetchedAcc = $syncService->fetchAndSaveSingleAdAccount($customAdAccountId);
            if ($fetchedAcc) {
                $adAccountId = $fetchedAcc->id;
            }
        }

        if ($adAccountId) {
            $adAccount = AdAccount::find($adAccountId);
            if ($adAccount) {
                $client->update([
                    'ad_account_id' => $adAccountId,
                    'meta_ads_connected' => true,
                ]);

                // Sync bi-directional reference
                AdAccount::where('id', $adAccountId)->update(['client_id' => $client->id]);
                AdAccount::where('client_id', $client->id)->where('id', '!=', $adAccountId)->update(['client_id' => null]);

                return back()->with('success', "Meta Ad Account '{$adAccount->name}' ({$adAccount->account_id}) assigned to {$client->company_name} successfully.");
            }
        }

        // Unassign Ad Account
        $client->update([
            'ad_account_id' => null,
            'meta_ads_connected' => false,
        ]);
        AdAccount::where('client_id', $client->id)->update(['client_id' => null]);

        return back()->with('success', "Meta Ad Account unassigned from {$client->company_name}.");
    }

    public function destroy(Client $client)
    {
        @set_time_limit(300);
        $name = $client->company_name;
        $clientId = $client->id;

        try {
            $isMysql = config('database.default') === 'mysql';
            $isSqlite = config('database.default') === 'sqlite';

            if ($isSqlite) {
                try {
                    $pdo = DB::connection()->getPdo();
                    if ($pdo) {
                        $pdo->setAttribute(\PDO::ATTR_TIMEOUT, 60);
                        $pdo->exec("PRAGMA busy_timeout = 60000;");
                        $pdo->exec("PRAGMA journal_mode = WAL;");
                        $pdo->exec("PRAGMA synchronous = NORMAL;");
                    }
                } catch (\Throwable $pe) {
                    // ignore
                }
            }

            if ($isMysql) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            }

            try {
                $landingPageIds = DB::table('landing_pages')->where('client_id', $clientId)->pluck('id')->all();
                $campaignIds = DB::table('campaigns')->where('client_id', $clientId)->pluck('id')->all();

                // 1. Delete associated Views, Clicks, and Sessions
                DB::table('landing_page_views')->where('client_id', $clientId)->delete();
                if (!empty($landingPageIds)) {
                    DB::table('landing_page_views')->whereIn('landing_page_id', $landingPageIds)->delete();
                }

                DB::table('cta_clicks')->where('client_id', $clientId)->delete();
                if (!empty($landingPageIds)) {
                    DB::table('cta_clicks')->whereIn('landing_page_id', $landingPageIds)->delete();
                }

                DB::table('tracking_sessions')->where('client_id', $clientId)->delete();
                if (!empty($landingPageIds)) {
                    DB::table('tracking_sessions')->whereIn('landing_page_id', $landingPageIds)->delete();
                }

                // 2. Delete CTAs, Invites & Landing Pages
                DB::table('ctas')->where('client_id', $clientId)->delete();
                if (!empty($landingPageIds)) {
                    DB::table('ctas')->whereIn('landing_page_id', $landingPageIds)->delete();
                }

                DB::table('telegram_invites')->where('client_id', $clientId)->delete();
                if (!empty($landingPageIds)) {
                    DB::table('telegram_invites')->whereIn('landing_page_id', $landingPageIds)->delete();
                }

                DB::table('landing_pages')->where('client_id', $clientId)->delete();

                // 3. Delete Campaign Insights & Campaigns
                if (!empty($campaignIds)) {
                    DB::table('campaign_insights')->whereIn('campaign_id', $campaignIds)->delete();
                }
                DB::table('campaigns')->where('client_id', $clientId)->delete();

                // 4. Delete Telegram Events (e.g. 124k+ rows) & Conversions
                DB::table('telegram_events')->where('client_id', $clientId)->delete();
                DB::table('conversions')->where('client_id', $clientId)->delete();

                // 5. Delete Telegram Channels & Bots
                DB::table('telegram_channels')->where('client_id', $clientId)->delete();
                DB::table('telegram_bots')->where('client_id', $clientId)->delete();

                // 6. Delete Reports & Notifications
                DB::table('reports')->where('client_id', $clientId)->delete();
                DB::table('notifications')->where('client_id', $clientId)->delete();

                // 7. Unassign Ad Accounts
                DB::table('ad_accounts')->where('client_id', $clientId)->update(['client_id' => null]);

                // 8. Delete the client permanently
                DB::table('clients')->where('id', $clientId)->delete();
            } finally {
                if ($isMysql) {
                    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
                }
            }

            return redirect()->route('clients.index')
                ->with('success', "Client '{$name}' and all associated tracking data, campaigns & landing pages removed successfully.");
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Failed to delete client {$clientId}: " . $e->getMessage());
            return redirect()->route('clients.index')
                ->with('error', "Could not delete client: " . $e->getMessage());
        }
    }
}

