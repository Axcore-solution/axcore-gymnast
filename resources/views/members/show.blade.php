@extends('layouts.app')
@section('title', $member->name)
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); @endphp
<a href="{{ route('members.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> Members</a>

<div class="page-head" data-animate>
  <div style="display:flex;align-items:center;gap:16px">
    <x-avatar :name="$member->name" size="lg" />
    <div>
      <h1>{{ $member->name }}</h1>
      <p style="display:flex;gap:10px;align-items:center;flex-wrap:wrap"><span class="code">{{ $member->code() }}</span> <x-member-status :member="$member" /> <span>{{ $member->package?->name ?? 'No package' }}</span></p>
    </div>
  </div>
  <div class="page-actions">
    @if ($member->status === 'active')
      <form method="POST" action="{{ route('members.record-payment', $member) }}" data-confirm="Record a {{ $member->package ? $money($member->package->price()) : '' }} payment for {{ $member->name }} and move the next due date forward?" data-confirm-title="Record payment" data-confirm-label="Record payment" data-confirm-tone="primary">
        @csrf
        <button type="submit" class="btn btn-primary"><x-icon name="banknote" :size="17" /> Record payment</button>
      </form>
    @endif
    <a href="{{ route('members.card', $member) }}" class="btn btn-secondary"><x-icon name="id-card" :size="17" /> Membership card</a>
    <div class="dropdown">
      <button type="button" class="btn btn-secondary btn-icon" data-dropdown-toggle aria-label="More actions"><x-icon name="more" :size="18" /></button>
      <div class="menu" role="menu">
        <a href="{{ route('members.waiver', $member) }}" target="_blank" rel="noopener"><x-icon name="pen" :size="17" /> Waiver PDF</a>
        <a href="{{ route('export', ['dataset' => 'statement', 'member' => $member->id, 'format' => 'pdf']) }}"><x-icon name="file-text" :size="17" /> Statement PDF</a>
        <a href="{{ route('export', ['dataset' => 'statement', 'member' => $member->id, 'format' => 'csv']) }}"><x-icon name="sheet" :size="17" /> Statement CSV</a>
        <a href="{{ route('export', ['dataset' => 'statement', 'member' => $member->id, 'format' => 'print']) }}" target="_blank" rel="noopener"><x-icon name="printer" :size="17" /> Print statement</a>
        <div class="sep"></div>
        @if ($member->status === 'active')
          <form method="POST" action="{{ route('members.cancel', $member) }}" data-confirm="{{ $member->name }} will be marked as cancelled and won't appear as overdue. You can reactivate them later." data-confirm-title="Cancel membership?" data-confirm-label="Cancel membership">
            @csrf
            <button type="submit" style="color:var(--red-600)"><x-icon name="ban" :size="17" /> Cancel membership</button>
          </form>
        @else
          <form method="POST" action="{{ route('members.reactivate', $member) }}">
            @csrf
            <button type="submit"><x-icon name="refresh" :size="17" /> Reactivate membership</button>
          </form>
        @endif
      </div>
    </div>
  </div>
</div>

@if ($member->isDefaulter())
  <div class="callout danger" data-animate style="margin-bottom:18px">
    <x-icon name="alert" :size="20" />
    <div><b>Payment overdue by {{ $member->daysOverdue() }} days.</b> It was due on {{ $member->next_due_on->format('M j, Y') }}. Record the payment once it's collected.</div>
  </div>
@elseif ($member->isExpiringSoon())
  <div class="callout warn" data-animate style="margin-bottom:18px">
    <x-icon name="hourglass" :size="20" />
    <div><b>Package ends {{ $member->package_ends_on->format('M j, Y') }}.</b> A good moment to offer a renewal.</div>
  </div>
@endif

