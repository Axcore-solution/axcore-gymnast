@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Members</h1>
  <a href="{{ route('members.create') }}" class="btn btn-primary">Enroll a Member</a>
</div>
<div class="card" style="margin-bottom:16px;">
  <form method="GET">
    <input type="text" name="q" placeholder="Search by name or email" value="{{ request('q') }}">
  </form>
</div>
<div class="card">
  <table>
    <thead><tr><th>Name</th><th>Package</th><th>Next Due</th><th>Status</th></tr></thead>
    <tbody>
      @forelse ($members as $member)
        <tr>
          <td><a href="{{ route('members.show', $member) }}">{{ $member->name }}</a></td>
          <td>{{ $member->package?->name ?? '-' }}</td>
          <td>
            {{ $member->next_due_on?->format('M j, Y') }}
            @if ($member->isDefaulter())<span class="badge badge-danger" style="margin-left:6px;">Overdue</span>@endif
          </td>
          <td><span class="badge badge-{{ $member->status === 'active' ? 'ok' : 'danger' }}">{{ ucfirst($member->status) }}</span></td>
        </tr>
      @empty
        <tr><td colspan="4">No members found.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div style="margin-top:14px;">{{ $members->links() }}</div>
</div>
@endsection
