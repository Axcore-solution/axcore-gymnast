@php $loc = \Axcore\CoreSaas\Support\Locales::current(); @endphp
<nav class="lang-inline" aria-label="{{ __('Language') }}">
  @foreach (\Axcore\CoreSaas\Support\Locales::ALL as $code => $row)
    <a href="{{ url('/lang/'.$code) }}" lang="{{ $row[2] }}" title="{{ $row[0] }}" @if ($code === $loc) aria-current="true" class="on" @endif>{{ $row[1] }}</a>
  @endforeach
</nav>
