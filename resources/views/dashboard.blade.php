@extends('layouts.app')
@section('title', __('Dashboard'))
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); $sym = \App\Support\Money::symbol(); @endphp

<section class="hero-banner" data-animate>
  <div class="hero-row">
    <div>
      <h1>{{ $greeting }}, {{ $firstName }}</h1>
      <p>{{ \App\Support\Fmt::long(now()) }} · {{ __("Here's how :org is doing today.", ['org' => $org->name]) }}</p>
      <div class="hero-chips">
        <span class="hero-chip"><span class="dot"></span>{{ __(':count active members', ['count' => $activeMembers]) }}</span>
        <span class="hero-chip"><span class="dot {{ $overdue->count() ? 'red' : '' }}"></span>{{ __(':count overdue', ['count' => $overdue->count()]) }}</span>
        <span class="hero-chip"><span class="dot"></span>{{ __(':count renewing this week', ['count' => $expiring->count()]) }}</span>
      </div>
    </div>
    <div class="page-actions">
      <a href="{{ route('members.create') }}" class="btn btn-teal"><x-icon name="user-plus" :size="17" /> {{ __('Enroll member') }}</a>
      <a href="{{ route('accounting.index') }}#expense" class="btn" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.14)"><x-icon name="receipt" :size="17" /> {{ __('Record expense') }}</a>
    </div>
  </div>
</section>

@if ($totalMembers === 0 || $packageCount === 0 || ! $hasLogo)
  <section class="card card-pad" data-animate style="--i:1;margin-bottom:18px">
    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center">
      <div><h3>{{ __('Get set up in three steps') }}</h3><p class="muted" style="margin-top:2px">{{ __('Finish these and Gymnast starts working for you.') }}</p></div>
    </div>
    <div class="grid grid-3 mt-4">
      <a href="{{ route('settings.edit') }}" class="qa"><span class="icon-chip {{ $hasLogo ? 'green' : '' }}"><x-icon :name="$hasLogo ? 'check' : 'image'" :size="18" /></span>{{ __('1. Add your gym logo') }}</a>
      <a href="{{ route('packages.create') }}" class="qa"><span class="icon-chip {{ $packageCount ? 'green' : '' }}"><x-icon :name="$packageCount ? 'check' : 'package'" :size="18" /></span>{{ __('2. Create your packages') }}</a>
      <a href="{{ route('members.create') }}" class="qa"><span class="icon-chip {{ $totalMembers ? 'green' : '' }}"><x-icon :name="$totalMembers ? 'check' : 'user-plus'" :size="18" /></span>{{ __('3. Enroll your first member') }}</a>
    </div>
  </section>
@endif

<div class="grid grid-4 kpis" style="margin-bottom:18px">
  <x-kpi :label="__('Active members')" :value="$activeMembers" icon="users" tone="indigo" :i="1" :href="route('members.index')" :hint="__('+:count joined this month', ['count' => $newThisMonth])" />
  <x-kpi :label="__('Revenue this month')" :value="$revThis" money icon="dollar" tone="teal" :i="2" :delta="$revDelta" :href="route('accounting.index')" />
  <x-kpi :label="__('Net profit this month')" :value="$netThis" money icon="trending-up" :tone="$netThis >= 0 ? 'green' : 'red'" :i="3" :hint="__('Expenses :amount', ['amount' => $money($expThis)])" :href="route('accounting.report')" />
  <x-kpi :label="__('Overdue members')" :value="$overdue->count()" icon="alert" :tone="$overdue->count() ? 'red' : 'green'" :alert="$overdue->count() > 0" :i="4" :hint="$overdue->count() ? __(':amount waiting to be collected', ['amount' => $money($atRisk)]) : __('Everyone is paid up')" :href="route('defaulters.index')" />
</div>

<div class="grid grid-main" style="margin-bottom:18px">
  <section class="card" data-animate style="--i:5">
    <div class="card-head">
      <div><h3>{{ __('Revenue vs expenses') }}</h3><p>{{ __('Last 6 months') }}</p></div>
      <div class="legend"><span><i style="background:#382dd7"></i>{{ __('Revenue') }}</span><span><i style="background:#1fc8bc"></i>{{ __('Expenses') }}</span></div>
    </div>
    <div class="card-body">
      <x-bar-chart :labels="$chart['labels']" :series="[
        ['name' => __('Revenue'), 'color' => '#382dd7', 'values' => $chart['revenue']],
        ['name' => __('Expenses'), 'color' => '#1fc8bc', 'values' => $chart['expenses']],
      ]" />
    </div>
  </section>
  <section class="card" data-animate style="--i:6">
    <div class="card-head"><div><h3>{{ __('Membership health') }}</h3><p>{{ __('Active members by payment status') }}</p></div></div>
    <div class="card-body">
      <x-donut :center-value="$activeMembers" :center-label="__('active')" :segments="[
        ['label' => __('Paid up'), 'value' => $paidUp, 'color' => '#1fc8bc'],
        ['label' => __('Renewing this week'), 'value' => $expiring->count(), 'color' => '#f2a516'],
        ['label' => __('Overdue'), 'value' => $overdue->count(), 'color' => '#e5484d'],
      ]" />
      <div class="dl mt-6">
        <dt>{{ __('Instructors') }}</dt><dd>{{ $instructorCount }}</dd>
        <dt>{{ __('Monthly payroll') }}</dt><dd>{{ $money($payroll) }}</dd>
        <dt>{{ __('New members this month') }}</dt><dd>{{ $newThisMonth }}</dd>
      </div>
    </div>
  </section>
