<div class="hd">{{ __('Theme') }}</div>
<div class="theme-seg" role="radiogroup" aria-label="{{ __('Theme') }}">
  <button type="button" role="radio" aria-checked="false" data-theme-set="system">{!! \App\Support\Icons::svg('monitor', 16) !!}<span>{{ __('System') }}</span></button>
  <button type="button" role="radio" aria-checked="false" data-theme-set="light">{!! \App\Support\Icons::svg('sun', 16) !!}<span>{{ __('Light') }}</span></button>
  <button type="button" role="radio" aria-checked="false" data-theme-set="dark">{!! \App\Support\Icons::svg('moon', 16) !!}<span>{{ __('Dark') }}</span></button>
</div>
