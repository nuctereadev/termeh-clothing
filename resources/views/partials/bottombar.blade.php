@php($cartCount = \App\Support\Cart::count())
<nav class="bottombar" aria-label="ناوبری موبایل">
  <a href="{{ route('home') }}" class="on"><svg class="ic"><use href="#i-home"/></svg>خانه</a>
  <a href="{{ route('home') }}#categories"><svg class="ic"><use href="#i-grid"/></svg>دسته‌بندی</a>
  <a href="{{ route('cart.index') }}" id="bottom-cart"><svg class="ic"><use href="#i-bag"/></svg>سبد خرید
    <span class="badge" id="bottom-cart-count">{{ fa_num($cartCount) }}</span></a>
  <a href="{{ route('admin.login') }}"><svg class="ic"><use href="#i-user"/></svg>حساب من</a>
</nav>
