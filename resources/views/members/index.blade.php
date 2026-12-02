@extends('layouts.app')
@section('title', 'Members')
@section('content')
<div class="page-head" data-animate>
  <div>
    <h1>Members</h1>
    <p>{{ $counts['active'] }} active · {{ $counts['overdue'] }} overdue · {{ $counts['all'] }} in total</p>
  </div>
  <div class="page-actions">
    <x-export-menu dataset="members" :params="['tab' => $tab === 'all' ? null : $tab, 'q' => $q]" />
    <a href="{{ route('members.create') }}" class="btn btn-primary"><x-icon name="user-plus" :size="17" /> Enroll member</a>
  </div>
</div>

<section class="card" data-animate style="--i:1">
  <div class="toolbar">
    <nav class="tabs" aria-label="Filter members">
      @foreach (\App\Http\Controllers\MemberController::TABS as $key => $label)
        <a href="{{ route('members.index', array_filter(['tab' => $key === 'all' ? null : $key, 'q' => $q])) }}" class="{{ $tab === $key ? 'active' : '' }}" @if ($tab === $key) aria-current="page" @endif>
          {{ $label }} <span class="n">{{ $counts[$key] }}</span>
        </a>
      @endforeach
    </nav>
    <form class="search-inline" method="GET" action="{{ route('members.index') }}" role="search">
      @if ($tab !== 'all')<input type="hidden" name="tab" value="{{ $tab }}">@endif
      <x-icon name="search" :size="16" />
      <input type="search" name="q" value="{{ $q }}" placeholder="Search name, email, phone or ID" aria-label="Search members">
    </form>
  </div>

  @if ($members->count())
    <div class="table-wrap">
      <table class="table responsive">
        <thead>
          <tr><th>Member</th><th>ID</th><th>Package</th><th>Next due</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr>
        </thead>
        <tbody>
          @foreach ($members as $m)
            <tr>
              <td class="primary">
                <a class="cell-user" href="{{ route('members.show', $m) }}">
                  <x-avatar :name="$m->name" />
                  <span style="min-width:0"><b>{{ $m->name }}</b><small>{{ $m->email ?: ($m->phone ?: 'No contact details') }}</small></span>
                </a>
              </td>
              <td data-label="ID"><span class="code">{{ $m->code() }}</span></td>
              <td data-label="Package">{{ $m->package?->name ?? 'No package' }}</td>
              <td data-label="Next due" class="nowrap">
                {{ $m->next_due_on?->format('M j, Y') ?? 'Not set' }}
                @if ($m->isDefaulter())<div class="faint" style="font-size:12px">{{ $m->daysOverdue() }} days late</div>@endif
              </td>
              <td data-label="Status"><x-member-status :member="$m" /></td>
              <td>
                <div class="row-actions">
                  <a class="btn btn-ghost btn-sm btn-icon" href="{{ route('members.card', $m) }}" title="Membership card" aria-label="Membership card for {{ $m->name }}"><x-icon name="id-card" :size="17" /></a>
                  <a class="btn btn-secondary btn-sm" href="{{ route('members.show', $m) }}">Open <x-icon name="chevron-right" :size="15" /></a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $members->links('pagination.gymnast') }}
  @elseif ($q !== '' || $tab !== 'all')
    <x-empty-state icon="search" title="No members match" text="Try a different name, email, phone number or member ID, or clear the filter.">
      <a href="{{ route('members.index') }}" class="btn btn-secondary">Clear filters</a>
    </x-empty-state>
  @else
    <x-empty-state icon="users" title="Your member list starts here" text="Enroll your first member. Their waiver, membership card and invoice are created automatically.">
      <a href="{{ route('members.create') }}" class="btn btn-primary"><x-icon name="user-plus" :size="17" /> Enroll member</a>
    </x-empty-state>
  @endif
</section>
@endsection
