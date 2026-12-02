@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); $sym = \App\Support\Money::symbol(); @endphp

<section class="hero-banner" data-animate>
  <div class="hero-row">
    <div>
      <h1>{{ $greeting }}, {{ $firstName }}</h1>
      <p>{{ now()->format('l, F j') }} · Here's how {{ $org->name }} is doing today.</p>
      <div class="hero-chips">
        <span class="hero-chip"><span class="dot"></span>{{ $activeMembers }} active members</span>
        <span class="hero-chip"><span class="dot {{ $overdue->count() ? 'red' : '' }}"></span>{{ $overdue->count() }} overdue</span>
        <span class="hero-chip"><span class="dot"></span>{{ $expiring->count() }} renewing this week</span>
      </div>
    </div>
    <div class="page-actions">
      <a href="{{ route('members.create') }}" class="btn btn-teal"><x-icon name="user-plus" :size="17" /> Enroll member</a>
      <a href="{{ route('accounting.index') }}#expense" class="btn" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.14)"><x-icon name="receipt" :size="17" /> Record expense</a>
    </div>
  </div>
</section>

@if ($totalMembers === 0 || $packageCount === 0 || ! $hasLogo)
  <section class="card card-pad" data-animate style="--i:1;margin-bottom:18px">
    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center">
      <div><h3>Get set up in three steps</h3><p class="muted" style="margin-top:2px">Finish these and Gymnast starts working for you.</p></div>
    </div>
    <div class="grid grid-3 mt-4">
      <a href="{{ route('settings.edit') }}" class="qa"><span class="icon-chip {{ $hasLogo ? 'green' : '' }}"><x-icon :name="$hasLogo ? 'check' : 'image'" :size="18" /></span>1. Add your gym logo</a>
      <a href="{{ route('packages.create') }}" class="qa"><span class="icon-chip {{ $packageCount ? 'green' : '' }}"><x-icon :name="$packageCount ? 'check' : 'package'" :size="18" /></span>2. Create your packages</a>
      <a href="{{ route('members.create') }}" class="qa"><span class="icon-chip {{ $totalMembers ? 'green' : '' }}"><x-icon :name="$totalMembers ? 'check' : 'user-plus'" :size="18" /></span>3. Enroll your first member</a>
    </div>
  </section>
@endif

<div class="grid grid-4 kpis" style="margin-bottom:18px">
  <x-kpi label="Active members" :value="$activeMembers" icon="users" tone="indigo" :i="1" :href="route('members.index')" :hint="'+'.$newThisMonth.' joined this month'" />
  <x-kpi label="Revenue this month" :value="$revThis" :prefix="$sym" :decimals="2" icon="dollar" tone="teal" :i="2" :delta="$revDelta" :href="route('accounting.index')" />
  <x-kpi label="Net profit this month" :value="$netThis" :prefix="$sym" :decimals="2" icon="trending-up" :tone="$netThis >= 0 ? 'green' : 'red'" :i="3" :hint="'Expenses '.$money($expThis)" :href="route('accounting.report')" />
  <x-kpi label="Overdue members" :value="$overdue->count()" icon="alert" :tone="$overdue->count() ? 'red' : 'green'" :alert="$overdue->count() > 0" :i="4" :hint="$overdue->count() ? $money($atRisk).' waiting to be collected' : 'Everyone is paid up'" :href="route('defaulters.index')" />
</div>

<div class="grid grid-main" style="margin-bottom:18px">
  <section class="card" data-animate style="--i:5">
    <div class="card-head">
      <div><h3>Revenue vs expenses</h3><p>Last 6 months</p></div>
      <div class="legend"><span><i style="background:#382dd7"></i>Revenue</span><span><i style="background:#1fc8bc"></i>Expenses</span></div>
    </div>
    <div class="card-body">
      <x-bar-chart :labels="$chart['labels']" :series="[
        ['name' => 'Revenue', 'color' => '#382dd7', 'values' => $chart['revenue']],
        ['name' => 'Expenses', 'color' => '#1fc8bc', 'values' => $chart['expenses']],
      ]" />
    </div>
  </section>
  <section class="card" data-animate style="--i:6">
    <div class="card-head"><div><h3>Membership health</h3><p>Active members by payment status</p></div></div>
    <div class="card-body">
      <x-donut :center-value="$activeMembers" center-label="active" :segments="[
        ['label' => 'Paid up', 'value' => $paidUp, 'color' => '#1fc8bc'],
        ['label' => 'Renewing this week', 'value' => $expiring->count(), 'color' => '#f2a516'],
        ['label' => 'Overdue', 'value' => $overdue->count(), 'color' => '#e5484d'],
      ]" />
      <div class="dl mt-6">
        <dt>Instructors</dt><dd>{{ $instructorCount }}</dd>
        <dt>Monthly payroll</dt><dd>{{ $money($payroll) }}</dd>
        <dt>New members this month</dt><dd>{{ $newThisMonth }}</dd>
      </div>
    </div>
  </section>
