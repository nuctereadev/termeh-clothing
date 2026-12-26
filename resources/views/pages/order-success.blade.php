@extends('layouts.app')

@section('title', 'سفارش ثبت شد | '.setting('site_name'))

@section('content')
  <div class="success">
    <div class="tick">✓</div>
    <h1>سفارش شما ثبت شد</h1>
    <p class="muted">همکاران ترمه برای تأیید سفارش با شما تماس می‌گیرند.</p>
    <div class="num">{{ $order->number }}</div>

    <div class="order-box">
      <div class="order-line"><span>نام گیرنده</span><b>{{ $order->customer_name }}</b></div>
      <div class="order-line"><span>شماره تماس</span><b dir="ltr">{{ $order->phone }}</b></div>
      <div class="order-line"><span>نشانی</span><b>{{ $order->city }}، {{ $order->address }}</b></div>
      @foreach ($order->items as $item)
        <div class="order-line"><span>{{ $item->name }} × {{ fa_num($item->qty) }}</span><b>{{ toman($item->total) }} تومان</b></div>
      @endforeach
      <div class="order-line"><span>ارسال</span><b>{{ $order->shipping === 0 ? 'رایگان' : toman($order->shipping).' تومان' }}</b></div>
      <div class="order-line"><span>مبلغ نهایی</span><b>{{ toman($order->total) }} تومان</b></div>
      <div class="order-line"><span>وضعیت</span><b>{{ $order->status_label }}</b></div>
    </div>

    <div class="actions-center">
      <a class="btn-solid" href="{{ route('home') }}">ادامه خرید</a>
      <a class="btn-line" href="{{ route('order.track') }}">پیگیری سفارش</a>
    </div>
  </div>
@endsection
