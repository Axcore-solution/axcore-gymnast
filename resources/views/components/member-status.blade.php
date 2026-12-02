@props(['member'])
@php
  [$cls, $text] = match ($member->uiStatus()) {
      'cancelled' => ['badge-neutral', 'Cancelled'],
      'overdue' => ['badge-danger', 'Overdue'],
      'expiring' => ['badge-warning', 'Expiring soon'],
      default => ['badge-success', 'Active'],
  };
@endphp
<span class="badge {{ $cls }}">{{ $text }}</span>