</div>

<div class="grid grid-main" style="margin-bottom:18px">
  <section class="card" data-animate style="--i:7">
    <div class="card-head">
      <div><h3>{{ __('Needs attention') }}</h3><p>{{ __('Overdue payments and packages ending soon') }}</p></div>
      <a href="{{ route('defaulters.index') }}" class="card-link">{{ __('View all') }} <x-icon name="arrow-right" :size="15" /></a>
    </div>
    @php $attention = $overdue->take(5)->concat($expiring->take(max(0, 5 - min(5, $overdue->count())))); @endphp
    <div class="list">
      @forelse ($attention as $m)
        <a class="list-item" href="{{ route('members.show', $m) }}">
          <x-avatar :name="$m->name" size="sm" />
          <div class="grow">
            <b>{{ $m->name }}</b>
            <small>{{ $m->package?->name ?? __('No package') }} · {{ $m->code() }}</small>
          </div>
          @if ($m->isDefaulter())
            <span class="badge badge-danger">{{ __(':count d overdue', ['count' => $m->daysOverdue()]) }}</span>
          @else
            <span class="badge badge-warning">{{ __('Ends :date', ['date' => \App\Support\Fmt::short($m->package_ends_on)]) }}</span>
          @endif
        </a>
      @empty
        <x-empty-state icon="check-circle" :title="__('All clear')" :text="__('No overdue payments and nothing expiring this week.')" />
      @endforelse
    </div>
  </section>

  <div class="stack">
    <section class="card" data-animate style="--i:8">
      <div class="card-head"><div><h3>{{ __('Quick actions') }}</h3></div></div>
      <div class="quick-actions">
        <a class="qa" href="{{ route('members.create') }}"><span class="icon-chip"><x-icon name="user-plus" :size="18" /></span>{{ __('Enroll member') }}</a>
        <a class="qa" href="{{ route('defaulters.index') }}"><span class="icon-chip red"><x-icon name="alert" :size="18" /></span>{{ __('Collect dues') }}</a>
        <a class="qa" href="{{ route('accounting.index') }}#expense"><span class="icon-chip amber"><x-icon name="receipt" :size="18" /></span>{{ __('Add expense') }}</a>
        <a class="qa" href="{{ route('accounting.report') }}"><span class="icon-chip teal"><x-icon name="chart" :size="18" /></span>{{ __('View reports') }}</a>
      </div>
    </section>
    <section class="card" data-animate style="--i:9">
      <div class="card-head"><div><h3>{{ __('Members by package') }}</h3><p>{{ __('Active members on each package') }}</p></div></div>
      <div class="card-body">
        @php $maxPkg = max(1, $byPackage->max('active_count')); @endphp
        @forelse ($byPackage->take(5) as $pkg)
          <div style="margin-bottom:14px">
            <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span style="font-weight:600">{{ $pkg->name }}</span><span class="muted">{{ $pkg->active_count }}</span></div>
            <div class="progress"><span style="width:{{ $pkg->active_count / $maxPkg * 100 }}%"></span></div>
          </div>
        @empty
          <p class="muted">{{ __('No packages yet.') }} <a class="card-link" href="{{ route('packages.create') }}">{{ __('Create one') }}</a></p>
        @endforelse
      </div>
    </section>
  </div>
</div>

<div class="grid grid-2">
  <section class="card" data-animate style="--i:10">
    <div class="card-head">
      <div><h3>{{ __('Recent payments') }}</h3><p>{{ __('Latest money in') }}</p></div>
      <a href="{{ route('accounting.index') }}" class="card-link">{{ __('Ledger') }} <x-icon name="arrow-right" :size="15" /></a>
    </div>
    <div class="list">
      @forelse ($recentPayments as $t)
        <div class="list-item">
          <span class="icon-chip green"><x-icon name="banknote" :size="18" /></span>
          <div class="grow"><b>{{ $t->reference?->name ?? \App\Support\Fmt::ledger($t->description) }}</b><small>{{ \App\Support\Fmt::ledger($t->description) }} · {{ \App\Support\Fmt::short($t->occurred_on) }}</small></div>
          <span class="amt">{{ $money($t->amount()) }}</span>
        </div>
      @empty
        <x-empty-state icon="banknote" :title="__('No payments yet')" :text="__('Payments appear here as soon as you enroll members or record renewals.')" />
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:11">
    <div class="card-head">
      <div><h3>{{ __('Recently enrolled') }}</h3><p>{{ __('Newest members') }}</p></div>
      <a href="{{ route('members.index') }}" class="card-link">{{ __('All members') }} <x-icon name="arrow-right" :size="15" /></a>
    </div>
    <div class="list">
      @forelse ($recentMembers as $m)
        <a class="list-item" href="{{ route('members.show', $m) }}">
          <x-avatar :name="$m->name" size="sm" />
          <div class="grow"><b>{{ $m->name }}</b><small>{{ $m->package?->name ?? __('No package') }} · {{ __('joined :date', ['date' => \App\Support\Fmt::short($m->joined_on)]) }}</small></div>
          <x-member-status :member="$m" />
        </a>
      @empty
        <x-empty-state icon="users" :title="__('No members yet')" :text="__('Enroll your first member to see them here.')">
          <a href="{{ route('members.create') }}" class="btn btn-primary"><x-icon name="user-plus" :size="17" /> {{ __('Enroll member') }}</a>
        </x-empty-state>
      @endforelse
    </div>
  </section>
</div>
@endsection
