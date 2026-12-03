@extends('layouts.app')
@section('title', __('Billing'))
@section('content')
@php
  $statusLabel = fn ($s) => $s === 'trialing' ? ($subscription?->trial_ends_at?->isPast() ? __('Trial ended') : __('Trial')) : ($s === 'past_due' ? __('Past due') : __(ucfirst($s)));
  $providerLabel = fn ($p) => $p === 'stripe' ? __('Card (Stripe)') : ($p === 'paypal' ? 'PayPal' : null);
  $endsOn = $subscription && $subscription->cancel_at_period_end && $subscription->renews_at;
  $trialDays = $subscription && $subscription->status === 'trialing' && $subscription->trial_ends_at ? max(0, (int) ceil(now()->diffInDays($subscription->trial_ends_at, false))) : null;
  $trialEnded = $subscription && $subscription->status === 'trialing' && $subscription->trial_ends_at && $subscription->trial_ends_at->isPast();
@endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('Billing') }}</h1><p>{{ __('Your Gymnast plan. One flat price, everything included.') }}</p></div>
</div>

@if ($trialEnded)
  <div class="callout warn" data-animate data-trial-ended style="margin-bottom:18px"><x-icon name="hourglass" :size="20" /><div><b>{{ __('Your free trial has ended.') }}</b> {{ __('Choose a plan below to continue. Your data is kept: nothing has been deleted, and you pick up exactly where you left off.') }}</div></div>
@elseif (session('subscription_expired'))
  <div class="callout danger" data-animate style="margin-bottom:18px"><x-icon name="lock" :size="20" /><div><b>{{ __('Your plan has ended.') }}</b> {{ __('Choose a plan below to keep using Gymnast. Your data is safe.') }}</div></div>
@endif

<div class="grid grid-main">
  <section class="card card-pad" data-animate style="--i:1">
    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:flex-start">
      <div>
        <span class="faint" style="font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase">{{ __('Current plan') }}</span>
        <h2 style="font-size:22px;margin-top:4px">{{ $subscription ? __(ucfirst($subscription->plan)) : __('No active plan') }}</h2>
      </div>
      @if ($subscription)
        <span class="badge {{ $subscription->isActive() ? 'badge-success' : 'badge-warning' }}">{{ $statusLabel($subscription->status) }}</span>
      @endif
    </div>
    @if (! is_null($trialDays) && ! $trialEnded)
      <div class="mt-4" data-trial-progress>
        <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:8px"><span>{!! __(':days left in your trial', ['days' => '<b>'.e(__(':count days', ['count' => $trialDays])).'</b>']) !!}</span><span class="muted">{{ __('ends :date', ['date' => \App\Support\Fmt::date($subscription->trial_ends_at)]) }}</span></div>
        <div class="progress"><span style="width:{{ min(100, max(4, (14 - $trialDays) / 14 * 100)) }}%"></span></div>
        <p class="muted mt-4" style="font-size:13.5px">{{ __('You have full access to everything during your trial, with no limits. Pick a plan any time to keep going afterwards.') }}</p>
      </div>
    @endif
    @if ($subscription && $subscription->provider && $providerLabel($subscription->provider))
      <p class="muted mt-4" data-billing-provider>{{ __('Paying with :provider.', ['provider' => $providerLabel($subscription->provider)]) }}</p>
    @endif
    @if ($endsOn)
      <p class="muted mt-4" data-billing-ends>{{ __('Your subscription is cancelled and ends on :date. You keep full access until then.', ['date' => \App\Support\Fmt::date($subscription->renews_at)]) }}</p>
    @elseif ($subscription?->renews_at)
      <p class="muted mt-4" data-billing-renews>{{ __('Next renewal on :date.', ['date' => \App\Support\Fmt::date($subscription->renews_at)]) }}</p>
    @endif
    @if ($subscription && $subscription->status === 'past_due')
      <div class="callout danger mt-4"><x-icon name="lock" :size="20" /><div>{{ __('Your last payment did not go through. You still have access for now; please pay again below to keep your plan.') }}</div></div>
    @endif
    @if ($subscription && $subscription->status === 'active' && ! $subscription->cancel_at_period_end)
      <form method="POST" action="{{ route('billing.cancel') }}" class="mt-4" data-confirm="{{ __('Your plan stays active until the end of the current period, then stops renewing.') }}" data-confirm-title="{{ __('Cancel your subscription?') }}" data-confirm-label="{{ __('Cancel subscription') }}">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">{{ __('Cancel subscription') }}</button>
      </form>
    @endif
    <div class="callout info mt-6"><x-icon name="shield" :size="20" /><div>{{ __('Payments are handled securely by Stripe and PayPal. Gymnast never sees or stores your card details.') }}</div></div>
  </section>

  <section class="card card-pad" data-animate style="--i:2">
    <h3>{{ __('Questions about billing?') }}</h3>
    <p class="muted mt-2">{!! __('Write to :email or message Axcore Solutions on WhatsApp at :phone.', ['email' => '<a class="card-link" href="mailto:mail@axcore.org">mail@axcore.org</a>', 'phone' => '<a class="card-link" href="https://wa.me/393522011812" target="_blank" rel="noopener">+39 352 201 1812</a>']) !!}</p>
  </section>
