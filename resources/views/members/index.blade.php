@extends('layouts.app')
@section('title', __('Members'))
@section('content')
<div class="page-head" data-animate>
  <div>
    <h1>{{ __('Members') }}</h1>
    <p>{{ __(':active active · :overdue overdue · :all in total', ['active' => $counts['active'], 'overdue' => $counts['overdue'], 'all' => $counts['all']]) }}</p>
  </div>
  <div class="page-actions">
    <x-export-menu dataset="members" :params="['tab' => $tab === 'all' ? null : $tab, 'q' => $q]" />
    <a href="{{ route('members.create') }}" class="btn btn-primary"><x-icon name="user-plus" :size="17" /> {{ __('Enroll member') }}</a>
  </div>
</div>

<section class="card" data-animate style="--i:1">
  <div class="toolbar">
    <nav class="tabs" aria-label="{{ __('Filter members') }}">
      @foreach (\App\Http\Controllers\MemberController::TABS as $key => $label)
        <a href="{{ route('members.index', array_filter(['tab' => $key === 'all' ? null : $key, 'q' => $q])) }}" class="{{ $tab === $key ? 'active' : '' }}" @if ($tab === $key) aria-current="page" @endif>
          {{ __($label) }} <span class="n">{{ $counts[$key] }}</span>
        </a>
      @endforeach
    </nav>
    <form class="search-inline" method="GET" action="{{ route('members.index') }}" role="search">
      @if ($tab !== 'all')<input type="hidden" name="tab" value="{{ $tab }}">@endif
      <x-icon name="search" :size="16" />
      <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('Search name, email, phone or ID') }}" aria-label="{{ __('Search members') }}">
    </form>
  </div>

  @if ($members->count())
    <div class="table-wrap">
      <table class="table responsive">
        <thead>
          <tr><th>{{ __('Member') }}</th><th>ID</th><th>{{ __('Package') }}</th><th>{{ __('Next due') }}</th><th>{{ __('Status') }}</th><th><span class="sr-only">{{ __('Actions') }}</span></th></tr>
        </thead>
        <tbody>
          @foreach ($members as $m)
            <tr>
              <td class="primary">
                <a class="cell-user" href="{{ route('members.show', $m) }}">
                  <x-avatar :name="$m->name" />
                  <span style="min-width:0"><b>{{ $m->name }}</b><small>{{ $m->email ?: ($m->phone ?: __('No contact details')) }}</small></span>
                </a>
              </td>
              <td data-label="ID"><span class="code">{{ $m->code() }}</span></td>
              <td data-label="{{ __('Package') }}">{{ $m->package?->name ?? __('No package') }}</td>
              <td data-label="{{ __('Next due') }}" class="nowrap">
                {{ \App\Support\Fmt::date($m->next_due_on) ?: __('Not set') }}
                @if ($m->isDefaulter())<div class="faint" style="font-size:12px">{{ __(':count days late', ['count' => $m->daysOverdue()]) }}</div>@endif
              </td>
              <td data-label="{{ __('Status') }}"><x-member-status :member="$m" /></td>
              <td>
                <div class="row-actions">
                  <a class="btn btn-ghost btn-sm btn-icon" href="{{ route('members.card', $m) }}" title="{{ __('Membership card') }}" aria-label="{{ __('Membership card for :name', ['name' => $m->name]) }}"><x-icon name="id-card" :size="17" /></a>
                  <a class="btn btn-secondary btn-sm" href="{{ route('members.show', $m) }}">{{ __('Open') }} <x-icon name="chevron-right" :size="15" /></a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $members->links('pagination.gymnast') }}
  @elseif ($q !== '' || $tab !== 'all')
    <x-empty-state icon="search" :title="__('No members match')" :text="__('Try a different name, email, phone number or member ID, or clear the filter.')">
      <a href="{{ route('members.index') }}" class="btn btn-secondary">{{ __('Clear filters') }}</a>
    </x-empty-state>
  @else
    <x-empty-state icon="users" :title="__('Your member list starts here')" :text="__('Enroll your first member. Their waiver, membership card and invoice are created automatically.')">
      <a href="{{ route('members.create') }}" class="btn btn-primary"><x-icon name="user-plus" :size="17" /> {{ __('Enroll member') }}</a>
    </x-empty-state>
  @endif
</section>
@endsection
