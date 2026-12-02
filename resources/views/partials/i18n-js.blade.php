@php
  $i18n = [
    'lang' => \Axcore\CoreSaas\Support\Locales::htmlLang(),
    'areYouSure' => __('Are you sure?'),
    'confirm' => __('Confirm'),
    'cancel' => __('Cancel'),
    'dismiss' => __('Dismiss'),
    'signed' => __('Signed. Thank you.'),
  ];
@endphp
<script>window.I18N = {!! json_encode($i18n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!};</script>