<div class="grid grid-main">
  <div class="stack">
    <section class="card" data-animate style="--i:1">
      <div class="card-head"><div><h3>Membership</h3></div></div>
      <div class="card-body">
        <dl class="dl">
          <dt>Package</dt><dd>{{ $member->package?->name ?? 'No package' }}@if ($member->package) · {{ $money($member->package->price()) }}@endif</dd>
          <dt>Joined</dt><dd>{{ $member->joined_on->format('M j, Y') }}</dd>
          <dt>Next payment due</dt><dd>{{ $member->next_due_on?->format('M j, Y') ?? 'Not set' }}</dd>
          @if ($member->package_ends_on)<dt>Package ends</dt><dd>{{ $member->package_ends_on->format('M j, Y') }}</dd>@endif
          <dt>Email</dt><dd>@if ($member->email)<a class="card-link" href="mailto:{{ $member->email }}">{{ $member->email }}</a>@else Not added @endif</dd>
          <dt>Phone</dt><dd>@if ($member->phone)<a class="card-link" href="tel:{{ preg_replace('/[^0-9+]/', '', $member->phone) }}">{{ $member->phone }}</a>@else Not added @endif</dd>
          <dt>Waiver</dt><dd>{{ $member->waiver_signed_at ? 'Signed on screen, '.$member->waiver_signed_at->format('M j, Y') : 'To be signed on paper' }}</dd>
        </dl>
      </div>
    </section>

    <section class="card" data-animate style="--i:2">
      <div class="card-head">
        <div><h3>Payment history</h3><p>{{ $payments->count() }} payments · {{ $money($payments->sum(fn ($p) => $p->amount())) }} in total</p></div>
      </div>
      @if ($payments->count())
        <div class="table-wrap">
          <table class="table responsive">
            <thead><tr><th>Date</th><th>Description</th><th class="num">Amount</th><th><span class="sr-only">Invoice</span></th></tr></thead>
            <tbody>
              @foreach ($payments as $p)
                <tr>
                  <td data-label="Date" class="nowrap">{{ $p->occurred_on->format('M j, Y') }}</td>
                  <td data-label="Description">{{ $p->description }}</td>
                  <td data-label="Amount" class="num"><b>{{ $money($p->amount()) }}</b></td>
                  <td><div class="row-actions">
                    <a class="btn btn-ghost btn-sm" href="{{ route('invoices.show', $p->id) }}" target="_blank" rel="noopener"><x-icon name="eye" :size="15" /> View</a>
                    <a class="btn btn-secondary btn-sm" href="{{ route('invoices.show', ['transaction' => $p->id, 'download' => 1]) }}"><x-icon name="download" :size="15" /> Invoice</a>
                  </div></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <x-empty-state icon="receipt" title="No payments yet" />
      @endif
    </section>
  </div>

  <aside class="stack">
    <section class="card" data-animate style="--i:3">
      <div class="card-head"><div><h3>Membership card</h3><p>With your logo and a QR code</p></div></div>
      <a href="{{ route('members.card', $member) }}" style="display:block;padding:18px 22px 6px">
        @include('members.partials.card-thumb')
      </a>
      <div class="quick-actions">
        <a class="qa" href="{{ route('members.card', $member) }}"><span class="icon-chip"><x-icon name="printer" :size="17" /></span>Print card</a>
        <a class="qa" href="{{ route('members.card.pdf', ['member' => $member, 'download' => 1]) }}"><span class="icon-chip teal"><x-icon name="download" :size="17" /></span>Card PDF</a>
      </div>
    </section>
    <section class="card" data-animate style="--i:4">
      <div class="card-head"><div><h3>Documents</h3></div></div>
      <div class="list">
        <a class="list-item" href="{{ route('members.waiver', $member) }}" target="_blank" rel="noopener"><span class="icon-chip"><x-icon name="pen" :size="17" /></span><div class="grow"><b>Liability waiver</b><small>{{ $member->waiver_signed_at ? 'Signed digitally' : 'Print and sign' }}</small></div><x-icon name="external" :size="16" class="faint" /></a>
        <a class="list-item" href="{{ route('export', ['dataset' => 'statement', 'member' => $member->id, 'format' => 'pdf']) }}"><span class="icon-chip green"><x-icon name="file-text" :size="17" /></span><div class="grow"><b>Payment statement</b><small>All payments as a PDF</small></div><x-icon name="download" :size="16" class="faint" /></a>
      </div>
    </section>
  </aside>
</div>
@endsection
