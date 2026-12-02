@php $loc = \Axcore\CoreSaas\Support\Locales::current(); @endphp
<div class="hd">{{ __('Language') }}</div>
@foreach (\Axcore\CoreSaas\Support\Locales::ALL as $code => $row)
  <a href="{{ route('settings.language', $code) }}" role="menuitem" lang="{{ $row[2] }}" @if ($code === $loc) aria-current="true" class="on" @endif><x-icon name="{{ $code === $loc ? 'check' : 'globe' }}" :size="17" /> {{ $row[0] }}<small>{{ $row[1] }}</small></a>
@endforeach
