@extends('layouts.app')
@section('title', __('Packages'))
@section('content')
<div class="page-head" data-animate>
  <div><h1>{{ __('Packages') }}</h1><p>{{ __('Your membership plans and prices. Members are enrolled on one of these.') }}</p></div>
  <div class="page-actions">
    <x-export-menu dataset="packages" />
    <a href="{{ route('packages.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('New package') }}</a>
  </div>
</div>

@if ($packages->isEmpty())
  <div class="card" data-animate>
    <x-empty-state icon="package" :title="__('Create your first package')" :text="__('For example Monthly Unlimited, 3 Months or Annual. You decide the price and length.')">
      <a href="{{ route('packages.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('New package') }}</a>
    </x-empty-state>
  </div>
@else
  <div class="grid grid-3">
    @foreach ($packages as $i => $p)
      <article class="card card-pad lift" data-animate style="--i:{{ $i + 1 }};{{ $p->active ? '' : 'opacity:.72' }}">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px">
          <span class="icon-chip {{ $p->active ? '' : 'amber' }}"><x-icon name="package" :size="19" /></span>
          <span class="badge {{ $p->active ? 'badge-success' : 'badge-neutral' }}">{{ $p->active ? __('Active') : __('Archived') }}</span>
        </div>
        <h3 style="margin-top:14px;font-size:17px">{{ $p->name }}</h3>
        <div style="font:600 30px/1.1 var(--font-display);margin-top:8px;letter-spacing:-.02em">{{ \App\Support\Money::format($p->price()) }}
          <span class="muted" style="font:500 13px var(--font-body)">/ {{ $p->duration_months == 1 ? __('month') : __(':count months', ['count' => $p->duration_months]) }}</span></div>
        <p class="muted mt-2" style="font-size:13px">{{ $p->duration_months == 1 ? __('Renews every month') : __('Paid upfront for :count months', ['count' => $p->duration_months]) }}</p>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:18px;padding-top:14px;border-top:1px solid var(--ink-100)">
          <span style="font-size:13px"><b>{{ $p->active_count }}</b> <span class="muted">{{ __('active members') }}</span></span>
          <div class="row-actions">
            <a href="{{ route('packages.edit', $p) }}" class="btn btn-secondary btn-sm"><x-icon name="edit" :size="15" /> {{ __('Edit') }}</a>
            <form method="POST" action="{{ route('packages.destroy', $p) }}" @if ($p->active) data-confirm="{{ __('Archived packages are hidden when enrolling new members. Existing members keep it.') }}" data-confirm-title="{{ __('Archive :name?', ['name' => $p->name]) }}" data-confirm-label="{{ __('Archive') }}" @endif>
              @csrf @method('DELETE')
              <button class="btn btn-ghost btn-sm" type="submit">{{ $p->active ? __('Archive') : __('Restore') }}</button>
            </form>
          </div>
        </div>
      </article>
    @endforeach
  </div>
@endif
@endsection
