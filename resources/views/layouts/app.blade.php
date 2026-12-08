@php
  $nav = [
    [__('Overview'), [
      ['dashboard', __('Dashboard'), 'dashboard', 'dashboard'],
      ['members.index', __('Members'), 'users', 'members.*'],
      ['defaulters.index', __('Defaulters'), 'alert', 'defaulters.*'],
    ]],
    [__('Manage'), [
      ['packages.index', __('Packages'), 'package', 'packages.*'],
      ['instructors.index', __('Instructors'), 'dumbbell', 'instructors.*'],
    ]],
    [__('Finance'), [
      ['accounting.index', __('Accounting'), 'wallet', 'accounting.index'],
      ['accounting.report', __('Reports'), 'chart', 'accounting.report'],
    ]],
    [__('Account'), [
      ['settings.edit', __('Gym profile'), 'building', 'settings.*'],
      ['billing.index', __('Billing'), 'credit-card', 'billing.*'],
    ]],
  ];
  $nav[count($nav) - 1][1][] = ['support.index', __('core-saas::support.nav'), 'info', 'support.*'];
  $flash = [];
  if (session('status')) $flash[] = ['type' => 'success', 'title' => session('status'), 'message' => session('status_detail')];
  if (session('error')) $flash[] = ['type' => 'error', 'title' => session('error'), 'message' => null];
  if ($errors->any()) $flash[] = ['type' => 'error', 'title' => __('Please check the form'), 'message' => $errors->first()];
  $onTrial = $subscription && $subscription->status === 'trialing' && $subscription->trial_ends_at;
  $trialLeft = $onTrial ? max(0, (int) ceil(now()->diffInDays($subscription->trial_ends_at, false))) : null;
  $trialOver = $onTrial && $subscription->trial_ends_at->isPast();
  $trialText = $trialOver ? __('Your free trial has ended')
      : ($trialLeft <= 0 ? __('Free trial ends today')
      : ($trialLeft === 1 ? __('Free trial · 1 day left') : __('Free trial · :count days left', ['count' => $trialLeft])));
  $planLabel = $subscription
      ? ($onTrial
          ? ($trialOver ? __('Trial ended') : __('Trial · :count days left', ['count' => $trialLeft]))
          : __(':plan plan', ['plan' => __(ucfirst($subscription->plan))]))
      : __('No active plan');