</div>

<div class="grid grid-main" style="margin-bottom:18px">
  <section class="card" data-animate style="--i:7">
    <div class="card-head">
      <div><h3>Needs attention</h3><p>Overdue payments and packages ending soon</p></div>
      <a href="{{ route('defaulters.index') }}" class="card-link">View all <x-icon name="arrow-right" :size="15" /></a>
    </div>
    @php $attention = $overdue->take(5)->concat($expiring->take(max(0, 5 - min(5, $overdue->count())))); @endphp
    <div class="list">
      @forelse ($attention as $m)
        <a class="list-item" href="{{ route('members.show', $m) }}">
          <x-avatar :name="$m->name" size="sm" />
          <div class="grow">
            <b>{{ $m->name }}</b>
            <small>{{ $m->package?->name ?? 'No package' }} · {{ $m->code() }}</small>
          </div>
          @if ($m->isDefaulter())
            <span class="badge badge-danger">{{ $m->daysOverdue() }}d overdue</span>
          @else
            <span class="badge badge-warning">Ends {{ $m->package_ends_on->format('M j') }}</span>
          @endif
        </a>
      @empty
        <x-empty-state icon="check-circle" title="All clear" text="No overdue payments and nothing expiring this week." />
      @endforelse
    </div>
  </section>

  <div class="stack">
    <section class="card" data-animate style="--i:8">
      <div class="card-head"><div><h3>Quick actions</h3></div></div>
      <div class="quick-actions">
        <a class="qa" href="{{ route('members.create') }}"><span class="icon-chip"><x-icon name="user-plus" :size="18" /></span>Enroll member</a>
        <a class="qa" href="{{ route('defaulters.index') }}"><span class="icon-chip red"><x-icon name="alert" :size="18" /></span>Collect dues</a>
        <a class="qa" href="{{ route('accounting.index') }}#expense"><span class="icon-chip amber"><x-icon name="receipt" :size="18" /></span>Add expense</a>
        <a class="qa" href="{{ route('accounting.report') }}"><span class="icon-chip teal"><x-icon name="chart" :size="18" /></span>View reports</a>
      </div>
    </section>
    <section class="card" data-animate style="--i:9">
      <div class="card-head"><div><h3>Members by package</h3><p>Active members on each package</p></div></div>
      <div class="card-body">
        @php $maxPkg = max(1, $byPackage->max('active_count')); @endphp
        @forelse ($byPackage->take(5) as $pkg)
          <div style="margin-bottom:14px">
            <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span style="font-weight:600">{{ $pkg->name }}</span><span class="muted">{{ $pkg->active_count }}</span></div>
            <div class="progress"><span style="width:{{ $pkg->active_count / $maxPkg * 100 }}%"></span></div>
          </div>
        @empty
          <p class="muted">No packages yet. <a class="card-link" href="{{ route('packages.create') }}">Create one</a></p>
        @endforelse
      </div>
    </section>
  </div>
</div>

<div class="grid grid-2">
  <section class="card" data-animate style="--i:10">
    <div class="card-head">
      <div><h3>Recent payments</h3><p>Latest money in</p></div>
      <a href="{{ route('accounting.index') }}" class="card-link">Ledger <x-icon name="arrow-right" :size="15" /></a>
    </div>
    <div class="list">
      @forelse ($recentPayments as $t)
        <div class="list-item">
          <span class="icon-chip green"><x-icon name="banknote" :size="18" /></span>
          <div class="grow"><b>{{ $t->reference?->name ?? $t->description }}</b><small>{{ $t->description }} · {{ $t->occurred_on->format('M j') }}</small></div>
          <span class="amt">{{ $money($t->amount()) }}</span>
        </div>
      @empty
        <x-empty-state icon="banknote" title="No payments yet" text="Payments appear here as soon as you enroll members or record renewals." />
      @endforelse
    </div>
  </section>
  <section class="card" data-animate style="--i:11">
    <div class="card-head">
      <div><h3>Recently enrolled</h3><p>Newest members</p></div>
      <a href="{{ route('members.index') }}" class="card-link">All members <x-icon name="arrow-right" :size="15" /></a>
    </div>
    <div class="list">
      @forelse ($recentMembers as $m)
        <a class="list-item" href="{{ route('members.show', $m) }}">
          <x-avatar :name="$m->name" size="sm" />
          <div class="grow"><b>{{ $m->name }}</b><small>{{ $m->package?->name ?? 'No package' }} · joined {{ $m->joined_on->format('M j') }}</small></div>
          <x-member-status :member="$m" />
        </a>
      @empty
        <x-empty-state icon="users" title="No members yet" text="Enroll your first member to see them here.">
          <a href="{{ route('members.create') }}" class="btn btn-primary"><x-icon name="user-plus" :size="17" /> Enroll member</a>
        </x-empty-state>
      @endforelse
    </div>
  </section>
</div>
@endsection
