<!DOCTYPE html>
<html lang="{{ \Axcore\CoreSaas\Support\Locales::htmlLang() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#f3f4f9">
@include('partials.theme-head')
<title>{{ __('Membership check') }} · {{ $org->name }}</title>
<link rel="icon" href="/assets/brand/favicon.ico" sizes="any">
<link rel="stylesheet" href="/assets/app.css?v={{ $assetVersion }}">
<style>
  body{min-height:100vh;display:grid;place-items:center;padding:24px;background:radial-gradient(70% 50% at 10% 0%,rgba(77,66,221,.18),transparent 60%),radial-gradient(60% 50% at 100% 100%,rgba(31,200,188,.16),transparent 60%),var(--bg)}
  .vcard{width:min(420px,100%);text-align:center;padding:30px 26px}
  .vcard .logo{max-height:56px;max-width:220px;margin:0 auto 10px}
  .vcard .gym{font:600 15px var(--font-display);color:var(--ink-600)}
  .status{width:76px;height:76px;border-radius:24px;display:grid;place-items:center;margin:22px auto 14px;animation:pop .6s var(--ease) both}
  .status.ok{background:var(--green-50);color:var(--green-700);box-shadow:0 0 0 10px rgba(32,178,107,.07)}
  .status.no{background:var(--red-50);color:var(--red-600);box-shadow:0 0 0 10px rgba(229,72,77,.07)}
  .vcard h1{font-size:22px}
  .vcard .who{margin-top:6px;color:var(--ink-500)}
  .vcard .dl{margin-top:22px;text-align:left;background:var(--ink-50);border-radius:14px;padding:14px 16px}
  .made{margin-top:20px;font-size:12px;color:var(--ink-400)}
  .made a{font-weight:600;color:var(--ink-500)}
  @keyframes pop{from{opacity:0;transform:scale(.7)}to{opacity:1;transform:none}}
</style>
</head>
<body>
  <div class="auth-tools">@include('partials.theme-toggle')</div>
  <main class="card vcard" data-animate>
    @if ($org->logoUrl())
      <img class="logo" src="{{ $org->logoUrl() }}" alt="{{ $org->name }}">
    @endif
    <div class="gym">{{ $org->name }}</div>
    <div class="status {{ $valid ? 'ok' : 'no' }}">{!! \App\Support\Icons::svg($valid ? 'check' : 'x', 38, 2.6) !!}</div>
    <h1>{{ $valid ? __('Active member') : __('Membership not active') }}</h1>
    <p class="who">{{ $displayName }} · {{ $member->code() }}</p>
    <dl class="dl">
      <dt>{{ __('Member since') }}</dt><dd>{{ \App\Support\Fmt::date($member->joined_on) }}</dd>
      @if ($member->package_ends_on)
        <dt>{{ __('Valid thru') }}</dt><dd>{{ \App\Support\Fmt::date($member->package_ends_on) }}</dd>
      @endif
      <dt>{{ __('Checked') }}</dt><dd>{{ \App\Support\Fmt::dateTime(now()) }}</dd>
    </dl>
    @if (! $valid)
      <p class="muted mt-4" style="font-size:13px">{{ __('Please speak to the front desk at :org.', ['org' => $org->name]) }}</p>
    @endif
    <p class="made">{{ __('Verified by Gymnast · Powered by') }} <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions</a></p>
  </main>
@include('partials.lang-inline')
@include('partials.i18n-js')
<script src="/assets/app.js?v={{ $assetVersion }}" defer></script>
</body>
</html>
