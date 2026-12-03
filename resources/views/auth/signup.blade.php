@extends('layouts.guest')
@section('title', __('Start your free trial'))
@section('content')
@php
  $err = fn ($f) => $errors->has($f);
  $terms = '<a href="https://axcore.org/terms-conditions/" target="_blank" rel="noopener">'.e(__('Terms')).'</a>';
  $privacy = '<a href="https://axcore.org/privacy-policy/" target="_blank" rel="noopener">'.e(__('Privacy Policy')).'</a>';
@endphp
<div class="auth-card signup {{ $errors->any() ? 'shake' : '' }}" data-animate>
  <img class="mark" src="/assets/brand/icon-192.png" alt="Gymnast" width="52" height="52">
  <h1>{{ __('Start your free trial') }}</h1>
  <p class="sub">{{ __('14 days free · full access · no credit card required') }}</p>

  @if ($errors->has('form'))
    <div class="callout danger" role="alert" style="margin-bottom:18px">
      {!! \App\Support\Icons::svg('alert', 18) !!}
      <div>{{ $errors->first('form') }}</div>
    </div>
  @endif

  <form method="POST" action="{{ route('signup.store') }}" novalidate id="signup-form">
    @csrf
    <input type="hidden" name="_ts" value="{{ $ts }}">
    <input type="hidden" name="timezone" id="tz" value="">
    <div class="hp" aria-hidden="true"><label>Company URL <input type="text" name="company_url" tabindex="-1" autocomplete="off" value=""></label></div>

    <div class="field {{ $err('gym_name') ? 'has-error' : '' }}">
      <label class="label" for="gym_name">{{ __('Gym name') }}</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('building', 17) !!}</span>
        <input class="input" id="gym_name" type="text" name="gym_name" value="{{ old('gym_name') }}" autocomplete="organization" maxlength="120" required autofocus placeholder="{{ __('Your gym or studio') }}" @if ($err('gym_name')) aria-invalid="true" @endif>
      </div>
      @error('gym_name')<div class="error mt-2">{{ $message }}</div>@enderror
    </div>

    <div class="field {{ $err('name') ? 'has-error' : '' }}">
      <label class="label" for="name">{{ __('Your name') }}</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('user-check', 17) !!}</span>
        <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="120" required @if ($err('name')) aria-invalid="true" @endif>
      </div>
      @error('name')<div class="error mt-2">{{ $message }}</div>@enderror
    </div>

    <div class="field {{ $err('email') ? 'has-error' : '' }}">
      <label class="label" for="email">{{ __('Email') }}</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('mail', 17) !!}</span>
        <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="160" required placeholder="you@yourgym.com" @if ($err('email')) aria-invalid="true" @endif>
      </div>
      @error('email')<div class="error mt-2">{{ $message }}</div>@enderror
    </div>

    <div class="field {{ $err('password') ? 'has-error' : '' }}">
      <label class="label" for="password">{{ __('Password') }}</label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('lock', 17) !!}</span>
        <input class="input" id="password" type="password" name="password" autocomplete="new-password" minlength="8" maxlength="128" required placeholder="{{ __('At least 8 characters') }}" style="padding-right:46px" @if ($err('password')) aria-invalid="true" @endif>
        <span class="trail"><button type="button" class="pw-toggle" data-toggle-password="#password" aria-label="{{ __('Show password') }}" aria-pressed="false">{!! \App\Support\Icons::svg('eye', 18) !!}</button></span>
      </div>
      @error('password')<div class="error mt-2">{{ $message }}</div>@enderror
    </div>

    <div class="field {{ $err('phone') ? 'has-error' : '' }}">
      <label class="label" for="phone">{{ __('Phone') }} <span class="faint">({{ __('optional') }})</span></label>
      <div class="input-group">
        <span class="lead">{!! \App\Support\Icons::svg('phone', 17) !!}</span>
        <input class="input" id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="40" @if ($err('phone')) aria-invalid="true" @endif>
      </div>
      @error('phone')<div class="error mt-2">{{ $message }}</div>@enderror
    </div>

    <div class="field {{ $err('terms') ? 'has-error' : '' }}">
      <label class="check terms"><input type="checkbox" name="terms" value="1" id="terms" required @checked(old('terms'))> <span>{!! __('I agree to the :terms and :privacy.', ['terms' => $terms, 'privacy' => $privacy]) !!}</span></label>
      @error('terms')<div class="error mt-2">{{ $message }}</div>@enderror
    </div>

    <div class="signup-cta">
      <button type="submit" class="btn btn-primary btn-lg btn-block">{{ __('Start free trial') }} {!! \App\Support\Icons::svg('arrow-right', 18) !!}</button>
      <p class="cta-note">{{ __('14 days free · full access · no credit card required') }}</p>
    </div>
  </form>

  <p class="alt">{{ __('Already have an account?') }} <a href="{{ route('login') }}">{{ __('Sign in') }}</a></p>
</div>
<script>
  (function () {
    try { var z = Intl.DateTimeFormat().resolvedOptions().timeZone; if (z) document.getElementById('tz').value = z; } catch (e) {}
  })();
</script>
@endsection
