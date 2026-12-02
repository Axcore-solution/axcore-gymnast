<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title ?? 'Gymnast' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{
    --brand-50:#eef0ff; --brand-100:#e0e3fe; --brand-400:#7b78f5; --brand-500:#5a4ced; --brand-600:#4b3de0; --brand-700:#3d2fc4;
    --accent-100:#d1faf0; --accent-500:#22c3ab; --accent-700:#137e71;
    --ink-50:#f4f5f8; --ink-100:#e6e8ee; --ink-300:#a6adc0; --ink-500:#5b637a; --ink-700:#2b3147; --ink-900:#10131f;
    --surface:#ffffff; --surface-alt:#f7f7fb; --border:#e6e7ef; --border-strong:#d4d6e3;
    --danger:#dc2626; --danger-bg:#fef2f2;
  }
  *{box-sizing:border-box}
  body{margin:0; background:var(--surface-alt); color:var(--ink-900); font-family:"Inter",ui-sans-serif,system-ui,sans-serif; line-height:1.5;}
  h1,h2,h3,.display{font-family:"Space Grotesk",ui-sans-serif,system-ui,sans-serif; letter-spacing:-0.02em;}
  a{color:inherit; text-decoration:none}

  .topbar{background:#fff; border-bottom:1px solid var(--border); position:sticky; top:0; z-index:20;}
  .topbar-inner{max-width:1200px; margin:0 auto; padding:0 20px; height:64px; display:flex; align-items:center; justify-content:space-between;}
  .brand{display:flex; align-items:center; gap:8px; font-weight:700; font-size:16px;}
  .brand .g{width:26px; height:26px; border-radius:7px; background:linear-gradient(135deg, var(--brand-600), var(--accent-500));}
  .main-nav{display:flex; gap:4px; flex-wrap:wrap}
  .main-nav a{padding:9px 12px; border-radius:9px; font-size:14px; font-weight:600; color:var(--ink-500);}
  .main-nav a.active, .main-nav a:hover{background:var(--ink-50); color:var(--ink-900)}
  .topbar-right{display:flex; align-items:center; gap:10px}
  .btn{display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:9px 14px; border-radius:10px; font-weight:600; font-size:14px; border:1px solid transparent; cursor:pointer;}
  .btn-primary{background:var(--brand-600); color:#fff;}
  .btn-primary:hover{background:var(--brand-700)}
  .btn-ghost{background:transparent; color:var(--ink-700); border-color:var(--border-strong);}
  .btn-ghost:hover{background:var(--ink-50)}
  .btn-danger{background:transparent; color:#b91c1c; border-color:#fecaca;}

  .wrap{max-width:1200px; margin:0 auto; padding:28px 20px 60px;}
  .page-head{display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:22px; flex-wrap:wrap;}
  .page-head h1{font-size:24px; margin:0;}

  .card{background:#fff; border:1px solid var(--border); border-radius:16px; padding:22px;}
  .stat-grid{display:grid; grid-template-columns:repeat(auto-fit, minmax(180px,1fr)); gap:14px; margin-bottom:24px;}
  .stat-tile{background:#fff; border:1px solid var(--border); border-radius:14px; padding:16px;}
  .stat-tile .lbl{font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.04em; color:var(--ink-500);}
  .stat-tile .val{font-family:"Space Grotesk"; font-size:26px; font-weight:700; margin-top:6px;}
  .stat-tile.warn .val{color:#b45309}
  .stat-tile.danger .val{color:#b91c1c}

  table{width:100%; border-collapse:collapse; font-size:14px;}
  th, td{text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);}
  th{font-size:12px; text-transform:uppercase; letter-spacing:.03em; color:var(--ink-500); font-weight:700;}
  tr:hover td{background:var(--ink-50)}

  label{display:block; font-size:12px; font-weight:700; color:var(--ink-700); margin:12px 0 5px;}
  input, select, textarea{width:100%; box-sizing:border-box; padding:10px 12px; border-radius:10px; border:1px solid var(--border-strong); font-size:14px; font-family:inherit; background:var(--surface-alt);}
  input:focus, select:focus, textarea:focus{outline:2px solid var(--brand-400); outline-offset:1px; background:#fff;}
  .err{color:#c23b3b; font-size:12px; margin-top:4px;}
  .form-row{display:grid; grid-template-columns:repeat(auto-fit, minmax(220px,1fr)); gap:0 16px;}
  .alert{padding:12px 14px; border-radius:10px; font-size:13px; font-weight:600; margin-bottom:16px;}
  .alert-success{background:var(--accent-100); color:var(--accent-700);}
  .alert-danger{background:var(--danger-bg); color:var(--danger);}
  .badge{display:inline-block; padding:3px 9px; border-radius:999px; font-size:11px; font-weight:700;}
  .badge-ok{background:var(--accent-100); color:var(--accent-700);}
  .badge-warn{background:#fef3c7; color:#92400e;}
  .badge-danger{background:var(--danger-bg); color:var(--danger);}

  @media (max-width:760px){
    .main-nav{display:none}
    .wrap{padding:18px 14px 50px}
  }
</style>
@stack('styles')
</head>
<body>
<header class="topbar">
  <div class="topbar-inner">
    <a href="{{ route('dashboard') }}" class="brand"><span class="g"></span> Gymnast</a>
    <nav class="main-nav">
      <a href="{{ route('dashboard') }}">Dashboard</a>
      <a href="{{ route('members.index') }}">Members</a>
      <a href="{{ route('packages.index') }}">Packages</a>
      <a href="{{ route('instructors.index') }}">Instructors</a>
      <a href="{{ route('accounting.index') }}">Accounting</a>
      <a href="{{ route('defaulters.index') }}">Defaulters</a>
      <a href="{{ route('settings.edit') }}">Settings</a>
      <a href="{{ route('billing.index') }}">Billing</a>
    </nav>
    <div class="topbar-right">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-ghost">Log out</button>
      </form>
    </div>
  </div>
</header>
<main class="wrap">
  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif
  @yield('content')
</main>
</body>
</html>
