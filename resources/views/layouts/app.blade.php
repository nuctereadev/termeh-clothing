<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" href="data:,">
<title>@yield('title', setting('site_name').' | فروشگاه پوشاک زنانه، مردانه و بچگانه')</title>
<meta name="description" content="@yield('description', 'فروشگاه پوشاک ترمه؛ لباس زنانه، مردانه و بچگانه با ارسال سریع به سراسر کشور.')">
<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>

@include('partials.sprite')
@include('partials.topbar')
@include('partials.header')

<main class="wrap">
@yield('content')
</main>

@include('partials.footer')
@include('partials.bottombar')
@include('partials.toast')

<script>
window.TERMEH = {
  cartCount: {{ \App\Support\Cart::count() }},
  cartTotal: "{{ toman(\App\Support\Cart::summary()['total']) }}",
  urls: { cart: "{{ route('cart.index') }}", search: "{{ route('search') }}" }
};
</script>
<script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
