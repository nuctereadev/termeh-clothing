<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'پنل مدیریت') | {{ setting('site_name') }}</title>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800;900&display=swap" rel="stylesheet">
<style>
:root{--pink:#e4022d;--pink2:#e4022d;--deep:#b0001f;--wine:#6d0a18;--ink:#231016;--muted:#8a6b72;--line:#f6d9dd;--light:#fff0f2;--bg:#fdf7f8}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:Vazirmatn,Tahoma,sans-serif;font-size:15px;line-height:1.85}
a{color:inherit;text-decoration:none}
header.top{background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:20}
header.top .in{max-width:1240px;margin:0 auto;padding:12px 18px;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.brand{font-weight:900;display:flex;align-items:center;gap:8px}
.brand .mark{width:32px;height:32px;border-radius:50%;background:var(--pink2);color:#fff;display:grid;place-items:center}
nav.topnav{display:flex;gap:3px;flex-wrap:wrap;margin-inline-start:auto;align-items:center}
nav.topnav a{padding:7px 11px;border-radius:999px;font-weight:700;font-size:13.5px}
nav.topnav a:hover,nav.topnav a.on{background:var(--light);color:var(--deep)}
main{max-width:1240px;margin:0 auto;padding:22px 18px 60px}
h1{font-size:22px;margin:0 0 16px;font-weight:900}
h2{font-size:17px;margin:0 0 12px;font-weight:900}
.card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:20px}
.grid{display:grid;gap:16px}
.cols-2{grid-template-columns:repeat(auto-fit,minmax(240px,1fr))}
.cols-4{grid-template-columns:repeat(auto-fit,minmax(190px,1fr))}
table{width:100%;border-collapse:collapse;background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden}
th,td{text-align:right;padding:11px 12px;border-bottom:1px solid var(--line);font-size:13.5px;vertical-align:middle}
th{background:var(--light);font-weight:800;color:var(--wine)}
tr:last-child td{border-bottom:0}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:40px;padding:6px 16px;border-radius:999px;border:1px solid var(--line);background:#fff;font-weight:700;font-size:13.5px;cursor:pointer;font-family:inherit}
.btn:hover{border-color:var(--pink)}
.btn-primary{background:var(--pink2);border-color:var(--pink2);color:#fff}
.btn-primary:hover{background:var(--deep)}
.btn-danger{color:#b3261e;border-color:#f3cdc9}
.btn-sm{min-height:32px;padding:2px 12px;font-size:12.5px}
label{display:block;font-weight:700;font-size:13px;margin-bottom:6px}
input[type=text],input[type=email],input[type=password],input[type=number],input[type=file],textarea,select{width:100%;padding:9px 12px;border:1px solid #eccfdb;border-radius:12px;font:inherit;background:#fff}
textarea{min-height:96px;resize:vertical}
.field{margin-bottom:14px}
.actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;align-items:center}
.status{background:var(--light);border:1px solid #f4c9dc;color:var(--deep);padding:9px 13px;border-radius:12px;margin-bottom:16px;font-weight:700}
.errors{background:#fdecea;border:1px solid #f6cfcb;color:#a0231c;padding:10px 14px;border-radius:12px;margin-bottom:16px}
.errors ul{margin:0;padding-inline-start:18px}
.muted{color:var(--muted);font-size:12.5px}
.pill{display:inline-block;padding:2px 9px;border-radius:20px;font-size:11.5px;font-weight:800;background:var(--light);color:var(--deep)}
.pill.pending{background:#fff5e0;color:#8a5a00}
.pill.paid{background:#e8f6ff;color:#005a8a}
.pill.sent{background:#efe9ff;color:#4a2a8a}
.pill.done{background:#e8f7ec;color:#1e6b31}
.pill.canceled{background:#fdecea;color:#a0231c}
.pager{display:flex;gap:6px;justify-content:center;margin-top:18px;font-size:13px;flex-wrap:wrap}
.pager a,.pager span{padding:5px 10px;border:1px solid var(--line);border-radius:999px;background:#fff}
.stat b{font-size:24px;display:block;font-weight:900}
.login{max-width:380px;margin:8vh auto;background:#fff;border:1px solid var(--line);border-radius:22px;padding:26px}
.check{display:flex;align-items:center;gap:8px;font-weight:600}
.check input{width:auto}
.thumb{width:44px;height:44px;object-fit:contain;background:var(--light);border-radius:10px}
</style>
</head>
<body>
@auth
<header class="top">
  <div class="in">
    <a class="brand" href="{{ route('admin.dashboard') }}"><span class="mark">ت</span> {{ setting('site_name') }} — پنل مدیریت</a>
    <nav class="topnav">
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">داشبورد</a>
      <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'on' : '' }}">سفارش‌ها</a>
      @foreach (config('admin.resources') as $key => $res)
        <a href="{{ route('admin.resources.index', $key) }}" class="{{ request()->is('admin/content/'.$key.'*') ? 'on' : '' }}">{{ $res['label'] }}</a>
      @endforeach
      <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'on' : '' }}">تنظیمات</a>
      <a href="{{ route('home') }}" target="_blank">فروشگاه</a>
      <form method="POST" action="{{ route('admin.logout') }}" style="display:inline">@csrf
        <button class="btn btn-sm" type="submit">خروج</button>
      </form>
    </nav>
  </div>
</header>
@endauth

<main>
  @if (session('status'))
    <div class="status">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
  @endif

  @yield('content')
</main>
</body>
</html>
