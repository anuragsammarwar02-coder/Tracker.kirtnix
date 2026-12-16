<!DOCTYPE html>
<html lang="en" style="min-height: 100%; overflow-x: hidden; overflow-y: auto;">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  @php
    $theme = $landingPage->theme ?? 'midnight_blue';
    $isLight = in_array($theme, ['minimal_light', 'clean_white']);
    $isMidnight = ($theme === 'midnight_blue');
  @endphp
  <meta name="theme-color" content="{{ $isLight ? '#F8FAFC' : ($isMidnight ? '#070D18' : '#0B0F19') }}" />
  <meta name="description" content="{{ e($landingPage->hero_subheading ?? $landingPage->title) }}" />
  <title>{{ e($landingPage->title) }}</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/branding/favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"></noscript>
  <script>
    window.__KX_TW_CFG__ = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: { sans: ['"Plus Jakarta Sans"', 'Outfit', 'sans-serif'] },
          colors: { brand: { gold: '#F0C14B', yellow: '#EAB308', blue: '#2563EB', blueHover: '#1D4ED8' } }
        }
      }
    };
  </script>
  <script src="https://cdn.tailwindcss.com" defer onload="if(window.tailwind&&window.__KX_TW_CFG__){tailwind.config=window.__KX_TW_CFG__;}"></script>

  @if(!empty($landingPage->gtm_id))
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','{{ e($landingPage->gtm_id) }}');</script>
  <!-- End Google Tag Manager -->
  @endif

  @if(!empty($landingPage->meta_pixel_id))
  <!-- Meta Pixel Code (Software-Managed) -->
  <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '{{ e($landingPage->meta_pixel_id) }}');
    fbq('track', 'PageView', {}, {eventID: '{{ e($metaEventId ?? "") }}'});
  </script>
  <noscript>
    <img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id={{ e($landingPage->meta_pixel_id) }}&ev=PageView&noscript=1" alt="" />
  </noscript>
  <!-- End Meta Pixel Code -->
  @endif

  <style>
    html {
      scroll-behavior: smooth;
    }
    body {
      font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
      overflow-y: auto;
      min-height: 100vh;
    }
    .cta-btn-glow {
      box-shadow: 0 8px 24px rgba(37, 99, 235, 0.35);
      transition: transform 0.15s ease, filter 0.15s ease, box-shadow 0.15s ease;
    }
    .cta-btn-glow:hover {
      transform: translateY(-2px);
      filter: brightness(1.06);
      box-shadow: 0 12px 30px rgba(37, 99, 235, 0.45);
    }
    .cta-btn-glow:active {
      transform: translateY(0);
    }
    .cta-pill-glow {
      box-shadow: 0 0 28px rgba(37, 99, 235, 0.58), 0 4px 14px rgba(0, 0, 0, 0.35);
      transition: transform 0.15s ease, filter 0.15s ease, box-shadow 0.15s ease;
    }
    .cta-pill-glow:hover {
      transform: translateY(-2px);
      filter: brightness(1.08);
      box-shadow: 0 0 36px rgba(37, 99, 235, 0.72), 0 6px 18px rgba(0, 0, 0, 0.4);
    }
    .cta-pill-glow:active {
      transform: translateY(0);
    }
    /* Critical Zero-Blocking Layout & Utility CSS for Instant First Paint */
    *, ::before, ::after { box-sizing: border-box; border: 0 solid #e5e7eb; }
    body { margin: 0; }
    .min-h-screen { min-height: 100vh; }
    .flex { display: flex; }
    .inline-flex { display: inline-flex; }
    .grid { display: grid; }
    .flex-col { flex-direction: column; }
    .flex-wrap { flex-wrap: wrap; }
    .flex-1 { flex: 1 1 0%; }
    .shrink-0 { flex-shrink: 0; }
    .items-center { align-items: center; }
    .items-start { align-items: flex-start; }
    .justify-center { justify-content: center; }
    .justify-between { justify-content: space-between; }
    .grid-cols-1 { grid-template-columns: repeat(1, minmax(0, 1fr)); }
    .grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .gap-1\.5 { gap: 0.375rem; }
    .gap-2 { gap: 0.5rem; }
    .gap-2\.5 { gap: 0.625rem; }
    .gap-3 { gap: 0.75rem; }
    .w-full { width: 100%; }
    .w-2 { width: 0.5rem; }
    .h-2 { height: 0.5rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    .w-6 { width: 1.5rem; }
    .h-6 { height: 1.5rem; }
    .w-24 { width: 6rem; }
    .h-24 { height: 6rem; }
    .max-w-\[620px\] { max-width: 620px; }
    .max-w-md { max-width: 28rem; }
    .max-w-xl { max-width: 36rem; }
    .mx-auto { margin-left: auto; margin-right: auto; }
    .my-2 { margin-top: 0.5rem; margin-bottom: 0.5rem; }
    .mt-0\.5 { margin-top: 0.125rem; }
    .mt-1 { margin-top: 0.25rem; }
    .mt-1\.5 { margin-top: 0.375rem; }
    .mb-1 { margin-bottom: 0.25rem; }
    .mb-2 { margin-bottom: 0.5rem; }
    .px-2 { padding-left: 0.5rem; padding-right: 0.5rem; }
    .px-3 { padding-left: 0.75rem; padding-right: 0.75rem; }
    .px-3\.5 { padding-left: 0.875rem; padding-right: 0.875rem; }
    .px-4 { padding-left: 1rem; padding-right: 1rem; }
    .px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
    .py-1 { padding-top: 0.25rem; padding-bottom: 0.25rem; }
    .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
    .py-4 { padding-top: 1rem; padding-bottom: 1rem; }
    .py-6 { padding-top: 1.5rem; padding-bottom: 1.5rem; }
    .p-1\.5 { padding: 0.375rem; }
    .p-3\.5 { padding: 0.875rem; }
    .p-4 { padding: 1rem; }
    .pt-1 { padding-top: 0.25rem; }
    .pt-2 { padding-top: 0.5rem; }
    .pt-3 { padding-top: 0.75rem; }
    .pb-1 { padding-bottom: 0.25rem; }
    .pb-6 { padding-bottom: 1.5rem; }
    .space-y-1 > :not([hidden]) ~ :not([hidden]) { margin-top: 0.25rem; }
    .space-y-2 > :not([hidden]) ~ :not([hidden]) { margin-top: 0.5rem; }
    .space-y-2\.5 > :not([hidden]) ~ :not([hidden]) { margin-top: 0.625rem; }
    .space-y-3 > :not([hidden]) ~ :not([hidden]) { margin-top: 0.75rem; }
    .space-y-3\.5 > :not([hidden]) ~ :not([hidden]) { margin-top: 0.875rem; }
    .space-y-5 > :not([hidden]) ~ :not([hidden]) { margin-top: 1.25rem; }
    .rounded-full { border-radius: 9999px; }
    .rounded-xl { border-radius: 0.75rem; }
    .rounded-2xl { border-radius: 1rem; }
    .rounded-lg { border-radius: 0.5rem; }
    .border { border-width: 1px; }
    .border-2 { border-width: 2px; }
    .border-4 { border-width: 4px; }
    .text-center { text-align: center; }
    .text-2xl { font-size: 1.5rem; line-height: 2rem; }
    .text-base { font-size: 1rem; line-height: 1.5rem; }
    .text-sm { font-size: 0.875rem; line-height: 1.25rem; }
    .text-xs { font-size: 0.75rem; line-height: 1rem; }
    .text-\[11px\] { font-size: 11px; }
    .text-\[10px\] { font-size: 10px; }
    .text-\[9\.5px\] { font-size: 9.5px; }
    .font-black { font-weight: 900; }
    .font-extrabold { font-weight: 800; }
    .font-bold { font-weight: 700; }
    .font-semibold { font-weight: 600; }
    .font-medium { font-weight: 500; }
    .uppercase { text-transform: uppercase; }
    .italic { font-style: italic; }
    .tracking-tight { letter-spacing: -0.025em; }
    .tracking-wider { letter-spacing: 0.05em; }
    .leading-relaxed { line-height: 1.625; }
    .object-cover { object-fit: cover; }
    .fill-current { fill: currentColor; }
    .min-w-0 { min-width: 0; }
    .opacity-80 { opacity: 0.8; }
    .opacity-70 { opacity: 0.7; }
    .bg-\[\#F8FAFC\] { background-color: #F8FAFC; }
    .bg-\[\#F4F6F9\] { background-color: #F4F6F9; }
    .bg-\[\#0A0B0D\] { background-color: #0A0B0D; }
    .bg-\[\#12141A\] { background-color: #12141A; }
    .bg-\[\#0c1626\]\/85 { background-color: rgba(12, 22, 38, 0.85); }
    .bg-gradient-to-b { background-image: linear-gradient(to bottom, var(--tw-gradient-stops, #09152b, #060e1d, #03070f)); }
    .from-\[\#09152b\] { --tw-gradient-from: #09152b; --tw-gradient-stops: #09152b, #060e1d, #03070f; }
    .bg-gradient-to-r { background-image: linear-gradient(to right, #2563eb, #3b82f6); }
    .bg-blue-600 { background-color: #2563eb; }
    .bg-white { background-color: #ffffff; }
    .text-white { color: #ffffff; }
    .text-slate-900 { color: #0f172a; }
    .text-slate-600 { color: #475569; }
    .text-slate-500 { color: #64748b; }
    .text-slate-400 { color: #94a3b8; }
    .text-slate-300 { color: #cbd5e1; }
    .text-slate-200 { color: #e2e8f0; }
    .text-slate-100 { color: #f1f5f9; }
    .border-\[\#1e2f4d\]\/70 { border-color: rgba(30, 47, 77, 0.7); }
    .border-\[\#2A2E3A\] { border-color: #2A2E3A; }
    .border-slate-200\/90 { border-color: rgba(226, 232, 240, 0.9); }
    .divide-x > :not([hidden]) ~ :not([hidden]) { border-left-width: 1px; }
    .divide-slate-800 > :not([hidden]) ~ :not([hidden]) { border-color: #1e293b; }
    .divide-slate-200 > :not([hidden]) ~ :not([hidden]) { border-color: #e2e8f0; }
    @media (min-width: 640px) {
      .sm\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .sm\:w-28 { width: 7rem; }
      .sm\:h-28 { height: 7rem; }
      .sm\:px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
      .sm\:py-10 { padding-top: 2.5rem; padding-bottom: 2.5rem; }
      .sm\:p-4 { padding: 1rem; }
      .sm\:text-3xl { font-size: 1.875rem; line-height: 2.25rem; }
      .sm\:text-xl { font-size: 1.25rem; line-height: 1.75rem; }
      .sm\:text-base { font-size: 1rem; line-height: 1.5rem; }
      .sm\:text-sm { font-size: 0.875rem; line-height: 1.25rem; }
    }
    a { text-decoration: none; }
  </style>

  @if(!empty($landingPage->custom_css))
  <style>
    {!! strip_tags($landingPage->custom_css) !!}
  </style>
  @endif

  @include('templates.partials.anti_inspection')
</head>
<body class="{{ $theme === 'clean_white' ? 'bg-[#F8FAFC] text-slate-900' : ($theme === 'minimal_light' ? 'bg-[#F4F6F9] text-slate-900' : ($isMidnight ? 'bg-gradient-to-b from-[#09152b] via-[#060e1d] to-[#03070f] text-slate-100' : 'bg-[#0A0B0D] text-slate-100')) }} min-h-screen flex flex-col justify-between">

  @if(!empty($landingPage->gtm_id))
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ e($landingPage->gtm_id) }}"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  @endif

  @php
    $blocks = $landingPage->blocks_json ?: \App\Models\LandingPage::getDefaultBlocks($landingPage->brand_name, $landingPage->telegram_destination);
    $ctaUrl = $primaryCta ? route('public.cta_redirect', $primaryCta->tracking_token) : ($landingPage->telegram_destination ?: 'https://t.me/kirtnix');
    $ctaToken = $primaryCta?->tracking_token ?? ($landingPage->tracking_token ?? $landingPage->slug);
    $brand = $landingPage->brand_name ?: 'VIP Trading';
    $logo = !empty($landingPage->brand_logo_url) ? $landingPage->brand_logo_url : null;
    if (!$logo && is_array($blocks)) {
        foreach ($blocks as $b) {
            if (($b['type'] ?? '') === 'hero' && !empty($b['logo_url'])) {
                $logo = $b['logo_url'];
                break;
            }
        }
    }
  @endphp

  <!-- Main Scrollable Content Wrapper (Natural Height) -->
  <main class="w-full max-w-[620px] mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-5 flex-1">

    @foreach($blocks as $block)
      @php
        $type = $block['type'] ?? 'text';
      @endphp

      {{-- ================= 1. HERO BLOCK ================= --}}
      @if($type === 'hero')
        <section class="text-center space-y-3.5 pt-2 pb-1">

          {{-- Live Traders Status Pill --}}
          @if(!empty($block['live_traders_badge']))
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold {{ $isLight ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' }}">
              <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              <span>{{ e($block['live_traders_badge']) }}</span>
            </div>
          @endif

          {{-- Logo Avatar --}}
          @if($logo || !empty($block['logo_url']))
            <div class="flex justify-center my-2">
              <img 
                src="{{ e($block['logo_url'] ?? $logo) }}" 
                alt="{{ e($brand) }}" 
                width="112"
                height="112"
                fetchpriority="high"
                decoding="async"
                class="w-24 h-24 sm:w-28 sm:h-28 rounded-full object-cover {{ $isLight ? 'border-4 border-white shadow-lg bg-white ring-1 ring-slate-200' : ($isMidnight ? 'border-2 border-blue-400/40 shadow-xl shadow-blue-500/20 ring-2 ring-blue-500/30' : 'border-2 border-yellow-400/40 shadow-xl shadow-yellow-500/10') }}"
              >
            </div>
          @endif

          {{-- Brand Name / Channel Subheading --}}
          <div class="space-y-1">
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight {{ $isLight ? 'text-slate-900' : 'text-white' }}">
              {{ e($block['heading'] ?? $brand) }}
            </h1>
            @if(!empty($block['subheading']) || !empty($landingPage->hero_subheading))
              <p class="text-xs sm:text-sm {{ $isLight ? 'text-slate-600' : 'text-slate-300' }} max-w-md mx-auto leading-relaxed">
                {{ e($block['subheading'] ?? $landingPage->hero_subheading) }}
              </p>
            @endif
          </div>

          {{-- Rating Stars & Reviews --}}
          @if(!empty($block['rating_text']))
            <div class="flex items-center justify-center gap-1.5 text-xs font-bold text-amber-500">
              <span>⭐⭐⭐⭐⭐</span>
              <span class="{{ $isLight ? 'text-slate-600' : 'text-slate-300' }} font-semibold text-[11px]">
                {{ e($block['rating_text']) }}
              </span>
            </div>
          @endif

          {{-- Status / Redirect Countdown Pill --}}
          @if(!empty($block['badge']))
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-xl text-xs font-semibold {{ $isLight ? 'bg-blue-50 text-blue-700 border border-blue-200/80' : 'bg-yellow-400/10 text-yellow-400 border border-yellow-400/30' }}">
              <span>⚡</span>
              <span>{{ e($block['badge']) }}</span>
            </div>
          @endif

          @php
            $isPill = (($block['button_style'] ?? '') === 'pill') || $isMidnight || ($theme === 'clean_white');
          @endphp

          {{-- Primary CTA Button --}}
          <div class="pt-2">
            <a
              id="btn-join-telegram-hero"
              href="{{ $ctaUrl }}"
              data-kx-cta="1"
              data-kx-token="{{ $ctaToken }}"
              data-kx-fallback="{{ e($landingPage->telegram_destination) }}"
              class="{{ $isPill ? 'cta-pill-glow rounded-full' : 'cta-btn-glow rounded-xl' }} w-full flex items-center justify-center gap-2.5 px-6 py-4 font-extrabold text-sm sm:text-base text-white {{ $isLight ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-600' }} transition"
            >
              <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 00-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .38z"/></svg>
              <span>{{ e($block['button_text'] ?? 'Join Free on Telegram') }}</span>
            </a>
            @if(!empty($block['button_subtitle']))
              <p class="text-[11px] {{ $isLight ? 'text-slate-500' : 'text-slate-400' }} mt-1.5 font-medium">
                {{ e($block['button_subtitle']) }}
              </p>
            @endif
            @if(!empty($block['consent_text']))
              <p class="text-[10px] {{ $isLight ? 'text-slate-400' : 'text-slate-500' }} mt-1 italic">
                {{ e($block['consent_text']) }}
              </p>
            @endif
          </div>
        </section>

      {{-- ================= 2. STATS BLOCK ================= --}}
      @elseif($type === 'stats')
        <section class="p-3.5 sm:p-4 rounded-2xl {{ $isLight ? 'bg-white border border-slate-200/90 shadow-sm' : ($isMidnight ? 'bg-[#0c1626]/85 border border-[#1e2f4d]/70 shadow-lg' : 'bg-[#12141A] border border-[#2A2E3A]') }}">
          <div class="grid grid-cols-3 gap-2 text-center divide-x {{ $isLight ? 'divide-slate-200' : ($isMidnight ? 'divide-slate-800' : 'divide-slate-800') }}">
            @foreach(($block['stats'] ?? [['value' => '11K+', 'label' => 'MEMBERS'], ['value' => 'Daily', 'label' => 'MARKET UPDATES'], ['value' => 'Free', 'label' => 'ALWAYS']]) as $stat)
              <div class="px-2">
                <div class="text-base sm:text-xl font-black {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                  {{ e($stat['value'] ?? '') }}
                </div>
                <div class="text-[9.5px] sm:text-[11px] font-bold uppercase tracking-wider {{ $isLight ? 'text-slate-500' : 'text-slate-400' }} mt-0.5">
                  {{ e($stat['label'] ?? '') }}
                </div>
              </div>
            @endforeach
          </div>
        </section>

      {{-- ================= 3. FEATURES / BENEFITS GRID ================= --}}
      @elseif($type === 'features_grid')
        <section class="space-y-3 pt-2">
          @if(!empty($block['title']))
            <h2 class="text-sm sm:text-base font-extrabold text-center {{ $isLight ? 'text-slate-900' : 'text-white' }}">
              {{ e($block['title']) }}
            </h2>
          @endif
          @if(!empty($block['subtitle']))
            <p class="text-xs text-center {{ $isLight ? 'text-slate-500' : 'text-slate-400' }} -mt-1.5 mb-2">
              {{ e($block['subtitle']) }}
            </p>
          @endif

          @php
            $is2Col = (($block['grid_columns'] ?? null) == 2) || (count($block['cards'] ?? []) >= 4) || $isMidnight || ($theme === 'clean_white');
          @endphp

          <div class="{{ $is2Col ? 'grid grid-cols-1 sm:grid-cols-2 gap-3' : 'space-y-2.5' }}">
            @foreach(($block['cards'] ?? []) as $card)
              <div class="flex items-start gap-3 p-3.5 rounded-2xl {{ $isLight ? 'bg-white border border-slate-200/90 shadow-sm' : ($isMidnight ? 'bg-[#0c1626]/85 border border-[#1e2f4d]/70 shadow-md' : 'bg-[#12141A] border border-[#2A2E3A]') }} transition">
                @if(($card['icon'] ?? '') === '✓' || ($card['icon'] ?? '') === 'check')
                  <div class="w-5 h-5 rounded-full {{ $isLight ? 'bg-emerald-100 text-emerald-700 border border-emerald-300' : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' }} flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">
                    ✓
                  </div>
                @else
                  <div class="text-lg p-1.5 rounded-lg {{ $isLight ? 'bg-blue-50 text-blue-600' : 'bg-[#1A1D26] border border-[#2A2E3A]' }} shrink-0 flex items-center justify-center">
                    {{ $card['icon'] ?? '📊' }}
                  </div>
                @endif
                <div class="space-y-0.5 min-w-0 flex-1">
                  <h3 class="text-xs sm:text-sm font-bold {{ $isLight ? 'text-slate-900' : 'text-white' }}">
                    {{ e($card['title'] ?? '') }}
                  </h3>
                  @if(!empty($card['desc']))
                    <p class="text-[11px] {{ $isLight ? 'text-slate-500' : 'text-slate-400' }} leading-relaxed">
                      {{ e($card['desc']) }}
                    </p>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </section>

      {{-- ================= 4. HEADING + PARAGRAPH / TEXT ================= --}}
      @elseif($type === 'heading_text' || $type === 'text')
        <section class="p-4 sm:p-5 rounded-xl {{ $isLight ? 'bg-white border border-slate-200/80 shadow-sm' : 'bg-[#12141A] border border-[#2A2E3A]' }} space-y-2">
          @if(!empty($block['heading']))
            <h2 class="text-sm sm:text-base font-extrabold {{ $isLight ? 'text-slate-900' : 'text-yellow-400' }}">
              {{ e($block['heading']) }}
            </h2>
          @endif
          <div class="text-xs sm:text-sm {{ $isLight ? 'text-slate-600' : 'text-slate-300' }} leading-relaxed space-y-2">
            {!! nl2br(e($block['text'] ?? $block['content'] ?? '')) !!}
          </div>
        </section>

      {{-- ================= 5. IMAGE BLOCK ================= --}}
      @elseif($type === 'image')
        <section class="rounded-xl overflow-hidden {{ $isLight ? 'border border-slate-200 shadow-sm bg-white' : 'border border-[#2A2E3A] shadow-lg bg-[#12141A]' }}">
          <img src="{{ e($block['url'] ?? $block['image_url'] ?? '') }}" alt="{{ e($block['alt'] ?? 'Image') }}" loading="lazy" decoding="async" class="w-full h-auto object-cover max-h-96">
          @if(!empty($block['caption']))
            <p class="text-xs {{ $isLight ? 'text-slate-500 bg-slate-50' : 'text-slate-400 bg-[#12141A]' }} text-center py-2 border-t {{ $isLight ? 'border-slate-100' : 'border-[#2A2E3A]' }}">
              {{ e($block['caption']) }}
            </p>
          @endif
        </section>

      {{-- ================= 6. STANDALONE CTA BUTTON ================= --}}
      @elseif($type === 'cta_button')
        @php
          $isPillBtn = (($block['button_style'] ?? '') === 'pill') || $isMidnight || ($theme === 'clean_white');
        @endphp
        <section class="text-center py-2">
          @if(!empty($block['heading']))
            <h2 class="text-sm sm:text-base font-extrabold {{ $isLight ? 'text-slate-900' : 'text-white' }} mb-1">
              {{ e($block['heading']) }}
            </h2>
          @endif
          @if(!empty($block['subheading']))
            <p class="text-xs {{ $isLight ? 'text-slate-600' : 'text-slate-400' }} max-w-md mx-auto mb-2">
              {{ e($block['subheading']) }}
            </p>
          @endif
          <div>
            <a
              href="{{ $ctaUrl }}"
              data-kx-cta="1"
              data-kx-token="{{ $ctaToken }}"
              data-kx-fallback="{{ e($landingPage->telegram_destination) }}"
              class="{{ $isPillBtn ? 'cta-pill-glow rounded-full' : 'cta-btn-glow rounded-xl' }} w-full flex items-center justify-center gap-2.5 px-6 py-4 font-extrabold text-sm sm:text-base text-white {{ $isLight ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-600' }} transition"
            >
              <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 00-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .38z"/></svg>
              <span>{{ e($block['button_text'] ?? 'Join Free on Telegram') }}</span>
            </a>
            @if(!empty($block['button_subtitle']))
              <p class="text-[11px] {{ $isLight ? 'text-slate-500' : 'text-slate-400' }} mt-1.5">
                {{ e($block['button_subtitle']) }}
              </p>
            @endif
          </div>
        </section>

      {{-- ================= 7. TWO-COLUMN SECTION ================= --}}
      @elseif($type === 'two_column')
        <section class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 sm:p-5 rounded-xl {{ $isLight ? 'bg-white border border-slate-200/80 shadow-sm' : 'bg-[#12141A] border border-[#2A2E3A]' }}">
          <div class="space-y-1.5">
            @if(!empty($block['col1_heading']))
              <h3 class="text-xs sm:text-sm font-bold {{ $isLight ? 'text-blue-600' : 'text-yellow-400' }}">{{ e($block['col1_heading']) }}</h3>
            @endif
            <p class="text-xs {{ $isLight ? 'text-slate-600' : 'text-slate-300' }} leading-relaxed">{!! nl2br(e($block['col1_text'] ?? '')) !!}</p>
          </div>
          <div class="space-y-1.5">
            @if(!empty($block['col2_heading']))
              <h3 class="text-xs sm:text-sm font-bold {{ $isLight ? 'text-blue-600' : 'text-yellow-400' }}">{{ e($block['col2_heading']) }}</h3>
            @endif
            <p class="text-xs {{ $isLight ? 'text-slate-600' : 'text-slate-300' }} leading-relaxed">{!! nl2br(e($block['col2_text'] ?? '')) !!}</p>
          </div>
        </section>

      {{-- ================= 8. FAQ BLOCK ================= --}}
      @elseif($type === 'faq')
        <section class="space-y-2 pt-1">
          @if(!empty($block['title']))
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-center {{ $isLight ? 'text-slate-700' : 'text-slate-400' }}">
              {{ e($block['title']) }}
            </h2>
          @endif
          <div class="space-y-2">
            @foreach(($block['faqs'] ?? []) as $faq)
              <details class="group p-3.5 rounded-xl {{ $isLight ? 'bg-white border border-slate-200/80 shadow-sm open:border-blue-300' : 'bg-[#12141A] border border-[#2A2E3A] open:border-yellow-400/40' }} text-xs transition">
                <summary class="font-bold {{ $isLight ? 'text-slate-800' : 'text-slate-200' }} cursor-pointer list-none flex items-center justify-between">
                  <span>{{ e($faq['q'] ?? '') }}</span>
                  <span class="text-slate-400 group-open:rotate-180 transition-transform">▼</span>
                </summary>
                <div class="mt-2 pt-2 border-t {{ $isLight ? 'border-slate-100 text-slate-600' : 'border-slate-800 text-slate-400' }} leading-relaxed">
                  {{ e($faq['a'] ?? '') }}
                </div>
              </details>
            @endforeach
          </div>
        </section>

      {{-- ================= 9. DISCLAIMER BLOCK ================= --}}
      @elseif($type === 'disclaimer')
        <section class="space-y-2.5 pt-2 text-center text-xs leading-relaxed {{ $isLight ? 'text-slate-500' : 'text-slate-400' }}">
          @if(!empty($block['show_mini_brand']))
            @php
              $miniLogo = !empty($block['logo_url']) ? $block['logo_url'] : $logo;
              $miniBrand = !empty($block['brand_name']) ? $block['brand_name'] : $brand;
            @endphp
            <div class="flex items-center justify-center gap-2 font-bold text-xs {{ $isLight ? 'text-slate-800' : 'text-slate-200' }}">
              @if($miniLogo)
                <img src="{{ e($miniLogo) }}" alt="{{ e($miniBrand) }}" class="w-6 h-6 rounded-full object-cover">
              @endif
              <span>{{ e($miniBrand) }}</span>
            </div>
          @endif
          @if(!empty($block['title']))
            <strong class="{{ $isLight ? 'text-slate-700' : 'text-amber-400' }} uppercase tracking-wider block font-bold text-[10px]">
              {{ e($block['title']) }}
            </strong>
          @endif
          <div class="text-[10px] sm:text-[10.5px] leading-relaxed max-w-xl mx-auto opacity-80 space-y-2">
            {!! nl2br(e($block['text'] ?? '')) !!}
          </div>
        </section>

      {{-- ================= 10. FOOTER BLOCK ================= --}}
      @elseif($type === 'footer')
        <footer class="pt-3 pb-6 text-center text-xs {{ $isLight ? 'text-slate-500' : 'text-slate-500' }} space-y-2">
          @if(!empty($block['managed_by']))
            <div class="text-xs font-semibold {{ $isLight ? 'text-slate-600' : 'text-slate-400' }}">
              @if(!empty($block['managed_by_url']))
                @php
                  $managedByUrl = trim((string) $block['managed_by_url']);
                  if ($managedByUrl !== '' && !preg_match('~^(https?://|tg://|mailto:|tel:|/|#)~i', $managedByUrl)) {
                      $managedByUrl = 'https://' . ltrim($managedByUrl, '/');
                  }
                @endphp
                <a href="{{ $managedByUrl }}" target="_blank" rel="noopener noreferrer" data-kx-ignore="1" class="hover:underline hover:text-blue-400 transition inline-flex items-center gap-1.5">
                  {{ e($block['managed_by']) }}
                </a>
              @else
                <span class="inline-flex items-center gap-1.5">{{ e($block['managed_by']) }}</span>
              @endif
            </div>
          @endif
          @if(empty($block['hide_links']))
            <div class="flex justify-center flex-wrap gap-2.5 text-[11px] font-medium {{ $isLight ? 'text-slate-500' : 'text-slate-400' }} pt-1">
              <a href="{{ $ctaUrl }}" class="{{ $isLight ? 'hover:text-blue-600' : 'hover:text-yellow-400' }} transition" data-kx-cta="1">Telegram</a>
              <span>•</span>
              <a href="#privacy" class="hover:underline transition" onclick="openPolicyModal('privacy'); return false;">Privacy Policy</a>
              <span>•</span>
              <a href="#terms" class="hover:underline transition" onclick="openPolicyModal('terms'); return false;">Terms & Conditions</a>
            </div>
          @endif
          @if(!empty($block['copyright']))
            <p class="text-[10px] opacity-70">{{ e($block['copyright']) }}</p>
          @endif
        </footer>
      @endif

    @endforeach

  </main>

  <!-- Compliance Policy Modal (Passes Meta Destination Policy Crawler) -->
  <div id="policyModal" style="display: none; position: fixed; inset: 0; z-index: 99999; background: rgba(0,0,0,0.85); backdrop-filter: blur(6px); align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #12141a; border: 1px solid #2a2e3a; border-radius: 16px; max-width: 600px; width: 100%; max-height: 80vh; overflow-y: auto; padding: 24px; color: #e2e8f0; font-size: 13px; line-height: 1.6; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.5); text-align: left;">
      <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #2a2e3a; padding-bottom: 12px; margin-bottom: 16px;">
        <h3 id="policyModalTitle" style="font-size: 18px; font-weight: 700; color: #f0c14b;">Policy</h3>
        <button type="button" onclick="closePolicyModal()" style="background: none; border: none; color: #8b90a0; font-size: 24px; cursor: pointer; line-height: 1;">&times;</button>
      </div>
      <div id="policyModalContent">
        <!-- Injected via JavaScript -->
      </div>
      <div style="margin-top: 20px; text-align: right; border-top: 1px solid #2a2e3a; padding-top: 14px;">
        <button type="button" onclick="closePolicyModal()" style="background: #2a2e3a; color: #fff; border: none; padding: 8px 20px; border-radius: 8px; font-size: 13px; cursor: pointer; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>

  <script>
    function openPolicyModal(type) {
      var modal = document.getElementById('policyModal');
      var title = document.getElementById('policyModalTitle');
      var content = document.getElementById('policyModalContent');
      if (type === 'privacy') {
        title.innerText = 'Privacy Policy';
        content.innerHTML = '<p><strong>Last Updated: January 2026</strong></p>' +
          '<p style="margin-top:8px;">We value your privacy. We collect basic technical session details (such as anonymized browser type, country, and device) to measure campaign reach and ensure seamless redirection to our community.</p>' +
          '<p style="margin-top:8px;"><strong>Use of Data:</strong> Information gathered is never sold or rented to third-party brokers. Data is processed solely for community onboarding, customer support, and security compliance.</p>' +
          '<p style="margin-top:8px;"><strong>Cookies & Advertising:</strong> We may utilize first-party tracking identifiers to evaluate landing page performance and attribution with advertising platforms including Meta (Facebook/Instagram).</p>' +
          '<p style="margin-top:8px;">For privacy inquiries or data removal, please contact the community administrators via Telegram.</p>';
      } else {
        title.innerText = 'Terms & Conditions';
        content.innerHTML = '<p><strong>Community Guidelines & Terms of Access</strong></p>' +
          '<p style="margin-top:8px;">1. <strong>Educational Nature:</strong> All discussions, technical patterns, and publications shared across this website and associated Telegram channels are solely for educational purposes.</p>' +
          '<p style="margin-top:8px;">2. <strong>No Financial Advice:</strong> We are not registered financial advisers. We do not provide tips, trade execution calls, or investment management services. Trading in financial markets carries substantial capital risk.</p>' +
          '<p style="margin-top:8px;">3. <strong>Acceptance:</strong> By clicking to enter the channel, you affirm that you understand market risks and will exercise personal discretion before executing any trades.</p>';
      }
      modal.style.display = 'flex';
    }
    function closePolicyModal() {
      document.getElementById('policyModal').style.display = 'none';
    }
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') closePolicyModal();
    });
  </script>

  <!-- Software-Managed Kirtnix Tracker Client Script -->
  <script>
    window.__KX_CONFIG__ = window.__KX_CONFIG__ || {};
    window.__KX_CONFIG__.visitor_id = @json($visitorId ?? null);
    window.__KX_CONFIG__.session_id = @json($trackingSessionId ?? null);
    window.__KX_CONFIG__.web_url = @json($initialWebUrl ?? null);
    window.__KX_CONFIG__.deep_link = @json($initialDeepLink ?? null);
    window.__KX_CONFIG__.skip_initial_view = {{ (!empty($trackingSessionId) || !empty($initialWebUrl)) ? 'true' : 'false' }};
    window.__KX_CONFIG__.skip_invite_fetch = {{ !empty($initialWebUrl) ? 'true' : 'false' }};
    window.__KX_CONFIG__.combined_invite = true;
    window.__KX_CONFIG__.skip_pixel_init = {{ !empty($landingPage->meta_pixel_id) ? 'true' : 'false' }};
    if (window.__KX_CONFIG__.web_url) {
      (function(u, d) {
        var ctas = document.querySelectorAll('[data-kx-cta], [data-kx-cta="1"], [data-cta], .kx-cta-button, .telegram-join-btn, #btn-join-telegram, #btn-join-telegram-alt');
        for (var i = 0; i < ctas.length; i++) {
          var el = ctas[i];
          if (el.hasAttribute('data-kx-ignore')) continue;
          el.setAttribute('data-web-url', u);
          if (d) el.setAttribute('data-deep-link', d);
          if (el.tagName === 'A') el.href = u;
        }
      })(window.__KX_CONFIG__.web_url, window.__KX_CONFIG__.deep_link);
    }
  </script>
  <script src="/api/public/kx.js?lp={{ e($landingPage->tracking_token ?? $landingPage->slug) }}" data-kx-lp="{{ e($landingPage->tracking_token ?? $landingPage->slug) }}" defer></script>
</body>
</html>
