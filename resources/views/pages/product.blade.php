@extends('layouts.app')

@section('title', $product->name.' | '.setting('site_name'))
@section('description', $product->description ?: $product->name)

@section('content')
  <div class="crumbs" style="margin-top:16px">
    @foreach ($crumbs as $crumb)
      @if (! empty($crumb['url']))
        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a> <span>/</span>
      @else
        <span>{{ $crumb['label'] }}</span>
      @endif
    @endforeach
  </div>

  <div class="pd">
    <div class="pd-img">
      <img src="{{ asset('images/'.($product->image ?: 'p-trench.jpg')) }}" alt="{{ $product->name }}">
    </div>
    <div class="pd-info">
      <span class="cat">{{ $product->group_label }}</span>
      <h1>{{ $product->name }}</h1>
      <div class="pd-rate">
        <svg class="ic" style="width:15px;height:15px;fill:currentColor;color:var(--gold)"><use href="#i-star"/></svg>
        {{ $product->rating }} <small>({{ fa_num($product->votes) }} نظر)</small>
        <span class="sep">·</span> کد کالا: {{ fa_num($product->id) }}
      </div>
      <p class="desc">{{ $product->description ?: 'پارچه‌ی باکیفیت، دوخت تمیز و سایزبندی کامل؛ ارسال سریع به سراسر کشور.' }}</p>

      <div class="pd-price">
        <b>{{ toman($product->price) }} <small>تومان</small></b>
        @if ($product->old_price)
          <s>{{ toman($product->old_price) }}</s>
          <span class="off">{{ fa_num($product->discount) }}٪</span>
        @endif
      </div>

      @if ($product->colors)
        <div class="pd-colors">
          <small>رنگ‌ها:</small>
          @foreach ($product->colors as $color)
            <i style="background:{{ $color }}"></i>
          @endforeach
        </div>
      @endif

      <div class="pd-meta">
        <span>دسته: <b>{{ $product->category?->name }}</b></span>
        <span>موجودی: <b>{{ $product->stock > 0 ? 'موجود' : 'ناموجود' }}</b></span>
        <span>تعویض سایز تا ۷ روز</span>
      </div>

      <div class="pd-actions">
        <div class="qty-pick">
          <button type="button" class="qstep" data-step="-1" aria-label="کاهش تعداد">−</button>
          <input id="pdQty" type="number" name="qty" value="1" min="1" max="{{ max(1, min(20, $product->stock)) }}" aria-label="تعداد">
          <button type="button" class="qstep" data-step="1" aria-label="افزایش تعداد">+</button>
        </div>
        <button class="btn-solid add" data-url="{{ route('cart.add', $product) }}" data-name="{{ $product->name }}" data-qty="pdQty" @disabled($product->stock < 1)>افزودن به سبد خرید</button>
        <button type="button" class="pd-fav fav" data-id="{{ $product->id }}" aria-label="افزودن به علاقه‌مندی‌ها" title="افزودن به علاقه‌مندی‌ها">♡</button>
        <a class="btn-line" href="{{ $product->category ? route('category', $product->category) : route('home') }}">محصولات مشابه</a>
      </div>
      <ul class="trust-row">
        <li><b>✓</b><span>ضمانت اصالت و کیفیت پارچه</span></li>
        <li><b>▶</b><span>ارسال سریع به سراسر کشور</span></li>
        <li><b>↺</b><span>تعویض سایز تا ۷ روز</span></li>
      </ul>
      <div class="pd-note">ارسال رایگان برای خرید بالای {{ toman(\App\Support\Cart::FREE_SHIPPING_FROM) }} تومان · پرداخت در محل</div>
    </div>
  </div>

  @if ($related->count())
    <div class="pd-related">
      <h2>محصولات مرتبط</h2>
      <div class="listing">
        @foreach ($related as $item)
          <x-product-card :product="$item" />
        @endforeach
      </div>
    </div>
  @endif
@endsection
