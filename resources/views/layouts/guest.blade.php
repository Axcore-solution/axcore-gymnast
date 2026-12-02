<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#0a0e23">
<title>@yield('title') · Gymnast</title>
<link rel="icon" href="/assets/brand/favicon.ico" sizes="any">
<link rel="icon" type="image/png" href="/assets/brand/favicon-32.png">
<link rel="apple-touch-icon" href="/assets/brand/apple-touch-icon.png">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="stylesheet" href="/assets/app.css?v={{ $assetVersion }}">
</head>
<body>
<div class="auth">
  <section class="auth-art" aria-hidden="true">
    <span class="shape s1"></span><span class="shape s2"></span><span class="shape s3"></span><span class="stripe"></span>
    <a class="logo" href="/"><img src="/assets/brand/gymnast-logo-white.png" alt="Gymnast" width="158" height="34"></a>
    <h2>Run your gym, <span>not your spreadsheets.</span></h2>
    <p class="lead">Members, waivers, ID cards, invoices and accounting in one place, on your phone or desktop.</p>
    <div class="auth-points">
      <div><span class="ic">{!! \App\Support\Icons::svg('user-plus', 18) !!}</span>Enroll a member in under a minute</div>
      <div><span class="ic">{!! \App\Support\Icons::svg('alert', 18) !!}</span>See exactly who hasn't paid, instantly</div>
      <div><span class="ic">{!! \App\Support\Icons::svg('id-card', 18) !!}</span>Branded cards with QR, invoices and reports</div>
    </div>
    <div class="made">
      <img src="/assets/brand/axcore-logo-white.png" alt="" width="46" height="16">
      <span>Gymnast is built by <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions</a></span>
    </div>
  </section>

  <main class="auth-main">
    @yield('content')
    <div class="auth-foot">
      © {{ date('Y') }} Gymnast · Powered by <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions · axcore.org</a>
      · <a href="https://axcore.org/privacy-policy/" target="_blank" rel="noopener">Privacy</a>
    </div>
  </main>
</div>
@php
  $flash = [];
  if (session('status')) $flash[] = ['type' => 'success', 'title' => session('status'), 'message' => null];
@endphp
<div class="toasts" aria-live="polite"></div>
<script type="application/json" id="flash-data">@json($flash)</script>
<script src="/assets/app.js?v={{ $assetVersion }}" defer></script>
</body>
</html>