@endphp
<!DOCTYPE html>
<html lang="{{ \Axcore\CoreSaas\Support\Locales::htmlLang() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#f3f4f9">
@include('partials.theme-head')
<title>@yield('title', __('Dashboard')) · Gymnast</title>
<link rel="icon" href="/assets/brand/favicon.ico" sizes="any">
<link rel="icon" type="image/png" href="/assets/brand/favicon-32.png">
<link rel="apple-touch-icon" href="/assets/brand/apple-touch-icon.png">
<link rel="manifest" href="/manifest.webmanifest">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Gymnast">
<link rel="preload" href="/assets/fonts/inter-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/app.css?v={{ $assetVersion }}">
@stack('head')
</head>
<body>
<div class="shell">
  <aside class="sidebar" id="sidebar" aria-label="{{ __('Main navigation') }}">
    <div class="sidebar-logo">
      <a class="logo-full" href="{{ route('dashboard') }}" aria-label="{{ __('Gymnast home') }}"><img src="/assets/brand/gymnast-logo-white-trim.png" alt="Gymnast" width="128" height="30"></a>
      <a class="logo-mark" href="{{ route('dashboard') }}" aria-label="{{ __('Gymnast home') }}" tabindex="-1"><img src="/assets/brand/gymnast-mark-white.png" alt="" width="34" height="34"></a>
      <button class="btn btn-ghost btn-icon sidebar-toggle" type="button" data-sidebar-toggle aria-controls="sidebar" aria-expanded="true" aria-label="{{ __('Collapse menu') }}"><x-icon name="chevrons-left" :size="19" class="i-collapse" /><x-icon name="chevrons-right" :size="19" class="i-expand" /></button>
      <button class="btn btn-ghost btn-icon btn-sm menu-close" type="button" data-drawer-toggle aria-label="{{ __('Close menu') }}"><x-icon name="x" /></button>
    </div>

    @foreach ($nav as [$group, $items])
      <div class="nav-group">
        <div class="nav-label">{{ $group }}</div>
        @foreach ($items as [$route, $label, $icon, $pattern])
          <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" data-label="{{ $label }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
            <x-icon :name="$icon" :size="19" />
            <span>{{ $label }}</span>
            @if ($route === 'defaulters.index' && $overdueCount > 0)
              <span class="nav-count">{{ $overdueCount }}</span>
            @endif
          </a>
        @endforeach
      </div>
    @endforeach

    <div class="sidebar-foot">
      <a href="{{ route('settings.edit') }}" class="gym-card">
        @if ($org?->logoUrl())
          <span class="gym-logo"><img src="{{ $org->logoUrl() }}" alt=""></span>
        @else
          <span class="gym-logo initials">{{ $org?->initials() }}</span>
        @endif
        <span class="gc-text" style="min-width:0">
          <b>{{ $org?->name }}</b>
          <small>{{ $planLabel }}</small>
        </span>
      </a>
      @if ($onTrial && ! request()->routeIs('billing.*'))
        <a class="trial-pill" href="{{ route('billing.index') }}">{{ $trialText }} · {{ __('Choose a plan') }}</a>
      @endif
      <a class="made-by" href="https://axcore.org" target="_blank" rel="noopener">
        <img src="/assets/brand/axcore-mark-white.png" alt="" width="18" height="18"> <span>{{ __('Built by Axcore Solutions') }}</span>
      </a>
    </div>
  </aside>
  <div class="drawer-backdrop" aria-hidden="true"></div>

  <div class="main">
    <header class="topbar">
      <button class="btn btn-ghost btn-icon menu-btn" type="button" data-drawer-toggle aria-label="{{ __('Open menu') }}" aria-controls="sidebar"><x-icon name="menu" :size="22" /></button>
      <a class="mobile-brand" href="{{ route('dashboard') }}" aria-label="{{ __('Gymnast home') }}"><img src="/assets/brand/icon-192.png" alt="" style="border-radius:9px"></a>
      <div class="crumbs">
        <small>{{ $org?->name }}</small>
        <strong>@yield('title', __('Dashboard'))</strong>
      </div>

      <form class="topbar-search" action="{{ route('members.index') }}" method="GET" role="search">
        <x-icon name="search" :size="17" />
        <input type="search" name="q" placeholder="{{ __('Search members by name, email or ID') }}" value="{{ request()->routeIs('members.index') ? request('q') : '' }}" aria-label="{{ __('Search members') }}">
        <kbd>/</kbd>
      </form>

      <div class="topbar-actions">
        @include('partials.theme-toggle')
        <a href="{{ route('members.create') }}" class="btn btn-primary enroll-btn"><x-icon name="user-plus" :size="17" /> {{ __('Enroll member') }}</a>
        <div class="dropdown">
          <button type="button" class="avatar-btn" data-dropdown-toggle aria-label="{{ __('Account menu') }}">
            <x-avatar :name="auth()->user()->name" />
            <span class="avatar-meta"><b>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 22) }}</b><small>{{ __('Owner') }}</small></span>
            <x-icon name="chevron-down" :size="16" class="faint" />
          </button>
          <div class="menu" role="menu">
            <div class="hd">{{ auth()->user()->email }}</div>
            <a href="{{ route('settings.edit') }}" role="menuitem"><x-icon name="building" :size="17" /> {{ __('Gym profile') }}</a>
            <a href="{{ route('billing.index') }}" role="menuitem"><x-icon name="credit-card" :size="17" /> {{ __('Billing') }}</a>
            <a href="https://axcore.org" target="_blank" rel="noopener" role="menuitem"><x-icon name="external" :size="17" /> Axcore Solutions</a>
            <div class="sep"></div>
            @include('partials.theme-menu')
            <div class="sep"></div>
            @include('partials.lang-menu')
            <div class="sep"></div>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" role="menuitem"><x-icon name="log-out" :size="17" /> {{ __('Log out') }}</button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <main class="content" id="content">
      @if ($onTrial && ! $trialOver && ! request()->routeIs('billing.*'))
        <div class="trial-bar {{ $trialLeft <= 3 ? 'soon' : '' }}" role="status" data-trial-bar><b>{{ $trialText }}</b><a href="{{ route('billing.index') }}">{{ __('Choose a plan') }}</a></div>
      @endif
      @yield('content')
    </main>

    <footer class="app-footer">
      <span>© {{ date('Y') }} {{ $org?->name }}</span>
      <span>{{ __('Gymnast is a product of') }} <a href="https://axcore.org" target="_blank" rel="noopener">Axcore Solutions · axcore.org</a></span>
    </footer>
  </div>
</div>

<nav class="bottom-nav" aria-label="{{ __('Quick navigation') }}">
  <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><x-icon name="dashboard" :size="21" />{{ __('Home') }}</a>
  <a href="{{ route('members.index') }}" class="{{ request()->routeIs('members.*') && ! request()->routeIs('members.create') ? 'active' : '' }}"><x-icon name="users" :size="21" />{{ __('Members') }}</a>
  <a href="{{ route('members.create') }}" aria-label="{{ __('Enroll member') }}"><span class="fab"><x-icon name="plus" :size="24" :stroke="2.4" /></span></a>
  <a href="{{ route('defaulters.index') }}" class="{{ request()->routeIs('defaulters.*') ? 'active' : '' }}">
    <x-icon name="alert" :size="21" />{{ __('Dues') }}
    @if ($overdueCount > 0)<span class="badge-dot"></span>@endif
  </a>
  <button type="button" data-drawer-toggle><x-icon name="menu" :size="21" />{{ __('More') }}</button>
</nav>

<div class="toasts" aria-live="polite"></div>
<script type="application/json" id="flash-data">@json($flash)</script>
@include('partials.i18n-js')
<script src="/assets/app.js?v={{ $assetVersion }}" defer></script>
@stack('scripts')
</body>
</html>
