@php
  use Axcore\CoreSaas\Support\Currencies;
  use Axcore\CoreSaas\Support\Locales;
  $loc = Locales::current();
  $cur = request()->attributes->get('display_currency', Currencies::DEFAULT);
  $price = array_map(fn ($v) => is_string($v) ? preg_replace('/[.,]00(?!\d)/u', '', $v) : $v, Currencies::price($cur));
  $sym = Currencies::symbol($cur);
  $usd = array_map(fn ($v) => is_string($v) ? preg_replace('/[.,]00(?!\d)/u', '', $v) : $v, Currencies::price('USD'));
  $saving = preg_replace('/[.,]00(?!\d)/u', '', Currencies::format(Currencies::PRICES[$cur][0] * 12 - Currencies::PRICES[$cur][1], $cur));
  $site = 'https://gymnast.axcore.org';
  $ogLocales = ['en_US' => 'en_US', 'en_GB' => 'en_GB', 'it' => 'it_IT', 'de' => 'de_DE', 'pt' => 'pt_PT'];
  $faq = [
    [__('How secure is our member and payment data?'), __("Gymnast is built and hosted to handle real member and payment data responsibly, with your gym's data kept separate from every other gym on the platform. We're happy to walk through the specifics of hosting and data handling during your demo.")],
    [__('We currently run everything on spreadsheets. How hard is it to switch?'), __("Most of the work is entering your current members once. After that Gymnast takes over enrollment, waivers, ID cards and invoicing automatically, and we guide you through the setup during onboarding so you're not doing it alone.")],
    [__('Can Gymnast handle more than one gym location?'), __("Each gym owner gets their own account. If you run multiple locations, tell us on your demo call and we'll work out with you how member and billing data should be organized across them.")],
    [__('Can my instructors log in, or is this only for the owner?'), __("Instructors and staff are added to Gymnast so you can track their pay and role. We'll talk through what level of access makes sense for your team during the demo.")],
    [__('What happens if we want to cancel?'), __("Gymnast is billed monthly or yearly with no lock-in beyond the billing period you choose. If you decide to cancel, it simply won't renew, and we'll help you with the process.")],
    [__('Is there a free trial, or do I have to buy it first to try it?'), __("Yes. Start a free 14-day trial in a minute, with no credit card. Every feature is unlocked and there are no limits, so you can set up your own packages and enroll real members before you decide. If you would rather have a guided tour first, request a free demo and we will walk you through Gymnast live.")],
  ];
  $incl = [__('Member enrollment with your own packages'), __('Waivers, ID cards and invoices, automatic'), __('Defaulters report and owner dashboard'), __('Instructor and staff pay management'), __('Accounting ledger, expenses and reports'), __('CSV, PDF and print exports')];
  $features = [__('Member enrollment with your own packages and pricing'), __('Digital liability waivers signed on screen or on paper'), __('Branded membership ID cards with QR code'), __('Automatic invoices for every payment'), __('Instructor and staff pay management'), __('Accounting ledger, expenses and financial reports'), __('Defaulters and expiring-membership report'), __('Owner dashboard on phone and desktop')];
  $ld = [
    '@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => 'Gymnast', 'applicationCategory' => 'BusinessApplication',
    'applicationSubCategory' => __('Gym management software'), 'operatingSystem' => __('Web browser on desktop, tablet and mobile'),
    'inLanguage' => Locales::htmlLang(), 'url' => $site.'/', 'image' => $site.'/assets/brand/og-image.png',
    'description' => __('Gymnast is gym management software for gym and fitness studio owners: member enrollment with custom packages, digital liability waivers, branded membership ID cards with QR codes, automatic invoices, instructor pay, accounting and a defaulters report in one dashboard.'),
    'featureList' => $features,
    'offers' => [
      ['@type' => 'Offer', 'name' => 'Gymnast '.__('Monthly'), 'price' => '29.00', 'priceCurrency' => 'USD', 'url' => $site.'/#pricing', 'priceSpecification' => ['@type' => 'UnitPriceSpecification', 'price' => '29.00', 'priceCurrency' => 'USD', 'referenceQuantity' => ['@type' => 'QuantitativeValue', 'value' => '1', 'unitCode' => 'MON']]],
      ['@type' => 'Offer', 'name' => 'Gymnast '.__('Yearly'), 'price' => '299.00', 'priceCurrency' => 'USD', 'url' => $site.'/#pricing', 'priceSpecification' => ['@type' => 'UnitPriceSpecification', 'price' => '299.00', 'priceCurrency' => 'USD', 'referenceQuantity' => ['@type' => 'QuantitativeValue', 'value' => '1', 'unitCode' => 'ANN']]],
    ],
    'publisher' => ['@type' => 'Organization', 'name' => 'Axcore Solutions', 'url' => 'https://axcore.org', 'logo' => $site.'/assets/brand/axcore-logo.png', 'email' => 'mail@axcore.org', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Pontedera', 'postalCode' => '56025', 'addressCountry' => 'IT']],
  ];
  $ldFaq = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn ($x) => ['@type' => 'Question', 'name' => $x[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $x[1]]], $faq)];
  $jf = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG;
