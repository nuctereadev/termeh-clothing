@php($cartSummary = \App\Support\Cart::summary())
<header class="main">
  <div class="wrap">
    <div class="head">
      <a class="logo" href="{{ route('home') }}" aria-label="فروشگاه پوشاک ترمه">
        <div class="fa">{{ setting('site_name') }}<i>.</i></div>
        <div class="en">TERMEH</div>
        <div class="sub">{{ setting('site_sub') }}</div>
      </a>
      <form class="search" role="search" method="GET" action="{{ route('search') }}">
        <svg class="ic"><use href="#i-search"/></svg>
        <input id="search-input" name="q" value="{{ request('q') }}" type="search" placeholder="دنبال چه لباسی هستی؟" aria-label="جست‌وجوی محصول">
      </form>
      <button class="catbtn" data-scroll="#categories" aria-label="دسته‌بندی‌ها"><svg class="ic"><use href="#i-grid"/></svg><span class="catlbl">دسته‌بندی‌ها</span>
        <svg class="ic catchev" style="width:16px;height:16px"><use href="#i-chev-d"/></svg></button>
      <div class="hact">
        <a class="hbtn" href="{{ route('admin.login') }}"><svg class="ic"><use href="#i-user"/></svg><span class="lbl">ورود | ثبت‌نام</span></a>
        <button class="hbtn" id="fav-btn" aria-label="علاقه‌مندی‌ها"><svg class="ic"><use href="#i-heart"/></svg>
          <span class="badge" id="fav-count" hidden>۰</span></button>
        <a class="hbtn" id="cart-btn" href="{{ route('cart.index') }}" aria-label="سبد خرید"><svg class="ic"><use href="#i-bag"/></svg>
          <span class="badge" id="cart-count">{{ fa_num($cartSummary['lines'] ? \App\Support\Cart::count() : 0) }}</span>
          <span class="cartbox"><small>سبد خرید</small><b id="cart-total">{{ toman($cartSummary['total']) }} تومان</b></span></a>
      </div>
    </div>

    <nav class="menu" aria-label="منوی اصلی">
      <a href="{{ route('home') }}" class="active"><svg class="ic" style="width:17px;height:17px"><use href="#i-home"/></svg> خانه</a>
      <a href="{{ route('home') }}#women">زنانه <svg class="ic" style="width:14px;height:14px"><use href="#i-chev-d"/></svg></a>
      <a href="{{ route('home') }}#new">مردانه <svg class="ic" style="width:14px;height:14px"><use href="#i-chev-d"/></svg></a>
      <a href="{{ route('home') }}#kids">بچگانه <svg class="ic" style="width:14px;height:14px"><use href="#i-chev-d"/></svg></a>
      <a href="{{ route('home') }}#new"><svg class="ic" style="width:16px;height:16px"><use href="#i-spark"/></svg> تازه‌رسیده‌ها</a>
      <a href="{{ route('home') }}#amazing">پرفروش‌ها</a>
      <a href="{{ route('home') }}#amazing">تخفیف‌ها <span class="tag">٪۴۰</span></a>
      <span class="sp"></span>
      <a class="phone" href="tel:+982191004500"><svg class="ic" style="width:17px;height:17px"><use href="#i-phone"/></svg>
        <span><small>پشتیبانی هر روز ۹ تا ۲۱</small>{{ setting('phone') }}</span></a>
      <a class="track" href="{{ route('order.track') }}">پیگیری سفارش</a>
    </nav>
  </div>
</header>
