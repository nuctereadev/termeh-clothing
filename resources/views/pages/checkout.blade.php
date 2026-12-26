@extends('layouts.app')

@section('title', 'ثبت سفارش | '.setting('site_name'))

@section('content')
  <div class="page-head">
    <div class="crumbs"><a href="{{ route('home') }}">خانه</a> <span>/</span> <a href="{{ route('cart.index') }}">سبد خرید</a> <span>/</span> <span>ثبت سفارش</span></div>
    <h1>ثبت سفارش</h1>
  </div>

  @if ($errors->any())
    <div class="alert err"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
  @endif

  <div class="cart-grid">
    <form class="form-card" method="POST" action="{{ route('checkout.store') }}">
      @csrf
      <h2>اطلاعات گیرنده</h2>
      <div class="form-grid">
        <div class="field">
          <label for="customer_name">نام و نام خانوادگی</label>
          <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required>
        </div>
        <div class="field">
          <label for="phone">شماره تماس</label>
          <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required placeholder="۰۹۱۲ ـــ ـــ ـــ">
        </div>
        <div class="field">
          <label for="city">شهر</label>
          <input id="city" type="text" name="city" value="{{ old('city') }}" required>
        </div>
        <div class="field">
          <label for="postal_code">کد پستی (اختیاری)</label>
          <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code') }}">
        </div>
      </div>
      <div class="field">
        <label for="address">نشانی کامل</label>
        <textarea id="address" name="address" required>{{ old('address') }}</textarea>
      </div>
      <div class="field">
        <label for="note">توضیح سفارش (سایز، رنگ و ...)</label>
        <textarea id="note" name="note">{{ old('note') }}</textarea>
      </div>
      <button class="btn-solid" type="submit">ثبت سفارش</button>
    </form>

    <aside class="cart-summary">
      <h2>سفارش شما</h2>
      @foreach ($lines as $line)
        <div class="order-line"><span>{{ $line['product']->name }} × {{ fa_num($line['qty']) }}</span><b>{{ toman($line['total']) }}</b></div>
      @endforeach
      <div class="sum-row"><span>جمع کالاها</span><b>{{ toman($subtotal) }} تومان</b></div>
      <div class="sum-row"><span>ارسال</span><b>{{ $shipping === 0 ? 'رایگان' : toman($shipping).' تومان' }}</b></div>
      <div class="sum-total"><span>مبلغ نهایی</span><span>{{ toman($total) }} تومان</span></div>
      <div class="free-note">پرداخت این نسخه در محل یا هماهنگی تلفنی است؛ درگاه بانکی بعداً وصل می‌شود.</div>
    </aside>
  </div>
@endsection
