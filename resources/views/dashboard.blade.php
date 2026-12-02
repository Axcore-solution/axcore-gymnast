@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Dashboard</h1>
  <a href="{{ route('members.create') }}" class="btn btn-primary">Enroll a Member</a>
</div>

<div class="stat-grid">
  <div class="stat-tile">
    <div class="lbl">Total Members</div>
    <div class="val">{{ $totalMembers }}</div>
  </div>
  <div class="stat-tile">
    <div class="lbl">Instructors</div>
    <div class="val">{{ $totalInstructors }}</div>
  </div>
  <div class="stat-tile">
    <div class="lbl">Revenue This Month</div>
    <div class="val">${{ number_format($revenueThisMonth, 2) }}</div>
  </div>
  <div class="stat-tile {{ $defaultersCount > 0 ? 'danger' : '' }}">
    <div class="lbl">Defaulters</div>
    <div class="val">{{ $defaultersCount }}</div>
  </div>
  <div class="stat-tile {{ $expiringSoonCount > 0 ? 'warn' : '' }}">
    <div class="lbl">Expiring Soon (7d)</div>
    <div class="val">{{ $expiringSoonCount }}</div>
  </div>
</div>

@if ($defaultersCount > 0 || $expiringSoonCount > 0)
<div class="card" style="margin-bottom:24px; border-color:#fde68a; background:#fffbeb;">
  <strong>Heads up:</strong>
  @if ($defaultersCount > 0) {{ $defaultersCount }} member(s) haven't paid on time. @endif
  @if ($expiringSoonCount > 0) {{ $expiringSoonCount }} package(s) expiring within 7 days. @endif
  <a href="{{ route('defaulters.index') }}" style="text-decoration:underline; font-weight:600;">View defaulters report &rarr;</a>
</div>
@endif

<div class="card">
  <h3 style="margin-top:0;">Recently Enrolled</h3>
  <table>
    <thead><tr><th>Name</th><th>Package</th><th>Joined</th><th>Status</th></tr></thead>
    <tbody>
      @forelse ($recentMembers as $member)
        <tr>
          <td><a href="{{ route('members.show', $member) }}">{{ $member->name }}</a></td>
          <td>{{ $member->package?->name ?? '-' }}</td>
          <td>{{ $member->joined_on->format('M j, Y') }}</td>
          <td><span class="badge badge-{{ $member->status === 'active' ? 'ok' : 'danger' }}">{{ ucfirst($member->status) }}</span></td>
        </tr>
      @empty
        <tr><td colspan="4">No members enrolled yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
