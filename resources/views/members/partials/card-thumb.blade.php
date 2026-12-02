@once
  @push('head')
    <style>@include('core-saas::cards.styles')</style>
  @endpush
@endonce
<div class="card-frame thumb" style="margin:0 auto">
  @include('core-saas::cards.front', $cardView)
</div>
