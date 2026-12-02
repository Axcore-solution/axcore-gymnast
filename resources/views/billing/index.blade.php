@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Billing</h1>
</div>

<div class="card" style="max-width:520px;">
  @if ($subscription)
    <p>
      <strong>Current plan:</strong> {{ ucfirst($subscription->plan) }}
      &middot; <span class="badge badge-{{ $subscription->isActive() ? 'ok' : 'warn' }}">{{ ucfirst($subscription->status) }}</span>
    </p>
    @if ($subscription->status === 'trialing' && $subscription->trial_ends_at)
      <p>Your trial ends on {{ $subscription->trial_ends_at->format('M j, Y') }}.</p>
    @endif
    @if ($subscription->renews_at)
      <p>Next renewal: {{ $subscription->renews_at->format('M j, Y') }}</p>
    @endif
    @if ($subscription->status === 'active')
      <form method="POST" action="{{ route('billing.cancel') }}" onsubmit="return confirm('Cancel your Gymnast subscription?');">
        @csrf
        <button type="submit" class="btn btn-danger">Cancel Subscription</button>
      </form>
    @endif
  @else
    <p>You don't have an active subscription yet. Choose a plan to continue using Gymnast.</p>
  @endif

  @if (! $subscription || $subscription->status !== 'active')
    <div class="form-row" style="margin-top:18px;">
      <form method="POST" action="{{ route('billing.subscribe') }}">
        @csrf
        <input type="hidden" name="plan" value="monthly">
        <button type="submit" class="btn btn-primary" style="width:100%;">Subscribe Monthly - $29/mo</button>
      </form>
      <form method="POST" action="{{ route('billing.subscribe') }}">
        @csrf
        <input type="hidden" name="plan" value="yearly">
        <button type="submit" class="btn btn-primary" style="width:100%;">Subscribe Yearly - $299/yr</button>
      </form>
    </div>
  @endif
</div>
@endsection