</div>

@if (! $subscription || $subscription->status !== 'active' || $subscription->cancel_at_period_end)
  <div class="grid grid-2 mt-6">
    @foreach ([['monthly', __('Monthly'), $prices[0], __('per month'), __('Pay month to month, cancel any time.'), false], ['yearly', __('Yearly'), $prices[1], __('per year'), __('Same everything, billed once a year. Two months free.'), true]] as $i => [$key, $name, $price, $unit, $text, $best])
      <form method="POST" action="{{ route('billing.subscribe') }}" class="card card-pad lift" data-animate style="--i:{{ $i + 3 }};{{ $best ? 'border-color:var(--indigo-300);box-shadow:var(--ring)' : '' }}">
        @csrf
        <input type="hidden" name="plan" value="{{ $key }}">
        <div style="display:flex;justify-content:space-between;align-items:center"><h3>{{ $name }}</h3>@if ($best)<span class="badge badge-info plain">{{ __('Best value') }}</span>@endif</div>
        <div style="font:600 36px/1.1 var(--font-display);margin-top:10px;letter-spacing:-.02em">{{ \Axcore\CoreSaas\Support\Currencies::format($price, $currency) }} <span class="muted" style="font:500 14px var(--font-body)">{{ $unit }}</span></div>
        <p class="muted mt-2">{{ $text }}</p>
        <ul style="margin:16px 0 20px;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;font-size:13.5px">
          @foreach ([__('Unlimited members and packages'), __('Waivers, branded cards with QR and invoices'), __('Defaulters, accounting and reports'), __('CSV, PDF and print exports')] as $f)
            <li style="display:flex;gap:8px;align-items:center"><span style="color:var(--green-700)"><x-icon name="check" :size="16" :stroke="2.4" /></span>{{ $f }}</li>
          @endforeach
        </ul>
        <div style="display:flex;flex-direction:column;gap:8px">
          <button type="submit" name="provider" value="stripe" class="btn {{ $best ? 'btn-primary' : 'btn-secondary' }} btn-block"><x-icon name="credit-card" :size="16" /> {{ __('Pay with card') }}</button>
          <button type="submit" name="provider" value="paypal" class="btn btn-secondary btn-block">{{ __('Pay with PayPal') }}</button>
        </div>
      </form>
    @endforeach
  </div>
  <p class="faint mt-4" style="font-size:12.5px">{{ __('Prices are shown in :currency. Accounts using PKR or INR are billed in US dollars (USD).', ['currency' => $currency]) }}</p>
@endif
@endsection