@endphp
<!doctype html>
<html lang="{{ Locales::htmlLang() }}" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ __('Gymnast: Gym Management Software | Axcore Solutions') }}</title>
<meta name="description" content="{{ __('Run your gym from one dashboard: member enrollment, waivers, ID cards, invoices, payroll and accounting. Start a free 14-day trial, no credit card. Then from :price/mo.', ['price' => $price['monthly']]) }}">
<link rel="canonical" href="{{ $site }}/">
@foreach (Locales::ALL as $code => $row)
<link rel="alternate" hreflang="{{ $row[2] }}" href="{{ $site }}/?lang={{ $code }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $site }}/">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="theme-color" content="#090d22">
@include('partials.theme-head')
<link rel="icon" href="/assets/brand/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/brand/favicon-32.png">
<link rel="apple-touch-icon" href="/assets/brand/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Gymnast by Axcore Solutions">
<meta property="og:title" content="{{ __('Gymnast: Gym Management Software') }}">
<meta property="og:description" content="{{ __('Members, waivers, ID cards, invoices and accounting in one dashboard for your gym. Start a free 14-day trial, then from :price/month.', ['price' => $price['monthly']]) }}">
<meta property="og:url" content="{{ $site }}/">
<meta property="og:image" content="{{ $site }}/assets/brand/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ __('Gymnast, gym management software by Axcore Solutions') }}">
<meta property="og:locale" content="{{ $ogLocales[$loc] }}">
@foreach ($ogLocales as $code => $og)@if ($code !== $loc)
<meta property="og:locale:alternate" content="{{ $og }}">
@endif @endforeach
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ __('Gymnast: Gym Management Software') }}">
<meta name="twitter:description" content="{{ __('Members, waivers, ID cards, invoices and accounting in one dashboard for your gym. From :price/month.', ['price' => $price['monthly']]) }}">
<meta name="twitter:image" content="{{ $site }}/assets/brand/og-image.png">
<link rel="preload" href="/assets/fonts/inter-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/poppins-latin-700.woff2" as="font" type="font/woff2" crossorigin>
<script>document.documentElement.classList.replace('no-js','js')</script>
<style>
@font-face{font-family:Inter;font-style:normal;font-weight:100 900;font-display:swap;src:url(/assets/fonts/inter-latin-wght.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:Inter;font-style:normal;font-weight:100 900;font-display:swap;src:url(/assets/fonts/inter-latin-ext-wght.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}
@font-face{font-family:Poppins;font-style:normal;font-weight:500;font-display:swap;src:url(/assets/fonts/poppins-latin-500.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:Poppins;font-style:normal;font-weight:600;font-display:swap;src:url(/assets/fonts/poppins-latin-600.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:Poppins;font-style:normal;font-weight:700;font-display:swap;src:url(/assets/fonts/poppins-latin-700.woff2) format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:Poppins;font-style:normal;font-weight:500;font-display:swap;src:url(/assets/fonts/poppins-latin-ext-500.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}
@font-face{font-family:Poppins;font-style:normal;font-weight:600;font-display:swap;src:url(/assets/fonts/poppins-latin-ext-600.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}
@font-face{font-family:Poppins;font-style:normal;font-weight:700;font-display:swap;src:url(/assets/fonts/poppins-latin-ext-700.woff2) format("woff2");unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}

:root{
  --navy:#090d22;--navy2:#0e1331;--navy3:#161c45;
  --indigo:#382dd7;--indigo6:#2c22b5;--indigo4:#6c63ff;--indigo3:#9a95ff;--indigo05:#eef0ff;
  --teal:#1fc8bc;--teal6:#12a097;--teal05:#e7fbf8;
  --ink:#0b1024;--ink2:#2a3047;--muted:#5a6178;--subtle:#8a90a6;
  --bg:#f6f7fb;--line:#e7e8f0;--line2:#d8dbe7;
  --red:#e5484d;--red05:#fff1f1;--amber:#d98a0b;--amber05:#fff7e8;
  --r:16px;--r-lg:22px;
  --sh:0 18px 40px -18px rgba(11,16,36,.22),0 2px 6px rgba(11,16,36,.05);
  --sh-lg:0 50px 100px -40px rgba(5,8,24,.6),0 18px 40px -20px rgba(5,8,24,.35);
  --ease:cubic-bezier(.2,.8,.2,1);
  --hh:76px;
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%;overflow-x:clip}
body{margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;font-size:16px;line-height:1.6;color:var(--ink);background:#fff;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;overflow-x:clip}
img,svg{display:block;max-width:100%}
a{color:inherit;text-decoration:none}
button{font:inherit}
h1,h2,h3,h4{font-family:Poppins,Inter,ui-sans-serif,system-ui,sans-serif;line-height:1.14;letter-spacing:-.022em;margin:0}
h1,h2{text-wrap:balance}
p{margin:0}
ul,ol{margin:0;padding:0;list-style:none}
::selection{background:rgba(56,45,215,.2)}
:focus-visible{outline:3px solid var(--indigo4);outline-offset:3px;border-radius:10px}
.wrap{width:100%;max-width:1260px;margin:0 auto;padding:0 22px}
section{scroll-margin-top:70px}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
.skip{position:fixed;left:14px;top:-80px;z-index:100;background:#fff;color:var(--ink);padding:10px 16px;border-radius:10px;font-weight:600;box-shadow:var(--sh)}
.skip:focus{top:14px}
.i{width:20px;height:20px;flex:none;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* ---------- buttons ---------- */
.btn{--h:46px;display:inline-flex;align-items:center;justify-content:center;gap:9px;height:var(--h);padding:0 20px;border-radius:999px;border:1px solid transparent;font:600 15px/1 Inter,sans-serif;letter-spacing:-.005em;cursor:pointer;white-space:nowrap;-webkit-tap-highlight-color:transparent;transition:transform .25s var(--ease),box-shadow .3s var(--ease),background .2s,border-color .2s,color .2s}
.btn:active{transform:translateY(1px) scale(.98)}
.btn .i{width:18px;height:18px;transition:transform .25s var(--ease)}
.btn:hover .i-go{transform:translateX(3px)}
.btn-lg{--h:54px;padding:0 26px;font-size:16px}
.btn-primary{color:#fff;background:linear-gradient(135deg,#7069ff -30%,var(--indigo) 50%,#2a1fb4 120%);box-shadow:0 10px 24px -10px rgba(56,45,215,.75),inset 0 1px 0 rgba(255,255,255,.22)}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 18px 34px -12px rgba(56,45,215,.8),inset 0 1px 0 rgba(255,255,255,.26)}
.btn-glass{color:#fff;background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.2)}
.btn-glass:hover{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.34)}
.btn-line{color:var(--ink);background:#fff;border-color:var(--line2)}
.btn-line:hover{border-color:var(--ink2);transform:translateY(-1px)}
.btn-block{width:100%}

/* ---------- header ---------- */
.hdr{position:fixed;inset:0 0 auto;z-index:60;transition:background .35s var(--ease),box-shadow .35s var(--ease)}
.hdr-bar{height:var(--hh);display:flex;align-items:center;gap:18px;transition:height .35s var(--ease)}
.brand{position:relative;display:block;flex:none}
.brand img{height:30px;width:auto;transition:opacity .35s var(--ease),height .35s var(--ease)}
.brand .on-light{position:absolute;inset:0 auto auto 0;opacity:0}
.nav{display:none;align-items:center;gap:2px}
.nav a{padding:11px 14px;border-radius:999px;font-size:15px;font-weight:550;color:rgba(255,255,255,.76);transition:color .2s,background .2s}
.nav a:hover{color:#fff;background:rgba(255,255,255,.08)}
.hdr-cta{display:flex;align-items:center;gap:10px;margin-left:auto}
.hdr .btn{--h:44px;padding:0 18px;font-size:14.5px}
.hdr .login{color:#fff;border-color:rgba(255,255,255,.22);background:transparent}
.hdr .login:hover{background:rgba(255,255,255,.1)}
.hdr .demo-btn{display:none}
.burger{width:44px;height:44px;border-radius:12px;display:inline-grid;place-items:center;border:1px solid rgba(255,255,255,.22);background:rgba(255,255,255,.06);color:#fff;cursor:pointer;transition:background .2s,border-color .2s,color .2s}
.burger span{position:relative;display:block;width:18px;height:2px;border-radius:2px;background:currentColor;transition:background .2s}
.burger span::before,.burger span::after{content:"";position:absolute;left:0;width:18px;height:2px;border-radius:2px;background:currentColor;transition:transform .35s var(--ease),top .35s var(--ease)}
.burger span::before{top:-6px}.burger span::after{top:6px}
.hdr.open .burger span{background:transparent}
.hdr.open .burger span::before{top:0;transform:rotate(45deg)}
.hdr.open .burger span::after{top:0;transform:rotate(-45deg)}
.hdr.scrolled,.hdr.open{background:rgba(255,255,255,.82);-webkit-backdrop-filter:saturate(180%) blur(18px);backdrop-filter:saturate(180%) blur(18px);box-shadow:0 1px 0 rgba(11,16,36,.07),0 10px 30px -20px rgba(11,16,36,.35)}
.hdr.open{background:#fff;-webkit-backdrop-filter:none;backdrop-filter:none}
.scrim{position:absolute;left:0;right:0;top:100%;height:100vh;z-index:-1;background:rgba(5,8,24,.5);opacity:0;visibility:hidden;transition:opacity .3s var(--ease),visibility 0s linear .3s}
.hdr.open .scrim{opacity:1;visibility:visible;transition:opacity .3s var(--ease)}
.hdr.scrolled .hdr-bar{height:64px}
.hdr.scrolled .brand img{height:27px}
.hdr.scrolled .brand .on-dark,.hdr.open .brand .on-dark{opacity:0}
.hdr.scrolled .brand .on-light,.hdr.open .brand .on-light{opacity:1}
.hdr.scrolled .nav a{color:var(--muted)}
.hdr.scrolled .nav a:hover{color:var(--ink);background:rgba(11,16,36,.05)}
.hdr.scrolled .login,.hdr.open .login{color:var(--ink);border-color:var(--line2);background:#fff}
.hdr.scrolled .burger,.hdr.open .burger{color:var(--ink);border-color:var(--line2);background:#fff}
.mnav{position:absolute;left:0;right:0;top:100%;background:#fff;border-top:1px solid var(--line);box-shadow:0 30px 50px -30px rgba(11,16,36,.45);padding:12px 22px 22px;opacity:0;visibility:hidden;transform:translateY(-10px);transition:opacity .3s var(--ease),transform .35s var(--ease),visibility 0s linear .35s}
.hdr.open .mnav{opacity:1;visibility:visible;transform:none;transition:opacity .3s var(--ease),transform .35s var(--ease)}
.mnav a.lnk{display:flex;align-items:center;justify-content:space-between;padding:14px 4px;border-bottom:1px solid var(--line);font-weight:600;font-size:16.5px;color:var(--ink)}
.mnav a.lnk .i{width:18px;height:18px;color:var(--subtle)}
.mnav .mnav-cta{display:grid;gap:10px;margin-top:16px}
@media (min-width:520px){.hdr .demo-btn{display:inline-flex}}
@media (min-width:980px){.nav{display:flex;margin-left:auto}.hdr-cta{margin-left:14px}.burger,.mnav{display:none}}
@media (max-width:519px){.hdr .login{display:none}}

/* ---------- reveal ---------- */
.js [data-reveal]{opacity:0;transform:translateY(22px);transition:opacity .9s var(--ease),transform .9s var(--ease);transition-delay:var(--d,0ms)}
.js [data-reveal].in{opacity:1;transform:none}

/* ---------- hero ---------- */
.hero{position:relative;overflow:hidden;color:#fff;background:var(--navy);padding:calc(var(--hh) + 56px) 0 104px;isolation:isolate}
.hero::before{content:"";position:absolute;inset:0;z-index:-1;background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px);background-size:56px 56px;-webkit-mask-image:radial-gradient(ellipse 80% 70% at 40% 25%,#000 20%,transparent 75%);mask-image:radial-gradient(ellipse 80% 70% at 40% 25%,#000 20%,transparent 75%)}
.hero::after{content:"";position:absolute;left:0;right:0;bottom:0;height:120px;z-index:-1;background:linear-gradient(transparent,rgba(9,13,34,.9))}
.orb{position:absolute;z-index:-2;border-radius:50%;pointer-events:none;animation:drift 20s ease-in-out infinite alternate}
.orb-1{width:760px;height:760px;left:-260px;top:-320px;background:radial-gradient(closest-side,rgba(56,45,215,.85),rgba(56,45,215,0))}
.orb-2{width:620px;height:620px;right:-220px;top:10%;background:radial-gradient(closest-side,rgba(31,200,188,.32),rgba(31,200,188,0));animation-duration:24s}
.orb-3{width:520px;height:520px;left:35%;bottom:-300px;background:radial-gradient(closest-side,rgba(108,99,255,.45),rgba(108,99,255,0));animation-duration:28s}
@keyframes drift{to{transform:translate3d(70px,50px,0) scale(1.1)}}
.hero-grid{display:grid;gap:64px;align-items:center}
.eyebrow{display:inline-flex;align-items:center;gap:10px;padding:7px 15px 7px 11px;border-radius:999px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.13);font-size:13.5px;font-weight:600;color:rgba(255,255,255,.88)}
.ping{position:relative;width:8px;height:8px;border-radius:50%;background:var(--teal)}
.ping::after{content:"";position:absolute;inset:0;border-radius:50%;background:var(--teal);animation:ping 2s var(--ease) infinite}
@keyframes ping{0%{transform:scale(1);opacity:.7}100%{transform:scale(3.2);opacity:0}}
.hero h1{font-size:clamp(33px,4.3vw,54px);font-weight:700;letter-spacing:-.032em;margin:24px 0 22px}
.grad{background:linear-gradient(100deg,#a29dff 0%,#7f78ff 35%,#5fe3d8 85%);-webkit-background-clip:text;background-clip:text;color:transparent}
.lead{font-size:clamp(16.5px,1.55vw,19px);line-height:1.65;color:rgba(255,255,255,.74);max-width:580px}
.hero-ctas{display:flex;flex-wrap:wrap;gap:12px;margin:34px 0 20px}
.hero-note{display:flex;gap:10px;align-items:flex-start;max-width:540px;font-size:14px;color:rgba(255,255,255,.62)}
.hero-note .i{width:18px;height:18px;margin-top:2px;color:var(--teal)}
.ticks{display:flex;flex-wrap:wrap;gap:10px 22px;margin-top:30px;font-size:14px;font-weight:500;color:rgba(255,255,255,.82)}
.ticks li{display:flex;align-items:center;gap:8px}
.ticks .i{width:17px;height:17px;color:var(--teal)}

/* dashboard mock */
.mock-stage{position:relative;max-width:620px;margin:0 auto;width:100%}
.mock-tilt{transform:perspective(1800px) rotateY(-9deg) rotateX(5deg);transform-style:preserve-3d}
.mock{position:relative;background:#fff;color:var(--ink);border-radius:18px;overflow:hidden;box-shadow:var(--sh-lg),0 0 0 1px rgba(255,255,255,.08);animation:float 7s ease-in-out infinite}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
.mock-top{display:flex;align-items:center;gap:12px;height:40px;padding:0 14px;background:#f3f4f9;border-bottom:1px solid var(--line)}
.mock-top .dots{display:flex;gap:6px}
.mock-top .dots i{width:10px;height:10px;border-radius:50%;background:#dcdfe9}
.mock-top .dots i:nth-child(1){background:#ff6b6b}.mock-top .dots i:nth-child(2){background:#ffc145}.mock-top .dots i:nth-child(3){background:#2ed47a}
.mock-top .url{flex:1;max-width:280px;margin:0 auto;height:24px;border-radius:8px;background:#fff;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;gap:6px;font-size:11.5px;font-weight:500;color:var(--subtle)}
.mock-top .url .i{width:11px;height:11px;stroke-width:2.5;color:#2ed47a}
.mock-body{display:flex;min-height:340px}
.mock-side{width:58px;flex:none;background:linear-gradient(180deg,var(--navy3),var(--navy));display:flex;flex-direction:column;align-items:center;gap:10px;padding:14px 0}
.mock-side img{width:28px;height:28px;margin-bottom:10px}
.mock-side i{width:30px;height:30px;border-radius:9px;background:rgba(255,255,255,.07)}
.mock-side i.on{background:linear-gradient(135deg,var(--indigo4),var(--indigo));box-shadow:0 6px 14px -6px rgba(108,99,255,.9)}
.mock-main{flex:1;padding:16px 16px 18px;background:var(--bg);min-width:0}
.mock-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px}
.mock-head small{display:block;font-size:11px;color:var(--subtle);font-weight:500}
.mock-head strong{font:600 15px/1.2 Poppins,sans-serif;letter-spacing:-.01em}
.mock-pill{font-size:11px;font-weight:600;color:#fff;background:var(--indigo);padding:7px 11px;border-radius:999px;white-space:nowrap}
.kpis{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
.kpi{background:#fff;border:1px solid var(--line);border-radius:12px;padding:11px 12px;min-width:0}
.kpi span{display:block;font-size:10.5px;font-weight:600;color:var(--subtle);text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.kpi b{display:block;font:700 21px/1.25 Poppins,sans-serif;letter-spacing:-.02em;margin:3px 0 2px;font-variant-numeric:tabular-nums}
.kpi em{font-style:normal;font-size:10.5px;font-weight:600;color:#12935f}
.kpi.warn b{color:var(--red)}
.kpi .flag{display:inline-flex;align-items:center;gap:5px;font-size:10.5px;font-weight:700;color:var(--red);background:var(--red05);padding:2px 7px;border-radius:999px;animation:pulse 2s ease-out infinite}
@keyframes pulse{0%{box-shadow:0 0 0 0 rgba(229,72,77,.45)}70%{box-shadow:0 0 0 7px rgba(229,72,77,0)}100%{box-shadow:0 0 0 0 rgba(229,72,77,0)}}
.mock-row{display:grid;grid-template-columns:1fr;gap:10px;margin-top:10px}
.panel{background:#fff;border:1px solid var(--line);border-radius:12px;padding:11px 12px}
.panel h4{font:600 11.5px/1 Inter,sans-serif;color:var(--ink2);margin-bottom:10px;display:flex;justify-content:space-between}
.panel h4 small{font-weight:500;color:var(--subtle)}
.bars{height:78px;display:flex;align-items:flex-end;gap:7px}
.bars i{flex:1;border-radius:5px 5px 2px 2px;background:linear-gradient(180deg,#7a72ff,var(--indigo));transform-origin:bottom;transform:scaleY(.06);transition:transform 1.1s var(--ease);transition-delay:calc(var(--n)*90ms + 300ms)}
.bars i:last-child{background:linear-gradient(180deg,#5fe3d8,var(--teal))}
.in .bars i,.no-js .bars i{transform:scaleY(1)}
.months{display:flex;gap:7px;margin-top:6px}
.months span{flex:1;text-align:center;font-size:9.5px;color:var(--subtle);font-weight:600}
.attn li{display:flex;align-items:center;gap:9px;padding:6px 0;border-top:1px solid var(--line)}
.attn li:first-child{border-top:0;padding-top:0}
.av{width:24px;height:24px;flex:none;border-radius:50%;display:grid;place-items:center;font-size:9.5px;font-weight:700;color:#fff;background:linear-gradient(135deg,var(--indigo4),var(--indigo))}
.av.t{background:linear-gradient(135deg,#5fe3d8,var(--teal6))}
.av.a{background:linear-gradient(135deg,#ffb35a,#e8770d)}
.attn .nm{flex:1;min-width:0;font-size:11.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tag{font-size:10px;font-weight:700;padding:3px 8px;border-radius:999px;white-space:nowrap}
.tag.red{color:var(--red);background:var(--red05)}
.tag.amber{color:#a5640a;background:var(--amber05)}
.tag.ok{color:#0c7d74;background:var(--teal05)}
.floaty{position:absolute;display:flex;align-items:center;gap:10px;padding:10px 14px 10px 10px;border-radius:14px;background:rgba(255,255,255,.96);color:var(--ink);box-shadow:0 24px 50px -20px rgba(5,8,24,.55),0 0 0 1px rgba(11,16,36,.05);font-size:12.5px;font-weight:600;white-space:nowrap;animation:float 6s ease-in-out infinite}
.floaty small{display:block;font-size:11px;font-weight:500;color:var(--subtle)}
.floaty .ic{width:30px;height:30px;border-radius:9px;display:grid;place-items:center;flex:none}
.floaty .ic .i{width:16px;height:16px}
.f1{left:-34px;bottom:-46px;animation-delay:-2s}
.f1 .ic{background:var(--teal05);color:var(--teal6)}
.f2{right:-22px;top:64px;animation-delay:-4s;animation-duration:7.5s}
.f2 .ic{background:var(--indigo05);color:var(--indigo)}

@media (min-width:560px){.kpis{grid-template-columns:repeat(4,1fr)}.mock-row{grid-template-columns:1.25fr 1fr}}
@media (min-width:1040px){.hero-grid{grid-template-columns:1.18fr 1fr}}
@media (max-width:1039px){.mock-tilt{transform:none}.mock-stage{max-width:640px}}
@media (max-width:639px){.f1,.f2{display:none}.mock-side{width:46px}.mock-side i{width:24px;height:24px}.mock-side img{width:22px;height:22px}.hero{padding-bottom:80px}}
@media (max-width:479px){.eyebrow{font-size:12.5px;padding:6px 13px 6px 10px}.hero-ctas .btn{flex:1 1 100%}}

/* ---------- sections ---------- */
.sec{padding:clamp(76px,9vw,124px) 0;position:relative}
.sec.alt{background:var(--bg)}
.kicker{display:inline-flex;align-items:center;gap:10px;font-size:12.5px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--indigo)}
.kicker::before{content:"";width:22px;height:2px;border-radius:2px;background:linear-gradient(90deg,var(--indigo),var(--teal))}
.kicker.lt{color:#8f89ff}
.sec h2{font-size:clamp(29px,3.7vw,46px);font-weight:700;margin:16px 0 16px}
.sec-head{max-width:740px;margin:0 auto 60px;text-align:center}
.sec-head .kicker{justify-content:center}
.sub{font-size:clamp(16px,1.35vw,18px);line-height:1.7;color:var(--muted)}

/* problem */
.two{display:grid;gap:48px;align-items:center}
@media (min-width:1000px){.two{grid-template-columns:1fr 1.05fr;gap:72px}}
.compare{display:grid;gap:16px}
@media (min-width:600px){.compare{grid-template-columns:1fr 1fr}}
.cmp{border-radius:var(--r-lg);padding:24px;border:1px solid var(--line);background:#fff}
.cmp h3{font-size:15px;font-weight:600;margin-bottom:16px;display:flex;align-items:center;gap:10px}
.cmp h3 .dot{width:10px;height:10px;border-radius:50%}
.cmp li{display:flex;gap:11px;font-size:14.5px;line-height:1.5;color:var(--ink2);padding:9px 0}
.cmp li .i{width:18px;height:18px;margin-top:2px}
.cmp.before{background:#fbfbfd}
.cmp.before .dot{background:var(--red)}
.cmp.before li .i{color:var(--red)}
.cmp.before li{color:var(--muted)}
.cmp.after{background:linear-gradient(160deg,#fff 40%,#f2f1ff);border-color:rgba(56,45,215,.22);box-shadow:var(--sh);position:relative}
.cmp.after .dot{background:var(--teal)}
.cmp.after li .i{color:var(--teal6)}

/* features bento */
.bento{display:grid;gap:18px;grid-auto-flow:dense}
@media (min-width:720px){.bento{grid-template-columns:repeat(2,1fr)}.t2{grid-column:span 2}}
@media (min-width:1040px){.bento{grid-template-columns:repeat(3,1fr)}.t3{grid-column:span 3}}
.tile{position:relative;overflow:hidden;background:#fff;border:1px solid var(--line);border-radius:var(--r-lg);padding:28px;display:flex;flex-direction:column;transition:transform .45s var(--ease),box-shadow .45s var(--ease),border-color .45s}
.tile:hover{transform:translateY(-5px);box-shadow:var(--sh);border-color:rgba(56,45,215,.24)}
.tile::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;background:radial-gradient(600px 200px at 100% 0,rgba(56,45,215,.06),transparent 60%)}
.ico{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;margin-bottom:18px;color:var(--indigo);background:linear-gradient(135deg,var(--indigo05),#e8fbf9);box-shadow:inset 0 0 0 1px rgba(56,45,215,.12)}
.ico .i{width:22px;height:22px}
.tile h3{font-size:19px;font-weight:600;margin-bottom:9px}
.tile p{font-size:15px;line-height:1.65;color:var(--muted)}
.viz{margin-top:auto;padding-top:24px}
.vlist{background:var(--bg);border:1px solid var(--line);border-radius:14px;padding:6px 14px}
.vlist li{display:flex;align-items:center;gap:12px;padding:10px 0;border-top:1px solid var(--line)}
.vlist li:first-child{border-top:0}
.vlist .nm{flex:1;min-width:0;font-size:14px;font-weight:600;line-height:1.3}
.vlist .nm small{display:block;font-size:12px;font-weight:500;color:var(--subtle)}
.vlist .av{width:32px;height:32px;font-size:11.5px}
.sig{background:var(--bg);border:1px dashed var(--line2);border-radius:14px;padding:14px 16px 12px}
.sig svg{width:100%;height:64px}
.sig path{fill:none;stroke:var(--ink);stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:900;stroke-dashoffset:900;transition:stroke-dashoffset 2.4s var(--ease) .4s}
.in .sig path,.no-js .sig path{stroke-dashoffset:0}
.sig-foot{display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--line2);margin-top:6px;padding-top:9px;font-size:12px;color:var(--subtle);font-weight:500}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chip{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:12px;background:var(--bg);border:1px solid var(--line);font-size:13px;font-weight:600}
.chip b{color:var(--indigo);font-weight:700}
.chip.hl{background:var(--indigo05);border-color:rgba(56,45,215,.22)}
.mini-card{position:relative;aspect-ratio:85.6/54;max-width:250px;border-radius:12px;overflow:hidden;background:linear-gradient(120deg,#121845,#090d22 60%,#1d1770);box-shadow:0 18px 30px -16px rgba(9,13,34,.6)}
.mini-card::before{content:"";position:absolute;inset:0;background:linear-gradient(135deg,rgba(56,45,215,.85),rgba(56,45,215,.15));clip-path:polygon(58% 0,100% 0,100% 100%,38% 100%)}
.mini-card::after{content:"";position:absolute;inset:0;background:var(--teal);clip-path:polygon(64% 0,68.5% 0,48.5% 100%,44% 100%)}
.mini-card .pl{position:absolute;left:8%;top:12%;width:30%;height:16%;border-radius:6px;background:#fff;z-index:1}
.mini-card .ln{position:absolute;left:8%;height:7%;border-radius:4px;background:rgba(255,255,255,.85);z-index:1}
.mini-card .qq{position:absolute;right:8%;bottom:12%;width:24%;aspect-ratio:1;border-radius:6px;background:#fff;z-index:1;padding:5%}
.mini-card .qq svg{width:100%;height:100%}
.doc{background:var(--bg);border:1px solid var(--line);border-radius:14px;padding:16px;position:relative}
.doc .row{display:flex;justify-content:space-between;font-size:12.5px;padding:6px 0;color:var(--muted);border-bottom:1px solid var(--line)}
.doc .row b{color:var(--ink);font-weight:600}
.doc .tot{display:flex;justify-content:space-between;font-weight:700;font-size:14px;padding-top:10px}
.doc .h{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;font:600 13px Poppins,sans-serif}
.paid{position:absolute;right:14px;bottom:44px;transform:rotate(-10deg);border:2px solid var(--teal6);color:var(--teal6);font:800 12px/1 Inter,sans-serif;letter-spacing:.18em;padding:6px 9px;border-radius:8px;opacity:.85}
.fin{display:grid;gap:18px;align-items:end}
@media (min-width:560px){.fin{grid-template-columns:1fr auto}}
.fbars{display:flex;align-items:flex-end;gap:14px;height:120px;padding:0 4px}
.fbars .g{flex:1;display:flex;align-items:flex-end;gap:4px;height:100%}
.fbars i{flex:1;border-radius:6px 6px 2px 2px;transform-origin:bottom;transform:scaleY(.05);transition:transform 1.1s var(--ease);transition-delay:calc(var(--n)*80ms + 200ms)}
.fbars i.inc{background:linear-gradient(180deg,#7a72ff,var(--indigo))}
.fbars i.exp{background:linear-gradient(180deg,#bfc3d6,#9aa0b8)}
.in .fbars i,.no-js .fbars i{transform:scaleY(1)}
.flegend{display:flex;gap:16px;margin-top:12px;font-size:12.5px;color:var(--muted);font-weight:500}
.flegend span{display:inline-flex;align-items:center;gap:7px}
.flegend span::before{content:"";width:10px;height:10px;border-radius:3px;background:var(--indigo)}
.flegend span.e::before{background:#9aa0b8}
.net{background:linear-gradient(135deg,var(--navy3),var(--navy));color:#fff;border-radius:16px;padding:18px 20px;min-width:180px}
.net small{display:block;font-size:12px;color:rgba(255,255,255,.6);font-weight:600;text-transform:uppercase;letter-spacing:.08em}
.net b{display:block;font:700 28px/1.2 Poppins,sans-serif;margin:6px 0 2px;font-variant-numeric:tabular-nums}
.net em{font-style:normal;font-size:12.5px;color:#5fe3d8;font-weight:600}
.stack{display:flex;align-items:center}
.stack .av{width:46px;height:46px;font-size:13px;border:3px solid #fff;margin-left:-7px}
.stack .av:first-child{margin-left:0}
.paynote{margin-top:14px;display:flex;align-items:center;gap:10px;font-size:13px;font-weight:600;color:var(--ink2);background:var(--bg);border:1px solid var(--line);border-radius:12px;padding:10px 12px}
.paynote .i{width:16px;height:16px;color:var(--teal6)}
.wide{display:grid;gap:26px;align-items:center}
@media (min-width:1040px){.wide{grid-template-columns:1fr 1.5fr}}
.kgrid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
@media (min-width:560px){.kgrid{grid-template-columns:repeat(4,1fr)}}
.kg{background:var(--bg);border:1px solid var(--line);border-radius:14px;padding:14px}
.kg span{display:block;font-size:11.5px;font-weight:600;color:var(--subtle);text-transform:uppercase;letter-spacing:.05em}
.kg b{display:block;font:700 24px/1.3 Poppins,sans-serif;margin-top:4px;font-variant-numeric:tabular-nums}
.kg.r b{color:var(--red)}.kg.a b{color:var(--amber)}

/* card showcase */
.showcase{background:var(--navy);color:#fff;overflow:hidden;isolation:isolate}
.showcase .orb-1{left:auto;right:-300px;top:-260px}
.showcase .orb-2{left:-240px;right:auto;top:auto;bottom:-260px}
.showcase .sub{color:rgba(255,255,255,.7)}
.points{display:grid;gap:14px;margin-top:30px}
.points li{display:flex;gap:14px;align-items:flex-start;font-size:15.5px;color:rgba(255,255,255,.86)}
.points .pi{width:38px;height:38px;flex:none;border-radius:12px;display:grid;place-items:center;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:#5fe3d8}
.points .pi .i{width:18px;height:18px}
.points b{display:block;color:#fff;font-weight:600;margin-bottom:2px}
.card-stage{position:relative;perspective:1400px;display:flex;flex-direction:column;align-items:center;gap:22px;padding:10px 0}
.card-glow{position:absolute;width:80%;height:60%;top:12%;left:10%;background:radial-gradient(closest-side,rgba(108,99,255,.55),transparent);filter:blur(10px);z-index:-1}
.idc{position:relative;width:100%;max-width:470px;aspect-ratio:85.6/53.98;transform-style:preserve-3d;transition:transform .5s var(--ease);container-type:inline-size;animation:cardIdle 9s ease-in-out infinite;cursor:pointer}
.idc.tilting{animation:none;transition:transform .12s linear}
@keyframes cardIdle{0%,100%{transform:rotateX(8deg) rotateY(-14deg) translateY(0)}50%{transform:rotateX(4deg) rotateY(-4deg) translateY(-10px)}}
.idc-in{position:absolute;inset:0;transform-style:preserve-3d;transition:transform .9s var(--ease)}
.idc.flip .idc-in{transform:rotateY(180deg)}
.face{position:absolute;inset:0;border-radius:4.2cqw;overflow:hidden;-webkit-backface-visibility:hidden;backface-visibility:hidden;box-shadow:0 40px 70px -28px rgba(0,0,0,.75),inset 0 0 0 1px rgba(255,255,255,.08)}
.face.front{background:linear-gradient(118deg,#141a4a 0%,#0a0e26 52%,#1c1672 100%)}
.face .s1,.face .s2,.face .s3{position:absolute;inset:0}
.face .s1{background:linear-gradient(140deg,rgba(84,73,255,.9),rgba(56,45,215,.25));clip-path:polygon(57% 0,100% 0,100% 100%,37% 100%)}
.face .s2{background:linear-gradient(180deg,#5fe3d8,var(--teal));clip-path:polygon(63.5% 0,68.5% 0,48.5% 100%,43.5% 100%)}
.face .s3{background-image:radial-gradient(rgba(255,255,255,.16) 1px,transparent 1.5px);background-size:3.4cqw 3.4cqw;-webkit-mask-image:linear-gradient(90deg,#000 10%,transparent 48%);mask-image:linear-gradient(90deg,#000 10%,transparent 48%)}
.glare{position:absolute;inset:0;pointer-events:none;background:radial-gradient(circle at var(--gx,25%) var(--gy,15%),rgba(255,255,255,.32),transparent 42%);mix-blend-mode:soft-light}
.plate{position:absolute;left:5.6%;top:8.5%;display:flex;align-items:center;gap:1.8cqw;background:#fff;border-radius:2.6cqw;padding:1.7cqw 2.8cqw 1.7cqw 2cqw;box-shadow:0 1.5cqw 4cqw rgba(0,0,0,.28)}
.plate svg{width:7cqw;height:7cqw}
.plate b{display:block;font:700 3.25cqw/1 Poppins,sans-serif;color:var(--ink);letter-spacing:.02em}
.plate small{display:block;font:600 1.75cqw/1 Inter,sans-serif;color:var(--subtle);letter-spacing:.2em;margin-top:.8cqw}
.ctitle{position:absolute;right:5.6%;top:10.5%;font:700 1.8cqw/1 Inter,sans-serif;letter-spacing:.2em;color:rgba(255,255,255,.8);text-transform:uppercase}
.mname{position:absolute;left:5.6%;top:42%;font:700 6cqw/1.05 Poppins,sans-serif;letter-spacing:-.01em;color:#fff}
.mpkg{position:absolute;left:5.6%;top:56.5%;font:600 2.8cqw/1 Inter,sans-serif;color:#7ff0e6}
.mfld{position:absolute;left:5.6%;bottom:14%;display:flex;gap:7cqw}
.mfld span{display:block;font:700 1.75cqw/1 Inter,sans-serif;letter-spacing:.2em;color:rgba(255,255,255,.55);text-transform:uppercase;margin-bottom:1.3cqw}
.mfld b{font:600 3.1cqw/1 ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;letter-spacing:.08em;color:#fff}
.cqr{position:absolute;right:5.6%;bottom:15%;width:21.5%;aspect-ratio:1;background:#fff;border-radius:2.2cqw;padding:1.7cqw}
.cqr svg{width:100%;height:100%}
.cqr-cap{position:absolute;right:5.6%;width:21.5%;bottom:8.6%;text-align:center;font:600 1.6cqw/1 Inter,sans-serif;letter-spacing:.14em;color:rgba(255,255,255,.62);text-transform:uppercase}
.cpow{position:absolute;left:5.6%;bottom:5.2%;font:500 1.55cqw/1 Inter,sans-serif;color:rgba(255,255,255,.42);letter-spacing:.04em}
.face.back{transform:rotateY(180deg);background:#f5f6fb;color:var(--ink2)}
.face.back .band{position:absolute;left:0;right:0;top:0;height:21%;display:flex;align-items:center;justify-content:space-between;padding:0 5.6%;background:linear-gradient(95deg,#1c1672,var(--indigo));color:#fff}
.face.back .band b{font:700 3.3cqw/1 Poppins,sans-serif}
.face.back .band span{font:600 1.8cqw/1 Inter,sans-serif;letter-spacing:.22em;opacity:.8}
.face.back .stripe{position:absolute;left:0;right:0;top:21%;height:1.3%;background:var(--teal)}
.face.back .copy{position:absolute;left:5.6%;right:5.6%;top:29%;font:500 2.35cqw/1.55 Inter,sans-serif}
.face.back .copy strong{display:block;font:700 2.6cqw/1.3 Poppins,sans-serif;color:var(--ink);margin-bottom:1cqw}
.face.back .sigbox{position:absolute;left:5.6%;right:36%;bottom:17%;height:13%;border-radius:1.6cqw;border:1px solid #dfe2ee;background:repeating-linear-gradient(135deg,#fff 0 1.2cqw,#eef0f7 1.2cqw 2.4cqw)}
.face.back .siglab{position:absolute;left:5.6%;bottom:10.5%;font:600 1.6cqw/1 Inter,sans-serif;letter-spacing:.16em;text-transform:uppercase;color:var(--subtle)}
.face.back .cpow{color:#9aa0b8}
.flipbtn{display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 16px;border-radius:999px;border:1px solid rgba(255,255,255,.2);background:rgba(255,255,255,.06);color:#fff;font-size:14px;font-weight:600;cursor:pointer;transition:background .2s,border-color .2s}
.flipbtn:hover{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.34)}
.flipbtn .i{width:16px;height:16px;transition:transform .6s var(--ease)}
.flipbtn[aria-pressed=true] .i{transform:rotate(180deg)}

/* steps */
.steps{display:grid;gap:18px;counter-reset:s;position:relative}
@media (min-width:720px){.steps{grid-template-columns:repeat(2,1fr)}}
@media (min-width:1040px){.steps{grid-template-columns:repeat(4,1fr);gap:22px}.steps::before{content:"";position:absolute;left:12%;right:12%;top:51px;height:2px;background:linear-gradient(90deg,var(--indigo),var(--teal));transform-origin:left;transform:scaleX(0);transition:transform 1.6s var(--ease) .3s;opacity:.35}.steps.in::before,.no-js .steps::before{transform:scaleX(1)}}
.step{position:relative;background:#fff;border:1px solid var(--line);border-radius:var(--r-lg);padding:26px;transition:transform .45s var(--ease),box-shadow .45s var(--ease)}
.step:hover{transform:translateY(-4px);box-shadow:var(--sh)}
.step .num{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;margin-bottom:18px;font:700 20px/1 Poppins,sans-serif;color:#fff;background:linear-gradient(135deg,#7069ff,var(--indigo));box-shadow:0 12px 24px -12px rgba(56,45,215,.9);position:relative;z-index:1}
.step:nth-child(4) .num{background:linear-gradient(135deg,#5fe3d8,var(--teal6));box-shadow:0 12px 24px -12px rgba(18,160,151,.9)}
.step h3{font-size:18px;font-weight:600;margin-bottom:8px}
.step p{font-size:15px;color:var(--muted);line-height:1.65}

/* pricing */
.plans{display:grid;gap:22px;max-width:920px;margin:0 auto}
@media (min-width:820px){.plans{grid-template-columns:1fr 1fr}}
.plan{position:relative;border-radius:26px;padding:34px;background:#fff;border:1px solid var(--line);display:flex;flex-direction:column;transition:transform .45s var(--ease),box-shadow .45s var(--ease)}
.plan:hover{transform:translateY(-4px);box-shadow:var(--sh)}
.plan h3{font-size:20px;font-weight:600}
.plan .for{font-size:14.5px;color:var(--muted);margin-top:4px}
.price{display:flex;align-items:flex-end;gap:4px;margin:24px 0 4px}
.price .cur{font:600 26px/1.4 Poppins,sans-serif}
.price .amt{font:700 60px/1 Poppins,sans-serif;letter-spacing:-.04em}
.price .per{font-size:16px;font-weight:500;color:var(--muted);margin-bottom:8px}
.plan .bill{font-size:13.5px;color:var(--subtle);margin-bottom:24px}
.incl{display:grid;gap:11px;margin:26px 0 4px}
.incl li{display:flex;gap:11px;font-size:15px;line-height:1.45;color:var(--ink2)}
.incl .ck{width:22px;height:22px;flex:none;border-radius:50%;display:grid;place-items:center;background:var(--teal05);color:var(--teal6)}
.incl .ck .i{width:13px;height:13px;stroke-width:3}
.plan.best{background:linear-gradient(170deg,var(--navy3),var(--navy) 60%);color:#fff;border-color:transparent;box-shadow:var(--sh-lg)}
.plan.best::before{content:"";position:absolute;inset:-1px;border-radius:inherit;padding:1px;background:linear-gradient(140deg,#8f89ff,rgba(255,255,255,.08) 40%,#5fe3d8);-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude;pointer-events:none}
.plan.best .for,.plan.best .price .per,.plan.best .bill{color:rgba(255,255,255,.66)}
.plan.best .incl li{color:rgba(255,255,255,.88)}
.plan.best .incl .ck{background:rgba(31,200,188,.16);color:#5fe3d8}
.ribbon{position:absolute;top:22px;right:22px;font-size:12.5px;font-weight:700;color:#0b1024;background:linear-gradient(135deg,#7ff0e6,var(--teal));padding:6px 12px;border-radius:999px;box-shadow:0 10px 20px -10px rgba(31,200,188,.9)}
.plan-note{max-width:760px;margin:30px auto 0;text-align:center;font-size:15px;color:var(--muted)}
.plan-note b{color:var(--ink)}
.plan-note .plan-link{font-weight:600;color:var(--indigo);text-decoration:underline;text-underline-offset:3px}
.trial-note{margin:-6px 0 18px;text-align:center;font-size:13px;color:var(--muted)}

/* faq */
.faq{max-width:840px;margin:0 auto;display:grid;gap:12px}
.faq details{border:1px solid var(--line);border-radius:18px;background:#fff;transition:border-color .3s,box-shadow .3s}
.faq details:hover{border-color:var(--line2)}
.faq details[open]{border-color:rgba(56,45,215,.28);box-shadow:var(--sh)}
.faq summary{list-style:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:18px;padding:20px 22px;font:600 16.5px/1.4 Poppins,sans-serif;letter-spacing:-.01em;border-radius:18px}
.faq summary::-webkit-details-marker{display:none}
.pm{position:relative;width:30px;height:30px;flex:none;border-radius:50%;background:var(--indigo05);transition:background .3s,transform .4s var(--ease)}
.pm::before,.pm::after{content:"";position:absolute;left:50%;top:50%;width:12px;height:2px;border-radius:2px;background:var(--indigo);transform:translate(-50%,-50%);transition:transform .4s var(--ease),background .3s}
.pm::after{transform:translate(-50%,-50%) rotate(90deg)}
.faq details[open] .pm{background:var(--indigo);transform:rotate(180deg)}
.faq details[open] .pm::before,.faq details[open] .pm::after{background:#fff}
.faq details[open] .pm::after{transform:translate(-50%,-50%) rotate(0)}
.faq .ans{padding:0 22px 22px;font-size:15.5px;line-height:1.7;color:var(--muted)}
.faq details[open] .ans{animation:fd .45s var(--ease)}
@keyframes fd{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}

/* demo */
.demo{background:radial-gradient(900px 500px at 0% 0%,rgba(56,45,215,.55),transparent 60%),radial-gradient(700px 500px at 100% 100%,rgba(31,200,188,.22),transparent 60%),var(--navy);color:#fff;overflow:hidden}
.demo-grid{display:grid;gap:48px;align-items:start}
@media (min-width:1000px){.demo-grid{grid-template-columns:1fr 1fr;gap:72px;align-items:center}}
.demo h2{color:#fff}
.demo .sub{color:rgba(255,255,255,.72)}
.next{display:grid;gap:14px;margin:30px 0}
.next li{display:flex;align-items:center;gap:14px;font-size:15.5px;color:rgba(255,255,255,.88)}
.next b{width:32px;height:32px;flex:none;border-radius:10px;display:grid;place-items:center;font:700 14px/1 Poppins,sans-serif;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);color:#9a95ff}
.alt-contact{display:flex;flex-wrap:wrap;gap:10px}
.alt-contact a{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:12px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);font-size:14px;font-weight:600;color:#fff;transition:background .2s,border-color .2s}
.alt-contact a:hover{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.26)}
.alt-contact .i{width:17px;height:17px;color:#5fe3d8}
.formcard{background:#fff;color:var(--ink);border-radius:26px;padding:clamp(24px,3.2vw,36px);box-shadow:0 60px 120px -50px rgba(0,0,0,.7),0 0 0 1px rgba(255,255,255,.08)}
.formcard h3{font-size:22px;font-weight:700}
.formcard .fsub{font-size:14.5px;color:var(--muted);margin:6px 0 4px}
.frow{display:grid;gap:0 14px}
@media (min-width:560px){.frow{grid-template-columns:1fr 1fr}}
.field{margin-top:16px}
.field label{display:block;font-size:13.5px;font-weight:600;color:var(--ink2);margin-bottom:7px}
.field label i{font-style:normal;font-weight:500;color:var(--subtle)}
.field input,.field textarea{width:100%;height:50px;padding:0 15px;border-radius:13px;border:1px solid var(--line2);background:var(--bg);font:500 16px/1.3 Inter,sans-serif;color:var(--ink);transition:border-color .2s,box-shadow .25s,background .2s;-webkit-appearance:none;appearance:none}
.field textarea{height:auto;min-height:104px;padding:13px 15px;resize:vertical;line-height:1.5}
.field input::placeholder,.field textarea::placeholder{color:var(--subtle);opacity:1}
.field input:hover,.field textarea:hover{border-color:#c5c9d8}
.field input:focus,.field textarea:focus{outline:none;border-color:var(--indigo);background:#fff;box-shadow:0 0 0 4px rgba(56,45,215,.14)}
.field.bad input,.field.bad textarea{border-color:var(--red);background:#fff;box-shadow:0 0 0 4px rgba(229,72,77,.1)}
.err{display:flex;align-items:center;gap:7px;margin-top:7px;font-size:13px;font-weight:500;color:#c8333a}
.err .i{width:15px;height:15px}
.ok-box{display:flex;gap:12px;align-items:flex-start;margin-top:18px;padding:15px 16px;border-radius:16px;background:var(--teal05);border:1px solid rgba(31,200,188,.38);color:#0a6d65;animation:pop .6s var(--ease)}
.ok-box .okc{width:30px;height:30px;flex:none;border-radius:50%;display:grid;place-items:center;background:var(--teal);color:#fff}
.ok-box .okc .i{width:17px;height:17px;stroke-width:3}
.ok-box b{display:block;font-size:15px;color:#07564f}
.ok-box span{font-size:14px}
@keyframes pop{0%{opacity:0;transform:scale(.96) translateY(6px)}100%{opacity:1;transform:none}}
.submit{margin-top:22px;position:relative}
.submit .spin{display:none;width:18px;height:18px;border-radius:50%;border:2.5px solid rgba(255,255,255,.35);border-top-color:#fff;animation:spin .7s linear infinite}
.submit.busy .spin{display:block}
.submit.busy .i-go{display:none}
.submit.busy{pointer-events:none;opacity:.9}
@keyframes spin{to{transform:rotate(360deg)}}
.fine{margin-top:14px;font-size:13px;color:var(--subtle);text-align:center}

/* footer */
.ftr{background:#05081a;color:rgba(255,255,255,.66);padding:72px 0 30px;font-size:14.5px}
.ftr-top{display:grid;gap:40px}
@media (min-width:760px){.ftr-top{grid-template-columns:1.3fr .8fr .9fr}}
@media (min-width:1100px){.ftr-top{grid-template-columns:1.25fr .7fr .9fr 1.25fr}}
.ftr-brand img{height:34px;width:auto}
.ftr-top>*{min-width:0}
.ftr-brand,.ftr-col,.built{align-self:start}
.ftr-brand p{margin-top:18px;max-width:320px;line-height:1.7}
.ftr h4{font:600 13px/1 Inter,sans-serif;letter-spacing:.12em;text-transform:uppercase;color:#fff;margin-bottom:16px}
.ftr-col a{display:flex;align-items:center;gap:9px;padding:11px 0;min-height:44px;transition:color .2s}
.ftr-col a:hover{color:#fff}
.ftr-col .i{width:16px;height:16px;color:#5fe3d8}
.built{border-radius:20px;padding:22px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08)}
.built small{display:block;font-size:12.5px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:12px}
.built img{height:34px;width:auto;transition:opacity .2s}
.built a:hover img{opacity:.85}
.built p{margin-top:14px;font-size:13.5px;line-height:1.65}
.built .site{display:inline-flex;align-items:center;gap:7px;margin-top:12px;font-weight:600;color:#fff}
.built .site .i{width:15px;height:15px;transition:transform .25s var(--ease)}
.built .site:hover .i{transform:translate(2px,-2px)}
.ftr-bot{align-items:center;display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;margin-top:56px;padding-top:24px;border-top:1px solid rgba(255,255,255,.08);font-size:13.5px}
.ftr-bot nav{display:flex;gap:20px}
.ftr-bot a:hover{color:#fff}
.ftr-bot a{display:inline-block;padding:10px 0}

/* mobile sticky cta */
.mcta{position:fixed;left:12px;right:12px;bottom:calc(12px + env(safe-area-inset-bottom));z-index:55;display:flex;gap:10px;padding:8px;border-radius:999px;background:rgba(255,255,255,.9);-webkit-backdrop-filter:blur(16px) saturate(180%);backdrop-filter:blur(16px) saturate(180%);box-shadow:0 20px 40px -16px rgba(11,16,36,.45),0 0 0 1px rgba(11,16,36,.06);transform:translateY(140%);transition:transform .45s var(--ease)}
.mcta.show{transform:none}
.mcta .btn{--h:46px;flex:1}
.mcta .btn-line{flex:none;padding:0 16px}
@media (min-width:720px){.mcta{display:none}}

@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;transition-delay:0s!important}
  .js [data-reveal]{opacity:1;transform:none}
  .idc{transform:rotateX(6deg) rotateY(-10deg)}
}
.sw-group{display:none;align-items:center;gap:8px}
.sw{position:relative}
.sw summary{list-style:none;display:inline-flex;align-items:center;gap:6px;height:44px;padding:0 12px;border-radius:999px;border:1px solid rgba(255,255,255,.22);color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;white-space:nowrap;user-select:none}
.sw summary::-webkit-details-marker{display:none}
.sw summary .i{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.sw summary .car{width:13px;height:13px;opacity:.7}
.sw summary .sym{font-weight:700}
.sw[open] summary,.sw summary:hover{background:rgba(255,255,255,.1)}
.hdr.scrolled .sw summary,.hdr.open .sw summary{color:var(--ink);border-color:var(--line2);background:#fff}
.sw-menu{position:absolute;right:0;top:calc(100% + 8px);min-width:190px;padding:6px;border-radius:14px;background:#fff;border:1px solid var(--line);box-shadow:0 24px 50px -20px rgba(11,16,36,.45);z-index:80}
.sw-menu a{display:flex;align-items:center;gap:8px;min-height:44px;padding:9px 11px;border-radius:9px;font-size:14px;font-weight:550;color:var(--ink)}
.sw-menu a:hover{background:rgba(11,16,36,.05)}
.sw-menu a.on{color:var(--indigo);font-weight:700}
.sw-menu a small{margin-left:auto;font-size:11px;color:var(--subtle)}
.sw-menu .cn{font-weight:500;color:var(--muted);font-size:12.5px}
.mpick{padding:14px 0 2px}
.mpick .mlab{display:block;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--subtle);margin:6px 0}
.mpick .pills{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px}
.mpick .pills a{display:inline-flex;align-items:center;min-height:44px;padding:0 14px;border-radius:999px;border:1px solid var(--line2);font-size:13px;font-weight:600;color:var(--ink);background:#fff}
.mpick .pills a.on{background:var(--indigo);border-color:var(--indigo);color:#fff}
.cur-note{margin:20px auto 0;max-width:62ch;text-align:center;font-size:13px;color:var(--muted)}
.price .amt{font-size:clamp(34px,8vw,48px)}
.ftr-bot{flex-wrap:wrap;gap:10px 18px}
.ftr-bot nav{display:flex;flex-wrap:wrap;gap:6px 16px}
@media (min-width:980px){.sw-group{display:flex}}
@media (min-width:980px) and (max-width:1199px){.nav a{padding:9px 9px;font-size:14px}.hdr .login{display:none}.hdr .btn{padding:0 14px}.sw summary{padding:0 9px}}
body{overflow-wrap:anywhere}
h1,h2,h3{hyphens:auto;-webkit-hyphens:auto}

/* ---------- theme toggle + dark mode ---------- */
.tgl{width:44px;height:44px;flex:none;display:inline-grid;place-items:center;border-radius:50%;border:1px solid rgba(255,255,255,.22);background:transparent;color:#fff;cursor:pointer;-webkit-tap-highlight-color:transparent;transition:background .2s,border-color .2s,color .2s}
.tgl:hover{background:rgba(255,255,255,.1)}
.tgl .ic-sun{display:none}
.hdr.scrolled .tgl,.hdr.open .tgl{color:var(--ink);border-color:var(--line2);background:var(--surf)}
:root[data-theme="dark"] .tgl .ic-moon{display:none}
:root[data-theme="dark"] .tgl .ic-sun{display:block}
html.theme-anim body,html.theme-anim .sec,html.theme-anim .tile,html.theme-anim .step,html.theme-anim .plan,html.theme-anim .cmp,html.theme-anim .faq details,html.theme-anim .hdr,html.theme-anim .formcard,html.theme-anim .mnav{transition:background-color .25s ease,color .25s ease,border-color .25s ease}
:root{--surf:#fff;--page:#fff;color-scheme:light}
body{background:var(--page)}
:root[data-theme="dark"]{color-scheme:dark;--ink:#eef0fa;--ink2:#d0d4ea;--muted:#a9b0cc;--subtle:#8f96b8;--bg:#0e1230;--surf:#141a3a;--page:#0a0d20;--line:#262d52;--line2:#39416e;--indigo05:#1e2152;--teal05:#0e2b2b;--red05:#331619;--amber05:#2e2410;--sh:0 18px 40px -18px rgba(0,0,0,.7),0 2px 6px rgba(0,0,0,.4)}
:root[data-theme="dark"] .face,:root[data-theme="dark"] .mini-card,:root[data-theme="dark"] .plate,:root[data-theme="dark"] .cqr{--ink:#0b1024;--ink2:#2a3047;--muted:#5a6178;--subtle:#8a90a6}
:root[data-theme="dark"] ::selection{background:#3f43a0;color:#fff}
:root[data-theme="dark"] :focus-visible{outline-color:#a8a2ff}
:root[data-theme="dark"] .skip,:root[data-theme="dark"] .btn-line{background:var(--surf);color:var(--ink)}
:root[data-theme="dark"] .btn-line:hover{border-color:var(--subtle)}
:root[data-theme="dark"] .hdr.scrolled,:root[data-theme="dark"] .hdr.open{background:rgba(10,13,32,.88);box-shadow:0 1px 0 rgba(255,255,255,.08),0 10px 30px -20px rgba(0,0,0,.8)}
:root[data-theme="dark"] .hdr.open{background:#0a0d20}
:root[data-theme="dark"] .hdr.scrolled .brand .on-dark,:root[data-theme="dark"] .hdr.open .brand .on-dark{opacity:1}
:root[data-theme="dark"] .hdr.scrolled .brand .on-light,:root[data-theme="dark"] .hdr.open .brand .on-light{opacity:0}
:root[data-theme="dark"] .hdr.scrolled .nav a{color:var(--muted)}
:root[data-theme="dark"] .hdr.scrolled .nav a:hover{color:var(--ink);background:rgba(255,255,255,.07)}
:root[data-theme="dark"] .hdr.scrolled .login,:root[data-theme="dark"] .hdr.open .login,:root[data-theme="dark"] .hdr.scrolled .burger,:root[data-theme="dark"] .hdr.open .burger,:root[data-theme="dark"] .hdr.scrolled .sw summary,:root[data-theme="dark"] .hdr.open .sw summary{background:var(--surf);color:var(--ink)}
:root[data-theme="dark"] .mnav,:root[data-theme="dark"] .sw-menu{background:var(--surf);border-color:var(--line2)}
:root[data-theme="dark"] .sw-menu a:hover{background:rgba(255,255,255,.07)}
:root[data-theme="dark"] .sw-menu a.on,:root[data-theme="dark"] .mpick .pills a.on{color:#c4c0ff}
:root[data-theme="dark"] .mpick .pills a{background:var(--surf);color:var(--ink)}
:root[data-theme="dark"] .mpick .pills a.on{background:var(--indigo);color:#fff}
:root[data-theme="dark"] .mcta{background:rgba(20,26,58,.92);box-shadow:0 20px 40px -16px rgba(0,0,0,.8),0 0 0 1px rgba(255,255,255,.1)}
:root[data-theme="dark"] .mock,:root[data-theme="dark"] .kpi,:root[data-theme="dark"] .panel,:root[data-theme="dark"] .mock-top .url{background:var(--surf)}
:root[data-theme="dark"] .mock-top{background:#0e1230}
:root[data-theme="dark"] .mock-main{background:#0e1230}
:root[data-theme="dark"] .mock-top .dots i{background:#39416e}
:root[data-theme="dark"] .mock-top .dots i:nth-child(1){background:#ff6b6b}:root[data-theme="dark"] .mock-top .dots i:nth-child(2){background:#ffc145}:root[data-theme="dark"] .mock-top .dots i:nth-child(3){background:#2ed47a}
:root[data-theme="dark"] .kpi em{color:#4fd896}
:root[data-theme="dark"] .tag.amber{color:#f6bd54}
:root[data-theme="dark"] .tag.ok{color:#45d9cd}
:root[data-theme="dark"] .floaty{background:rgba(20,26,58,.96);color:var(--ink);box-shadow:0 24px 50px -20px rgba(0,0,0,.8),0 0 0 1px rgba(255,255,255,.08)}
:root[data-theme="dark"] .cmp,:root[data-theme="dark"] .tile,:root[data-theme="dark"] .step,:root[data-theme="dark"] .plan,:root[data-theme="dark"] .faq details{background:var(--surf)}
:root[data-theme="dark"] .cmp.before{background:#10152f}
:root[data-theme="dark"] .cmp.after{background:linear-gradient(160deg,#141a3a 40%,#1b1f52);border-color:rgba(138,131,255,.4)}
:root[data-theme="dark"] .plan.best{background:linear-gradient(170deg,var(--navy3),var(--navy) 60%)}
:root[data-theme="dark"] .ico{background:linear-gradient(135deg,#1e2152,#0e2b2b);color:#a8a2ff;box-shadow:inset 0 0 0 1px rgba(138,131,255,.25)}
:root[data-theme="dark"] .kicker{color:#a8a2ff}
:root[data-theme="dark"] .stack .av{border-color:var(--surf)}
:root[data-theme="dark"] .fbars i.exp{background:linear-gradient(180deg,#59608a,#39416e)}
:root[data-theme="dark"] .flegend span.e::before{background:#59608a}
:root[data-theme="dark"] .formcard{background:var(--surf)}
:root[data-theme="dark"] .field input,:root[data-theme="dark"] .field textarea{background:#0f1430}
:root[data-theme="dark"] .field input:hover,:root[data-theme="dark"] .field textarea:hover{border-color:#59608a}
:root[data-theme="dark"] .field input:focus,:root[data-theme="dark"] .field textarea:focus,:root[data-theme="dark"] .field.bad input,:root[data-theme="dark"] .field.bad textarea{background:#0f1430}
:root[data-theme="dark"] .field input:-webkit-autofill,:root[data-theme="dark"] .field textarea:-webkit-autofill{-webkit-text-fill-color:var(--ink);box-shadow:0 0 0 1000px #0f1430 inset}
:root[data-theme="dark"] .err{color:#ff8085}
:root[data-theme="dark"] .ok-box{color:#7ff0e6}
:root[data-theme="dark"] .ok-box b{color:#b8fbf5}
:root[data-theme="dark"] .fine{color:var(--subtle)}
:root[data-theme="dark"] .sec.alt{background:var(--bg)}
:root[data-theme="dark"] .ftr{background:#060818;border-top:1px solid rgba(255,255,255,.06)}
.field input:-webkit-autofill,.field textarea:-webkit-autofill{-webkit-text-fill-color:var(--ink);box-shadow:0 0 0 1000px var(--bg) inset}
@media (pointer:coarse){.faq summary{min-height:56px}}
</style>
<script type="application/ld+json">{!! json_encode($ld, $jf) !!}</script>
<script type="application/ld+json">{!! json_encode($ldFaq, $jf) !!}</script>
</head>
<body @if (session('status') || $errors->any()) data-goto="demo" @endif>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-moon" viewBox="0 0 24 24"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></symbol>
  <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></symbol>
  <symbol id="i-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
  <symbol id="i-go" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
  <symbol id="i-alert" viewBox="0 0 24 24"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4M12 17h.01"/></symbol>
  <symbol id="i-pen" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.38 3.62a1 1 0 0 1 3 3L7.37 18.64a2 2 0 0 1-.86.51l-2.87.84a.5.5 0 0 1-.62-.62l.84-2.87a2 2 0 0 1 .51-.86z"/></symbol>
  <symbol id="i-id" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6.17 15a3 3 0 0 1 5.66 0M16 10h2M16 14h2"/></symbol>
  <symbol id="i-receipt" viewBox="0 0 24 24"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8M12 17.5v-11"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
  <symbol id="i-wallet" viewBox="0 0 24 24"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></symbol>
  <symbol id="i-dash" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></symbol>
  <symbol id="i-clip" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></symbol>
  <symbol id="i-qr" viewBox="0 0 24 24"><rect x="3" y="3" width="5" height="5" rx="1"/><rect x="16" y="3" width="5" height="5" rx="1"/><rect x="3" y="16" width="5" height="5" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3M21 21v.01M12 7v3a2 2 0 0 1-2 2H7M3 12h.01M12 3h.01M12 16v.01M16 12h1M21 12v.01M12 21v-1"/></symbol>
  <symbol id="i-print" viewBox="0 0 24 24"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></symbol>
  <symbol id="i-lock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></symbol>
  <symbol id="i-chat" viewBox="0 0 24 24"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></symbol>
  <symbol id="i-flip" viewBox="0 0 24 24"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></symbol>
  <symbol id="i-ext" viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></symbol>
  <symbol id="i-gauge" viewBox="0 0 24 24"><path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></symbol>
  <symbol id="i-qrcode" viewBox="0 0 29 29"><path d="M0 0h7v1h-7zM9 0h1v1h-1zM12 0h1v1h-1zM14 0h1v1h-1zM17 0h4v1h-4zM22 0h7v1h-7zM0 1h1v1h-1zM6 1h1v1h-1zM8 1h1v1h-1zM11 1h1v1h-1zM13 1h1v1h-1zM18 1h3v1h-3zM22 1h1v1h-1zM28 1h1v1h-1zM0 2h1v1h-1zM2 2h3v1h-3zM6 2h1v1h-1zM9 2h1v1h-1zM15 2h1v1h-1zM18 2h1v1h-1zM22 2h1v1h-1zM24 2h3v1h-3zM28 2h1v1h-1zM0 3h1v1h-1zM2 3h3v1h-3zM6 3h1v1h-1zM9 3h1v1h-1zM12 3h2v1h-2zM16 3h1v1h-1zM18 3h2v1h-2zM22 3h1v1h-1zM24 3h3v1h-3zM28 3h1v1h-1zM0 4h1v1h-1zM2 4h3v1h-3zM6 4h1v1h-1zM8 4h6v1h-6zM16 4h4v1h-4zM22 4h1v1h-1zM24 4h3v1h-3zM28 4h1v1h-1zM0 5h1v1h-1zM6 5h1v1h-1zM9 5h4v1h-4zM14 5h3v1h-3zM18 5h2v1h-2zM22 5h1v1h-1zM28 5h1v1h-1zM0 6h7v1h-7zM8 6h1v1h-1zM10 6h1v1h-1zM12 6h1v1h-1zM14 6h1v1h-1zM16 6h1v1h-1zM18 6h1v1h-1zM20 6h1v1h-1zM22 6h7v1h-7zM11 7h1v1h-1zM15 7h1v1h-1zM17 7h2v1h-2zM0 8h1v1h-1zM2 8h1v1h-1zM4 8h1v1h-1zM6 8h1v1h-1zM11 8h2v1h-2zM16 8h2v1h-2zM24 8h1v1h-1zM27 8h1v1h-1zM8 9h4v1h-4zM13 9h1v1h-1zM15 9h4v1h-4zM20 9h3v1h-3zM25 9h1v1h-1zM28 9h1v1h-1zM2 10h8v1h-8zM11 10h1v1h-1zM14 10h5v1h-5zM22 10h1v1h-1zM26 10h3v1h-3zM2 11h4v1h-4zM8 11h1v1h-1zM10 11h2v1h-2zM13 11h2v1h-2zM16 11h2v1h-2zM20 11h1v1h-1zM24 11h1v1h-1zM27 11h1v1h-1zM0 12h1v1h-1zM2 12h1v1h-1zM6 12h1v1h-1zM8 12h2v1h-2zM11 12h1v1h-1zM14 12h2v1h-2zM17 12h1v1h-1zM19 12h4v1h-4zM25 12h1v1h-1zM27 12h2v1h-2zM3 13h2v1h-2zM8 13h2v1h-2zM14 13h2v1h-2zM17 13h1v1h-1zM20 13h1v1h-1zM22 13h1v1h-1zM25 13h1v1h-1zM28 13h1v1h-1zM0 14h1v1h-1zM2 14h1v1h-1zM6 14h1v1h-1zM9 14h5v1h-5zM17 14h1v1h-1zM22 14h4v1h-4zM27 14h2v1h-2zM1 15h4v1h-4zM9 15h1v1h-1zM15 15h1v1h-1zM17 15h2v1h-2zM22 15h1v1h-1zM24 15h2v1h-2zM27 15h1v1h-1zM1 16h2v1h-2zM6 16h3v1h-3zM11 16h2v1h-2zM16 16h3v1h-3zM20 16h3v1h-3zM25 16h1v1h-1zM27 16h2v1h-2zM4 17h2v1h-2zM9 17h2v1h-2zM12 17h2v1h-2zM15 17h2v1h-2zM20 17h1v1h-1zM22 17h1v1h-1zM25 17h2v1h-2zM28 17h1v1h-1zM0 18h1v1h-1zM3 18h1v1h-1zM6 18h2v1h-2zM12 18h1v1h-1zM14 18h4v1h-4zM20 18h5v1h-5zM27 18h2v1h-2zM1 19h2v1h-2zM4 19h2v1h-2zM7 19h1v1h-1zM13 19h2v1h-2zM16 19h4v1h-4zM21 19h1v1h-1zM23 19h3v1h-3zM27 19h1v1h-1zM0 20h1v1h-1zM2 20h1v1h-1zM6 20h3v1h-3zM10 20h1v1h-1zM14 20h2v1h-2zM18 20h7v1h-7zM8 21h2v1h-2zM11 21h2v1h-2zM14 21h2v1h-2zM20 21h1v1h-1zM24 21h1v1h-1zM26 21h3v1h-3zM0 22h7v1h-7zM9 22h1v1h-1zM13 22h1v1h-1zM17 22h1v1h-1zM19 22h2v1h-2zM22 22h1v1h-1zM24 22h2v1h-2zM27 22h2v1h-2zM0 23h1v1h-1zM6 23h1v1h-1zM9 23h1v1h-1zM11 23h2v1h-2zM15 23h1v1h-1zM20 23h1v1h-1zM24 23h2v1h-2zM28 23h1v1h-1zM0 24h1v1h-1zM2 24h3v1h-3zM6 24h1v1h-1zM8 24h1v1h-1zM10 24h3v1h-3zM16 24h1v1h-1zM20 24h5v1h-5zM0 25h1v1h-1zM2 25h3v1h-3zM6 25h1v1h-1zM9 25h1v1h-1zM11 25h1v1h-1zM13 25h1v1h-1zM15 25h3v1h-3zM21 25h1v1h-1zM24 25h1v1h-1zM26 25h1v1h-1zM0 26h1v1h-1zM2 26h3v1h-3zM6 26h1v1h-1zM8 26h1v1h-1zM12 26h1v1h-1zM15 26h2v1h-2zM18 26h1v1h-1zM20 26h1v1h-1zM23 26h3v1h-3zM28 26h1v1h-1zM0 27h1v1h-1zM6 27h1v1h-1zM10 27h1v1h-1zM12 27h1v1h-1zM14 27h1v1h-1zM16 27h5v1h-5zM22 27h1v1h-1zM24 27h1v1h-1zM27 27h1v1h-1zM0 28h7v1h-7zM8 28h1v1h-1zM11 28h2v1h-2zM14 28h2v1h-2zM18 28h3v1h-3zM23 28h2v1h-2zM27 28h2v1h-2z" fill="#0b1024"/></symbol>
</svg>
<a class="skip" href="#main">{{ __('Skip to content') }}</a>

<header class="hdr" id="top">
  <div class="wrap hdr-bar">
    <a class="brand" href="/" aria-label="{{ __('Gymnast home') }}">
      <img class="on-dark" src="/assets/brand/gymnast-logo-white-trim.png" alt="Gymnast" width="120" height="28">
      <img class="on-light" src="/assets/brand/gymnast-logo-trim.png" alt="" width="120" height="28" aria-hidden="true">
    </a>
    <nav class="nav" aria-label="{{ __('Main') }}">
      <a href="#features">{{ __('Features') }}</a>
      <a href="#card">{{ __('ID cards') }}</a>
      <a href="#how">{{ __('How it works') }}</a>
      <a href="#pricing">{{ __('Pricing') }}</a>
      <a href="#faq">{{ __('FAQ') }}</a>
    </nav>
    <div class="hdr-cta">
      <div class="sw-group">
        <details class="sw" data-sw>
          <summary aria-label="{{ __('Language') }}"><svg class="i"><use href="#i-globe"/></svg><span>{{ Locales::ALL[$loc][1] }}</span><svg class="i car"><use href="#i-down"/></svg></summary>
          <div class="sw-menu" role="menu">
            @foreach (Locales::ALL as $code => $row)
              <a href="{{ url('/lang/'.$code) }}" rel="nofollow" lang="{{ $row[2] }}" role="menuitem" @if ($code === $loc) class="on" aria-current="true" @endif>{{ $row[0] }}<small>{{ $row[1] }}</small></a>
            @endforeach
          </div>
        </details>
        <details class="sw" data-sw>
          <summary aria-label="{{ __('Currency') }}"><span class="sym">{{ $sym }}</span><span>{{ $cur }}</span><svg class="i car"><use href="#i-down"/></svg></summary>
          <div class="sw-menu" role="menu">
            @foreach (Currencies::ALL as $code => $row)
              <a href="{{ url('/currency/'.$code) }}" rel="nofollow" role="menuitem" @if ($code === $cur) class="on" aria-current="true" @endif>{{ $code }} <span class="cn">{{ $row[0] }}</span><small>{{ $row[1] }}</small></a>
            @endforeach
          </div>
        </details>
      </div>
      <button class="tgl" type="button" data-theme-toggle aria-label="{{ __('Switch to dark theme') }}" data-to-dark="{{ __('Switch to dark theme') }}" data-to-light="{{ __('Switch to light theme') }}"><svg class="i ic-moon"><use href="#i-moon"/></svg><svg class="i ic-sun"><use href="#i-sun"/></svg></button>
      <a class="btn login" href="/login">{{ __('Log in') }}</a>
      <a class="btn btn-primary demo-btn" href="{{ route('signup') }}" data-cta="signup">{{ __('Start free trial') }}</a>
      <button class="burger" type="button" aria-label="{{ __('Open menu') }}" data-open="{{ __('Open menu') }}" data-close="{{ __('Close menu') }}" aria-expanded="false" aria-controls="mnav"><span></span></button>
    </div>
  </div>
  <div class="mnav" id="mnav">
    <div class="wrap" style="padding:0">
      <a class="lnk" href="#features">{{ __('Features') }} <svg class="i"><use href="#i-go"/></svg></a>
      <a class="lnk" href="#card">{{ __('ID cards') }} <svg class="i"><use href="#i-go"/></svg></a>
      <a class="lnk" href="#how">{{ __('How it works') }} <svg class="i"><use href="#i-go"/></svg></a>
      <a class="lnk" href="#pricing">{{ __('Pricing') }} <svg class="i"><use href="#i-go"/></svg></a>
      <a class="lnk" href="#faq">{{ __('FAQ') }} <svg class="i"><use href="#i-go"/></svg></a>
      <div class="mpick">
        <span class="mlab">{{ __('Language') }}</span>
        <div class="pills">
          @foreach (Locales::ALL as $code => $row)
            <a href="{{ url('/lang/'.$code) }}" rel="nofollow" lang="{{ $row[2] }}" title="{{ $row[0] }}" @if ($code === $loc) class="on" aria-current="true" @endif>{{ $row[1] }}</a>
          @endforeach
        </div>
        <span class="mlab">{{ __('Currency') }}</span>
        <div class="pills">
          @foreach (Currencies::ALL as $code => $row)
            <a href="{{ url('/currency/'.$code) }}" rel="nofollow" title="{{ $row[0] }}" @if ($code === $cur) class="on" aria-current="true" @endif>{{ $code }}</a>
          @endforeach
        </div>
      </div>
      <div class="mnav-cta">
        <a class="btn btn-primary btn-block" href="{{ route('signup') }}" data-cta="signup">{{ __('Start free trial') }} <svg class="i i-go"><use href="#i-go"/></svg></a>
        <a class="btn btn-line btn-block" href="#demo">{{ __('Request a Demo') }}</a>
        <a class="btn btn-line btn-block" href="/login">{{ __('Log in') }}</a>
      </div>
    </div>
  </div>
  <div class="scrim" aria-hidden="true"></div>
</header>

<main id="main">
<section class="hero" aria-labelledby="hero-title">
  <span class="orb orb-1"></span><span class="orb orb-2"></span><span class="orb orb-3"></span>
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow" data-reveal><span class="ping"></span>{{ __('Gym management software by Axcore Solutions') }}</span>
      <h1 id="hero-title" data-reveal style="--d:80ms">{{ __('Gym management software that replaces your') }} <span class="grad">{{ __('spreadsheets, paper waivers and guesswork') }}</span>.</h1>
      <p class="lead" data-reveal style="--d:160ms">{{ __('Gymnast is a web app built for gym and fitness studio owners. Enroll members, generate waivers and ID cards automatically, track every payment, and see who hasn\'t paid this month, all from one dashboard on your phone or desktop.') }}</p>
      <div class="hero-ctas" data-reveal style="--d:240ms">
        <a class="btn btn-primary btn-lg" href="{{ route('signup') }}" data-cta="signup">{{ __('Start free trial') }} <svg class="i i-go"><use href="#i-go"/></svg></a>
        <a class="btn btn-glass btn-lg" href="#demo">{{ __('Request a Demo') }}</a>
      </div>
      <p class="hero-note" data-reveal style="--d:300ms"><svg class="i"><use href="#i-check"/></svg><span>{{ __('14 days free, full access, no credit card required. From :price/month after that.', ['price' => $price['monthly']]) }}</span></p>
      <ul class="ticks" data-reveal style="--d:360ms">
        <li><svg class="i"><use href="#i-phone"/></svg>{{ __('Works on phone and desktop') }}</li>
        <li><svg class="i"><use href="#i-clip"/></svg>{{ __('Your own packages and pricing') }}</li>
        <li><svg class="i"><use href="#i-lock"/></svg>{{ __('Your gym\'s data kept separate') }}</li>
      </ul>
    </div>

    <div class="mock-stage" data-reveal style="--d:200ms">
      <div class="mock-tilt">
        <div class="mock" role="img" aria-label="{{ __('Preview of the Gymnast owner dashboard with member, revenue and overdue numbers') }}">
          <div class="mock-top"><span class="dots"><i></i><i></i><i></i></span><span class="url"><svg class="i"><use href="#i-lock"/></svg>gymnast.axcore.org/dashboard</span></div>
          <div class="mock-body">
            <div class="mock-side"><img src="/assets/brand/gymnast-mark-white.png" alt="" width="28" height="28"><i class="on"></i><i></i><i></i><i></i><i></i></div>
            <div class="mock-main">
              <div class="mock-head"><div><small>{{ __('Good morning') }}</small><strong>Dynamo Gym</strong></div><span class="mock-pill">{{ __('+ Enroll member') }}</span></div>
              <div class="kpis">
                <div class="kpi"><span>{{ __('Members') }}</span><b data-count="248">248</b><em>{{ __('+18 this month') }}</em></div>
                <div class="kpi"><span>{{ __('Revenue') }}</span><b data-count="12480" data-prefix="{{ $sym }}">{{ $sym }}12,480</b><em>{{ __('+9.4% vs last') }}</em></div>
                <div class="kpi warn"><span>{{ __('Overdue') }}</span><b data-count="7">7</b><span class="flag">{{ __('Follow up') }}</span></div>
                <div class="kpi"><span>{{ __('Expiring 7d') }}</span><b data-count="12">12</b><em style="color:#a5640a">{{ __('Renewals due') }}</em></div>
              </div>
              <div class="mock-row">
                <div class="panel">
                  <h4>{{ __('Revenue') }} <small>{{ __('last 6 months') }}</small></h4>
                  <div class="bars"><i style="--n:0;height:46%"></i><i style="--n:1;height:58%"></i><i style="--n:2;height:52%"></i><i style="--n:3;height:70%"></i><i style="--n:4;height:64%"></i><i style="--n:5;height:88%"></i></div>
                  <div class="months"><span>{{ __('Jul') }}</span><span>{{ __('Aug') }}</span><span>{{ __('Sep') }}</span><span>{{ __('Oct') }}</span><span>{{ __('Nov') }}</span><span>{{ __('Dec') }}</span></div>
                </div>
                <div class="panel">
                  <h4>{{ __('Needs attention') }}</h4>
                  <ul class="attn">
                    <li><span class="av">MK</span><span class="nm">Marco K.</span><span class="tag red">{{ __('12d late') }}</span></li>
                    <li><span class="av t">SR</span><span class="nm">Sara R.</span><span class="tag amber">{{ __('Expires 5d') }}</span></li>
                    <li><span class="av a">JL</span><span class="nm">James L.</span><span class="tag red">{{ __('4d late') }}</span></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="floaty f1" aria-hidden="true"><span class="ic"><svg class="i"><use href="#i-pen"/></svg></span><span>{{ __('Waiver signed') }}<small>{{ __('Emailed to the member') }}</small></span></div>
      <div class="floaty f2" aria-hidden="true"><span class="ic"><svg class="i"><use href="#i-id"/></svg></span><span>{{ __('ID card ready') }}<small>{{ __('DG-0042 · print or PDF') }}</small></span></div>
    </div>
  </div>
</section>

<section class="sec" id="why" aria-labelledby="why-title">
  <div class="wrap two">
    <div data-reveal>
      <span class="kicker">{{ __('Why gyms switch') }}</span>
      <h2 id="why-title">{{ __('Running a gym shouldn\'t mean chasing paper and spreadsheets') }}</h2>
      <p class="sub">{{ __('Most gyms start with a notebook, a spreadsheet and a stack of paper waivers in a drawer. It works until it doesn\'t: a payment lapses and nobody notices for two months, a waiver goes missing right when you need it, and nobody can tell you in thirty seconds how much the gym made this month. Gymnast puts members, waivers, ID cards, invoices and your books in one place, so you always know who has paid, who hasn\'t, and where your money is going.') }}</p>
    </div>
    <div class="compare">
      <div class="cmp before" data-reveal style="--d:100ms">
        <h3><span class="dot"></span>{{ __('Without Gymnast') }}</h3>
        <ul>
          <li><svg class="i"><use href="#i-x"/></svg>{{ __('A payment lapses and nobody notices for weeks') }}</li>
          <li><svg class="i"><use href="#i-x"/></svg>{{ __('Paper waivers go missing right when you need one') }}</li>
          <li><svg class="i"><use href="#i-x"/></svg>{{ __('Instructor pay is worked out by hand') }}</li>
          <li><svg class="i"><use href="#i-x"/></svg>{{ __('Nobody knows this month\'s real numbers') }}</li>
        </ul>
      </div>
      <div class="cmp after" data-reveal style="--d:200ms">
        <h3><span class="dot"></span>{{ __('With Gymnast') }}</h3>
        <ul>
          <li><svg class="i"><use href="#i-check"/></svg>{{ __('Overdue and expiring members flagged for you') }}</li>
          <li><svg class="i"><use href="#i-check"/></svg>{{ __('Every waiver signed, filed and emailed') }}</li>
          <li><svg class="i"><use href="#i-check"/></svg>{{ __('Staff pay recorded straight into your books') }}</li>
          <li><svg class="i"><use href="#i-check"/></svg>{{ __('Revenue, expenses and net on one screen') }}</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="sec alt" id="features" aria-labelledby="features-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <span class="kicker">{{ __('Features') }}</span>
      <h2 id="features-title">{{ __('Everything your front desk needs, in one place') }}</h2>
      <p class="sub">{{ __('From the moment a member walks in to the end-of-month numbers, Gymnast handles the paperwork so you can run the gym.') }}</p>
    </div>

    <div class="bento">
      <article class="tile t2" data-reveal>
        <span class="ico"><svg class="i"><use href="#i-alert"/></svg></span>
        <h3>{{ __('Know exactly who hasn\'t paid this month') }}</h3>
        <p>{{ __('The defaulters report lists every member whose payment period lapsed without paying, plus members whose package is about to expire, so you follow up before you lose the revenue, not after.') }}</p>
        <div class="viz">
          <ul class="vlist">
            <li><span class="av">MK</span><span class="nm">Marco K.<small>{{ __('Monthly Unlimited') }}</small></span><span class="tag red">{{ __('Overdue 12 days') }}</span></li>
            <li><span class="av t">SR</span><span class="nm">Sara R.<small>{{ __('12-Month Plan') }}</small></span><span class="tag amber">{{ __('Expires in 5 days') }}</span></li>
            <li><span class="av a">JL</span><span class="nm">James L.<small>{{ __('3-Month Plan') }}</small></span><span class="tag red">{{ __('Overdue 4 days') }}</span></li>
          </ul>
        </div>
      </article>

      <article class="tile" data-reveal style="--d:100ms">
        <span class="ico"><svg class="i"><use href="#i-pen"/></svg></span>
        <h3>{{ __('Digital waivers, signed and filed') }}</h3>
        <p>{{ __('Every enrollment creates a liability waiver. Members sign on screen or on paper, and a copy is emailed to them automatically.') }}</p>
        <div class="viz">
          <div class="sig">
            <svg viewBox="0 0 300 64" aria-hidden="true"><path d="M14 44C24 22 46 8 44 20 42 32 20 46 22 52 24 57 40 46 48 36 52 30 54 40 58 42 64 44 70 30 76 30 81 30 76 44 82 44 88 44 92 34 98 34 103 34 100 44 106 44 112 44 116 28 124 18 128 12 130 18 126 30 122 42 118 52 124 50 132 46 138 36 146 36 152 36 150 46 156 46 162 46 166 38 172 38 178 38 176 46 182 46 188 46 194 36 200 36M150 22C190 18 236 20 288 14"/></svg>
            <div class="sig-foot"><span>{{ __('Member signature') }}</span><span class="tag ok">{{ __('Signed') }}</span></div>
          </div>
        </div>
      </article>

      <article class="tile" data-reveal>
        <span class="ico"><svg class="i"><use href="#i-clip"/></svg></span>
        <h3>{{ __('Your own packages and pricing') }}</h3>
        <p>{{ __('Enroll members into a monthly plan or a fixed term like 3, 6 or 12 months. You set the packages and prices, not us.') }}</p>
        <div class="viz chips">
          <span class="chip">{{ __('Monthly') }} <b>{{ $sym }}49</b></span>
          <span class="chip">{{ __('3 months') }} <b>{{ $sym }}129</b></span>
          <span class="chip hl">{{ __('12 months') }} <b>{{ $sym }}449</b></span>
          <span class="chip">{{ __('Student') }} <b>{{ $sym }}35</b></span>
        </div>
      </article>

      <article class="tile" data-reveal style="--d:100ms">
        <span class="ico"><svg class="i"><use href="#i-id"/></svg></span>
        <h3>{{ __('Branded membership ID cards') }}</h3>
        <p>{{ __('Every member gets a print-ready card with your gym\'s logo, their member ID and a QR code, as a PDF or straight to print.') }}</p>
        <div class="viz"><div class="mini-card" aria-hidden="true"><span class="pl"></span><span class="ln" style="top:50%;width:38%"></span><span class="ln" style="top:63%;width:24%;opacity:.55"></span><span class="qq"><svg viewBox="0 0 29 29"><use href="#i-qrcode"/></svg></span></div></div>
      </article>

      <article class="tile" data-reveal style="--d:200ms">
        <span class="ico"><svg class="i"><use href="#i-receipt"/></svg></span>
        <h3>{{ __('Invoices generated automatically') }}</h3>
        <p>{{ __('Every payment produces an invoice with your gym\'s billing details already filled in. A clean paper trail, no manual typing.') }}</p>
        <div class="viz">
          <div class="doc" aria-hidden="true">
            <div class="h"><span>{{ __('Invoice INV-000128') }}</span><span class="tag ok">{{ __('Paid') }}</span></div>
            <div class="row"><span>{{ __('Monthly Unlimited') }}</span><b>{{ $sym }}49.00</b></div>
            <div class="row"><span>{{ __('Billed to') }}</span><b>Sara Rossi</b></div>
            <div class="tot"><span>{{ __('Total') }}</span><span>{{ $sym }}49.00</span></div>
          </div>
        </div>
      </article>

      <article class="tile" data-reveal>
        <span class="ico"><svg class="i"><use href="#i-users"/></svg></span>
        <h3>{{ __('Instructors and staff pay') }}</h3>
        <p>{{ __('Add instructors with their pay and record each payout as an expense in one click, right next to your member data.') }}</p>
        <div class="viz">
          <div class="stack" aria-hidden="true"><span class="av">AN</span><span class="av t">LB</span><span class="av a">MC</span><span class="av" style="background:linear-gradient(135deg,#9a95ff,#6c63ff)">+3</span></div>
          <div class="paynote"><svg class="i"><use href="#i-check"/></svg>{{ __('Pay recorded as a salary expense') }}</div>
        </div>
      </article>

      <article class="tile t2" data-reveal style="--d:100ms">
        <span class="ico"><svg class="i"><use href="#i-wallet"/></svg></span>
        <h3>{{ __('A real accounting module, not just a member list') }}</h3>
        <p>{{ __('A transaction ledger, expense tracking, expense reports and financial summaries, so you can account for every dollar in and out, salaries included, without a separate bookkeeping tool. Export to CSV or PDF any time.') }}</p>
        <div class="viz fin">
          <div>
            <div class="fbars" aria-hidden="true">
              <span class="g"><i class="inc" style="--n:0;height:55%"></i><i class="exp" style="--n:0;height:38%"></i></span>
              <span class="g"><i class="inc" style="--n:1;height:62%"></i><i class="exp" style="--n:1;height:41%"></i></span>
              <span class="g"><i class="inc" style="--n:2;height:58%"></i><i class="exp" style="--n:2;height:44%"></i></span>
              <span class="g"><i class="inc" style="--n:3;height:76%"></i><i class="exp" style="--n:3;height:43%"></i></span>
              <span class="g"><i class="inc" style="--n:4;height:71%"></i><i class="exp" style="--n:4;height:47%"></i></span>
              <span class="g"><i class="inc" style="--n:5;height:92%"></i><i class="exp" style="--n:5;height:49%"></i></span>
            </div>
            <div class="flegend"><span>{{ __('Income') }}</span><span class="e">{{ __('Expenses') }}</span></div>
          </div>
          <div class="net"><small>{{ __('Net this month') }}</small><b data-count="4310" data-prefix="{{ $sym }}">{{ $sym }}4,310</b><em>{{ __('Income minus expenses') }}</em></div>
        </div>
      </article>

      <article class="tile t3" data-reveal>
        <div class="wide">
          <div>
            <span class="ico"><svg class="i"><use href="#i-gauge"/></svg></span>
            <h3>{{ __('One dashboard for the numbers that matter') }}</h3>
            <p>{{ __('Members, revenue, overdue payments and upcoming expiries, on one screen the moment you log in, on your phone at the front desk or on your laptop at home.') }}</p>
          </div>
          <div class="kgrid" aria-hidden="true">
            <div class="kg"><span>{{ __('Members') }}</span><b data-count="248">248</b></div>
            <div class="kg"><span>{{ __('Revenue') }}</span><b data-count="12480" data-prefix="{{ $sym }}">{{ $sym }}12,480</b></div>
            <div class="kg r"><span>{{ __('Overdue') }}</span><b data-count="7">7</b></div>
            <div class="kg a"><span>{{ __('Expiring') }}</span><b data-count="12">12</b></div>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="sec showcase" id="card" aria-labelledby="card-title">
  <span class="orb orb-1"></span><span class="orb orb-2"></span>
  <div class="wrap two">
    <div data-reveal>
      <span class="kicker lt">{{ __('Branded ID cards') }}</span>
      <h2 id="card-title">{{ __('A membership card your members will actually keep') }}</h2>
      <p class="sub">{{ __('Every enrollment creates a professional card in your gym\'s name. Print it on A4 and cut it out, send it to a PVC card printer, or download the PDF.') }}</p>
      <ul class="points">
        <li><span class="pi"><svg class="i"><use href="#i-id"/></svg></span><span><b>{{ __('Your logo, your gym') }}</b>{{ __('Your logo and name on the front, return details and a signature strip on the back.') }}</span></li>
        <li><span class="pi"><svg class="i"><use href="#i-qr"/></svg></span><span><b>{{ __('QR code on every card') }}</b>{{ __('Scan it at the front desk to pull up the member\'s record.') }}</span></li>
        <li><span class="pi"><svg class="i"><use href="#i-print"/></svg></span><span><b>{{ __('Print or PDF in one click') }}</b>{{ __('Card size for card printers, or A4 with cut lines for any office printer.') }}</span></li>
      </ul>
    </div>
    <div class="card-stage" data-reveal style="--d:150ms">
      <span class="card-glow" aria-hidden="true"></span>
      <div class="idc" id="idc" role="img" aria-label="{{ __('Example Gymnast membership card for a member of Dynamo Gym, with member ID DG-0042 and a QR code') }}">
        <div class="idc-in">
          <div class="face front">
            <span class="s1"></span><span class="s2"></span><span class="s3"></span>
            <div class="plate">
              <svg viewBox="0 0 40 40" aria-hidden="true"><defs><linearGradient id="pg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6c63ff"/><stop offset="1" stop-color="#382dd7"/></linearGradient></defs><rect width="40" height="40" rx="10" fill="url(#pg)"/><path d="M9 26 17 12l6 9 3-4 5 9z" fill="#fff"/><circle cx="28" cy="12.5" r="2.6" fill="#5fe3d8"/></svg>
              <span><b>DYNAMO GYM</b><small>{{ __('FITNESS CLUB') }}</small></span>
            </div>
            <span class="ctitle">{{ __('Membership card') }}</span>
            <span class="mname">Sara Rossi</span>
            <span class="mpkg">{{ __('12-Month Unlimited') }}</span>
            <div class="mfld"><div><span>{{ __('Member ID') }}</span><b>DG-0042</b></div><div><span>{{ __('Valid thru') }}</span><b>12/2027</b></div></div>
            <span class="cqr"><svg viewBox="0 0 29 29" shape-rendering="crispEdges" aria-hidden="true"><use href="#i-qrcode"/></svg></span>
            <span class="cqr-cap">{{ __('Scan to verify') }}</span>
            <span class="cpow">Powered by Axcore Solutions · axcore.org</span>
            <span class="glare"></span>
          </div>
          <div class="face back">
            <div class="band"><b>Dynamo Gym</b><span>{{ __('MEMBER') }}</span></div>
            <span class="stripe"></span>
            <div class="copy"><strong>{{ __('If found, please return to Dynamo Gym.') }}</strong>{{ __('This card is personal and non-transferable and must be shown at every visit. Please report a lost card at the front desk.') }}</div>
            <span class="sigbox"></span><span class="siglab">{{ __('Member signature') }}</span>
            <span class="cpow">Powered by Axcore Solutions · axcore.org</span>
          </div>
        </div>
      </div>
      <button class="flipbtn" type="button" id="flip" aria-pressed="false" aria-controls="idc"><svg class="i"><use href="#i-flip"/></svg>{{ __('Flip the card') }}</button>
    </div>
  </div>
</section>

<section class="sec" id="how" aria-labelledby="how-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <span class="kicker">{{ __('How it works') }}</span>
      <h2 id="how-title">{{ __('From first call to running your gym in four steps') }}</h2>
      <p class="sub">{{ __('We set Gymnast up with you, so you\'re never left to figure it out alone.') }}</p>
    </div>
    <ol class="steps" data-reveal>
      <li class="step"><span class="num">1</span><h3>{{ __('Start your free trial') }}</h3><p>{{ __('Create your account in a minute, no credit card needed. Every feature is unlocked for 14 days. Prefer a guided tour? Request a demo and we\'ll walk you through it.') }}</p></li>
      <li class="step"><span class="num">2</span><h3>{{ __('Set up your gym') }}</h3><p>{{ __('Add your logo and billing details, and build the membership packages and pricing that fit your gym, not a template someone else designed.') }}</p></li>
      <li class="step"><span class="num">3</span><h3>{{ __('Enroll your members') }}</h3><p>{{ __('Bring your existing members in and enroll new ones as they join. Each one gets a waiver, an ID card and an invoice automatically.') }}</p></li>
      <li class="step"><span class="num">4</span><h3>{{ __('Run it day to day') }}</h3><p>{{ __('Check your dashboard each morning, follow up on defaulters, record instructor pay and keep your books current, from your phone or desktop.') }}</p></li>
    </ol>
  </div>
</section>

<section class="sec alt" id="pricing" aria-labelledby="pricing-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <span class="kicker">{{ __('Pricing') }}</span>
      <h2 id="pricing-title">{{ __('One plan, everything included') }}</h2>
      <p class="sub">{{ __('No feature tiers and no per-member fees. Every feature is included whether you pay monthly or yearly.') }}</p>
    </div>
    <div class="plans">
      <div class="plan" data-reveal>
        <h3>{{ __('Monthly') }}</h3>
        <p class="for">{{ __('Pay month to month.') }}</p>
        <div class="price"><span class="amt">{{ $price['monthly'] }}</span><span class="per">/{{ __('month') }}</span></div>
        <p class="bill">{{ __('Billed monthly. Cancel any time.') }}</p>
        <a class="btn btn-line btn-lg btn-block" href="{{ route('signup') }}" data-cta="signup">{{ __('Start free trial') }}</a>
        <p class="trial-note">{{ __('14-day free trial · everything included · no credit card') }}</p>
        <ul class="incl">
          @foreach ($incl as $t)
          <li><span class="ck"><svg class="i"><use href="#i-check"/></svg></span>{{ $t }}</li>
          @endforeach
        </ul>
      </div>
      <div class="plan best" data-reveal style="--d:120ms">
        <span class="ribbon">{{ __('Save :amount a year', ['amount' => $saving]) }}</span>
        <h3>{{ __('Yearly') }}</h3>
        <p class="for">{{ __('Same everything, billed once a year.') }}</p>
        <div class="price"><span class="amt">{{ $price['yearly'] }}</span><span class="per">/{{ __('year') }}</span></div>
        <p class="bill">{{ __('Billed yearly. Works out to about :amount a month.', ['amount' => $price['yearly_per_month']]) }}</p>
        <a class="btn btn-primary btn-lg btn-block" href="{{ route('signup') }}" data-cta="signup">{{ __('Start free trial') }} <svg class="i i-go"><use href="#i-go"/></svg></a>
        <p class="trial-note">{{ __('14-day free trial · everything included · no credit card') }}</p>
        <ul class="incl">
          @foreach ($incl as $t)
          <li><span class="ck"><svg class="i"><use href="#i-check"/></svg></span>{{ $t }}</li>
          @endforeach
        </ul>
      </div>
    </div>
    <p class="cur-note" data-reveal>{{ __('Subscriptions are billed in US dollars (USD) through PayPal. Prices in other currencies are indicative only.') }}
      @if ($cur !== 'USD') {{ __('Billed price: :monthly/month or :yearly/year.', ['monthly' => $usd['monthly'], 'yearly' => $usd['yearly']]) }} @endif</p>
    <p class="plan-note" data-reveal><b>{{ __('Try everything free for 14 days.') }}</b> {{ __('Every feature is unlocked and there are no limits, no credit card needed. Prefer a guided tour first?') }} <a href="#demo" class="plan-link">{{ __('Request a free demo') }}</a></p>
  </div>
</section>

<section class="sec" id="faq" aria-labelledby="faq-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <span class="kicker">{{ __('FAQ') }}</span>
      <h2 id="faq-title">{{ __('Questions gym owners ask us') }}</h2>
      <p class="sub">{{ __('Something else on your mind? Ask us on your demo call.') }}</p>
    </div>
    <div class="faq" data-reveal>
      @foreach ($faq as $x)
      <details><summary>{{ $x[0] }}<span class="pm" aria-hidden="true"></span></summary><div class="ans">{{ $x[1] }}</div></details>
      @endforeach
    </div>
  </div>
</section>

<section class="sec demo" id="demo" aria-labelledby="demo-title">
  <span class="orb orb-3" style="left:auto;right:-160px;bottom:-280px"></span>
  <div class="wrap demo-grid">
    <div data-reveal>
      <span class="kicker lt">{{ __('Free demo') }}</span>
      <h2 id="demo-title">{{ __('Ready to stop chasing unpaid members and paperwork?') }}</h2>
      <p class="sub">{{ __('Request a free demo. We\'ll walk you through Gymnast live or set you up with a demo login, using your own packages and pricing.') }}</p>
      <ol class="next">
        <li><b>1</b>{{ __('Tell us about your gym') }}</li>
        <li><b>2</b>{{ __('We walk you through it, or send you a demo login') }}</li>
        <li><b>3</b>{{ __('Decide with your own packages and pricing') }}</li>
      </ol>
      <div class="alt-contact">
        <a href="https://wa.me/393522011812" target="_blank" rel="noopener"><svg class="i"><use href="#i-chat"/></svg>WhatsApp +39 352 201 1812</a>
        <a href="mailto:mail@axcore.org"><svg class="i"><use href="#i-mail"/></svg>mail@axcore.org</a>
      </div>
    </div>

    <form class="formcard" method="POST" action="{{ route('demo-requests.store') }}" id="demo-form" data-reveal style="--d:120ms" novalidate>
      @csrf
      <h3>{{ __('Request a Demo') }}</h3>
      <p class="fsub">{{ __('Tell us about your gym and we\'ll get back to you shortly.') }}</p>

      @if (session('status'))
        <div class="ok-box" role="status"><span class="okc"><svg class="i"><use href="#i-check"/></svg></span><span><b>{{ __('Thanks, your request is in.') }}</b>{{ __('We\'ve got your details and will be in touch shortly.') }}</span></div>
      @endif

      <div class="frow">
        <div class="field @error('name') bad @enderror">
          <label for="demo_name">{{ __('Your name') }}</label>
          <input id="demo_name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
          @error('name')<div class="err"><svg class="i"><use href="#i-alert"/></svg>{{ $message }}</div>@enderror
        </div>
        <div class="field @error('gym_name') bad @enderror">
          <label for="demo_gym">{{ __('Gym or studio name') }}</label>
          <input id="demo_gym" type="text" name="gym_name" value="{{ old('gym_name') }}" autocomplete="organization" required>
          @error('gym_name')<div class="err"><svg class="i"><use href="#i-alert"/></svg>{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="frow">
        <div class="field @error('email') bad @enderror">
          <label for="demo_email">{{ __('Email') }}</label>
          <input id="demo_email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" required>
          @error('email')<div class="err"><svg class="i"><use href="#i-alert"/></svg>{{ $message }}</div>@enderror
        </div>
        <div class="field @error('phone') bad @enderror">
          <label for="demo_phone">{{ __('Phone') }} <i>{{ __('(optional)') }}</i></label>
          <input id="demo_phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel">
          @error('phone')<div class="err"><svg class="i"><use href="#i-alert"/></svg>{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="field @error('message') bad @enderror">
        <label for="demo_message">{{ __('Anything we should know?') }} <i>{{ __('(optional)') }}</i></label>
        <textarea id="demo_message" name="message" rows="3" placeholder="{{ __('Number of members, how you track payments today...') }}">{{ old('message') }}</textarea>
        @error('message')<div class="err"><svg class="i"><use href="#i-alert"/></svg>{{ $message }}</div>@enderror
      </div>
      <button class="btn btn-primary btn-lg btn-block submit" type="submit"><span class="spin" aria-hidden="true"></span><span class="lbl">{{ __('Request a Demo') }}</span><svg class="i i-go"><use href="#i-go"/></svg></button>
      <p class="fine">{{ __('Free demo, no credit card needed. We only use your details to arrange the demo.') }}</p>
    </form>
  </div>
</section>
</main>

<footer class="ftr">
  <div class="wrap">
    <div class="ftr-top">
      <div class="ftr-brand">
        <img src="/assets/brand/gymnast-logo-white-trim.png" alt="Gymnast" width="146" height="34" loading="lazy">
        <p>{{ __('Gym management software for owners who would rather run their gym than chase spreadsheets, paper waivers and unpaid fees.') }}</p>
      </div>
      <nav class="ftr-col" aria-label="{{ __('Product') }}">
        <h4>{{ __('Product') }}</h4>
        <a href="#features">{{ __('Features') }}</a>
        <a href="#card">{{ __('ID cards') }}</a>
        <a href="#pricing">{{ __('Pricing') }}</a>
        <a href="#faq">{{ __('FAQ') }}</a>
        <a href="{{ route('signup') }}" data-cta="signup">{{ __('Start free trial') }}</a>
        <a href="#demo">{{ __('Request a demo') }}</a>
        <a href="/login">{{ __('Log in') }}</a>
      </nav>
      <div class="ftr-col">
        <h4>{{ __('Contact') }}</h4>
        <a href="mailto:mail@axcore.org"><svg class="i"><use href="#i-mail"/></svg>mail@axcore.org</a>
        <a href="https://wa.me/393522011812" target="_blank" rel="noopener"><svg class="i"><use href="#i-chat"/></svg>WhatsApp +39 352 201 1812</a>
        <a href="https://axcore.org" target="_blank" rel="noopener"><svg class="i"><use href="#i-ext"/></svg>axcore.org</a>
      </div>
      <div class="built">
        <small>{{ __('Gymnast is built by') }}</small>
        <a href="https://axcore.org" target="_blank" rel="noopener" aria-label="{{ __('Axcore Solutions website') }}"><img src="/assets/brand/axcore-logo-white.png" alt="Axcore Solutions" width="144" height="34" loading="lazy"></a>
        <p>{{ __('Axcore Solutions is a software development agency based in Pontedera, Italy, serving clients across Europe, the USA, the UK and the Gulf.') }}</p>
        <a class="site" href="https://axcore.org" target="_blank" rel="noopener">{{ __('Visit axcore.org') }} <svg class="i"><use href="#i-ext"/></svg></a>
      </div>
    </div>
    <div class="ftr-bot">
      <span>&copy; {{ date('Y') }} Axcore Solutions. {{ __('All rights reserved.') }}</span>
      <nav aria-label="{{ __('Legal') }}"><a href="https://db-ip.com" target="_blank" rel="noopener">{{ __('IP Geolocation by DB-IP') }}</a><a href="https://axcore.org/privacy-policy/" target="_blank" rel="noopener">{{ __('Privacy') }}</a><a href="https://axcore.org/terms-conditions/" target="_blank" rel="noopener">{{ __('Terms') }}</a></nav>
    </div>
  </div>
</footer>

<div class="mcta" id="mcta" aria-hidden="true">
  <a class="btn btn-primary" href="{{ route('signup') }}" data-cta="signup" tabindex="-1">{{ __('Start free trial') }}</a>
  <a class="btn btn-line" href="/login" tabindex="-1">{{ __('Log in') }}</a>
</div>

<script>
(function () {
  var d = document, w = window;
  var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hdr = d.querySelector('.hdr'), burger = d.querySelector('.burger'), mcta = d.getElementById('mcta');
  var hero = d.querySelector('.hero'), demo = d.getElementById('demo');


  /* theme: System / Light / Dark (shared key with the app) */
  (function () {
    var KEY = 'axc-theme', mq = w.matchMedia ? w.matchMedia('(prefers-color-scheme: dark)') : null, root = d.documentElement, tg = d.querySelector('[data-theme-toggle]');
    function pref() { try { var p = localStorage.getItem(KEY); return p === 'light' || p === 'dark' ? p : 'system'; } catch (e) { return 'system'; } }
    function apply(p) {
      var dark = p === 'dark' || (p === 'system' && mq && mq.matches);
      root.setAttribute('data-theme', dark ? 'dark' : 'light'); root.setAttribute('data-theme-pref', p);
      var m = d.querySelector('meta[name=theme-color]'); if (m) m.setAttribute('content', dark ? '#0a0d20' : '#090d22');
      if (tg) { var l = dark ? tg.dataset.toLight : tg.dataset.toDark; tg.setAttribute('aria-label', l); tg.setAttribute('title', l); }
    }
    apply(pref());
    if (tg) tg.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      try { localStorage.setItem(KEY, next); } catch (e) {}
      if (!reduce) { root.classList.add('theme-anim'); setTimeout(function () { root.classList.remove('theme-anim'); }, 320); }
      apply(next);
    });
    if (mq) { var f = function () { if (pref() === 'system') apply('system'); }; if (mq.addEventListener) mq.addEventListener('change', f); else if (mq.addListener) mq.addListener(f); }
    w.addEventListener('storage', function (e) { if (e.key === KEY) apply(pref()); });
  })();

  function setMenu(open) {
    hdr.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? burger.dataset.close : burger.dataset.open);
  }
  burger.addEventListener('click', function () { setMenu(!hdr.classList.contains('open')); });
  d.querySelectorAll('[data-sw]').forEach(function (sw) { sw.addEventListener('toggle', function () { if (sw.open) d.querySelectorAll('[data-sw]').forEach(function (o) { if (o !== sw) o.open = false; }); }); });
  d.addEventListener('click', function (e) { d.querySelectorAll('[data-sw][open]').forEach(function (o) { if (!o.contains(e.target)) o.open = false; }); });
  d.querySelectorAll('.mnav a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
  d.querySelector('.scrim').addEventListener('click', function () { setMenu(false); });
  w.addEventListener('resize', function () { if (w.innerWidth >= 980 && hdr.classList.contains('open')) setMenu(false); });
  d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && hdr.classList.contains('open')) { setMenu(false); burger.focus(); } });

  var demoVisible = false, footVisible = false, ticking = false;
  function onScroll() {
    ticking = false;
    var y = w.scrollY || w.pageYOffset;
    hdr.classList.toggle('scrolled', y > 16);
    var show = y > (hero ? hero.offsetHeight * 0.7 : 600) && !demoVisible && !footVisible;
    mcta.classList.toggle('show', show);
    mcta.setAttribute('aria-hidden', show ? 'false' : 'true');
    mcta.querySelectorAll('a').forEach(function (a) { a.tabIndex = show ? 0 : -1; });
  }
  w.addEventListener('scroll', function () { if (!ticking) { ticking = true; w.requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();

  var hasIO = 'IntersectionObserver' in w;
  if (hasIO && demo) {
    new IntersectionObserver(function (en) { demoVisible = en[0].isIntersecting; onScroll(); }, { threshold: 0.15 }).observe(demo);
  }

  var ftr = d.querySelector('.ftr');
  if (hasIO && ftr) { new IntersectionObserver(function (en) { footVisible = en[0].isIntersecting; onScroll(); }, { threshold: 0.05 }).observe(ftr); }

  var reveal = d.querySelectorAll('[data-reveal]');
  if (reduce || !hasIO) {
    reveal.forEach(function (el) { el.classList.add('in'); });
  } else {
    var io = new IntersectionObserver(function (en) {
      en.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveal.forEach(function (el) { io.observe(el); });
  }

  var LANG = d.documentElement.lang || 'en';
  function fmt(n, pre) { return pre + Math.round(n).toLocaleString(LANG); }
  var counters = d.querySelectorAll('[data-count]');
  if (!reduce && hasIO) {
    counters.forEach(function (el) { el.textContent = fmt(0, el.dataset.prefix || ''); });
    var cio = new IntersectionObserver(function (en) {
      en.forEach(function (x) {
        if (!x.isIntersecting) return;
        cio.unobserve(x.target);
        var el = x.target, to = +el.dataset.count, pre = el.dataset.prefix || '', t0 = performance.now(), dur = 1500;
        (function step(now) {
          var p = Math.min(1, (now - t0) / dur), e = 1 - Math.pow(1 - p, 3);
          el.textContent = fmt(to * e, pre);
          if (p < 1) w.requestAnimationFrame(step);
        })(t0);
      });
    }, { threshold: 0.5 });
    counters.forEach(function (el) { cio.observe(el); });
  }

  var card = d.getElementById('idc'), flip = d.getElementById('flip');
  if (card) {
    var toggleFlip = function () {
      var on = !card.classList.contains('flip');
      card.classList.toggle('flip', on);
      flip.setAttribute('aria-pressed', on ? 'true' : 'false');
    };
    flip.addEventListener('click', toggleFlip);
    card.addEventListener('click', toggleFlip);
    if (!reduce && w.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      card.addEventListener('pointermove', function (e) {
        var r = card.getBoundingClientRect(), px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
        card.classList.add('tilting');
        card.style.transform = 'rotateX(' + ((0.5 - py) * 16).toFixed(2) + 'deg) rotateY(' + ((px - 0.5) * 22).toFixed(2) + 'deg)';
        card.style.setProperty('--gx', (px * 100).toFixed(1) + '%');
        card.style.setProperty('--gy', (py * 100).toFixed(1) + '%');
      });
      card.addEventListener('pointerleave', function () {
        card.classList.remove('tilting');
        card.style.transform = '';
      });
    }
  }

  var form = d.getElementById('demo-form');
  if (form) {
    var btn = form.querySelector('.submit');
    form.addEventListener('submit', function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        var bad = form.querySelector(':invalid');
        if (bad) { bad.focus(); bad.closest('.field').classList.add('bad'); }
        form.reportValidity();
        return;
      }
      btn.classList.add('busy');
      btn.setAttribute('aria-busy', 'true');
      setTimeout(function () { btn.disabled = true; }, 0);
    });
    form.querySelectorAll('input,textarea').forEach(function (f) {
      f.addEventListener('input', function () { var fl = f.closest('.field'); if (fl && f.checkValidity()) fl.classList.remove('bad'); });
    });
    w.addEventListener('pageshow', function () { btn.classList.remove('busy'); btn.disabled = false; btn.removeAttribute('aria-busy'); });
  }

  if (d.body.dataset.goto === 'demo' && demo) {
    setTimeout(function () {
      demo.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
      var firstBad = d.querySelector('.field.bad input, .field.bad textarea');
      if (firstBad) firstBad.focus({ preventScroll: true });
    }, 120);
  }
})();
</script>
<script src="https://axcore.org/wp-content/plugins/axcore-sales-bot/assets/axb-widget.js" data-axb-rest="https://axcore.org/wp-json/axcore-bot/v1/" data-axb-product="gymnast" data-axb-name="Gymnast assistant" defer></script>
</body>
</html>
