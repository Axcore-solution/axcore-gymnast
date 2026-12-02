@props(['member'])
@php
  [$cls, $text] = match ($member->uiStatus()) {
      'cancelled' => ['badge-neutral', __('Cancelled')],
      'overdue' => ['badge-danger', __('Overdue')],
      'expiring' => ['badge-warning', __('Expiring soon')],
      default => ['badge-success', __('Active')],
  };
@endphp
<span class="badge {{ $cls }}">{{ $text }}</span>
