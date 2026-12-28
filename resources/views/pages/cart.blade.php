@extends('layouts.app')

@section('title', 'سبد خرید | '.setting('site_name'))

@section('content')
  <div class="page-head">
    <div class="crumbs"><a href="{{ route('home') }}">خانه</a> <span>/</span> <span>سبد خرید</span></div>
    <h1>سبد خرید</h1>
  </div>

  @if (session('status'))
    <div class="alert ok">{{ session('status') }}</div>
  @endif

  @if (count($lines) === 0)
    <div class="empty">
      <h2>سبد خرید خالی است</h2>
      <p>از ویترین ترمه لباس انتخاب کن و به سبد اضافه کن.</p>
      <a class="btn-line" href="{{ route('home') }}">رفتن به فروشگاه</a>
    </div>
  @else
    <div class="cart-grid">
      <div class="cart-list">
        @foreach ($lines as $line)
          <div class="cart-row">
            <a href="{{ route('product', $line['product']) }}"><img src="{{ asset('images/'.($line['product']->image ?: 'p-trench.jpg')) }}" alt="{{ $line['product']->name }}"></a>
            <div>
              <h3><a href="{{ route('product', $line['product']) }}">{{ $line['product']->name }}</a></h3>
              <div class="muted">{{ $line['product']->group_label }}</div>
              <form class="qty" method="POST" action="{{ route('cart.update', $line['product']) }}">
                @csrf
                <button type="submit" name="qty" value="{{ max(1, $line['qty'] - 1) }}" aria-label="کاهش تعداد">−</button>
                <span class="qty-val">{{ fa_num($line['qty']) }}</span>
                <button type="submit" name="qty" value="{{ min(20, $line['qty'] + 1) }}" aria-label="افزایش تعداد">+</button>
              </form>
              <form method="POST" action="{{ route('cart.remove', $line['product']) }}">
                @csrf @method('DELETE')
                <button class="line-danger" type="submit">حذف از سبد</button>
              </form>
            </div>
            <div class="price">{{ toman($line['total']) }} <small>تومان</small></div>
          </div>
        @endforeach
      </div>

      <aside class="cart-summary">
        <h2>خلاصه سفارش</h2>
        <div class="sum-row"><span>جمع کالاها</span><b>{{ toman($subtotal) }} تومان</b></div>
        <div class="sum-row"><span>هزینه ارسال</span><b>{{ $shipping === 0 ? 'رایگان' : toman($shipping).' تومان' }}</b></div>
        <div class="sum-total"><span>مبلغ قابل پرداخت</span><span>{{ toman($total) }} تومان</span></div>
        <a class="btn-solid full" href="{{ route('checkout') }}">ادامه و ثبت سفارش</a>
        @php($progress = $freeFrom > 0 ? min(100, (int) round($subtotal / $freeFrom * 100)) : 100)
        <div class="free-bar">
          <div class="free-bar-track"><span style="width:{{ $progress }}%"></span></div>
          @if ($remaining > 0)
            <p>{{ toman($remaining) }} تومان دیگر تا <b>ارسال رایگان</b></p>
          @else
            <p>🎉 ارسال رایگان برای سفارش شما فعال شد</p>
          @endif
          <small>ارسال رایگان برای خرید بالای {{ toman($freeFrom) }} تومان</small>
        </div>
      </aside>
    </div>
  @endif
@endsection
