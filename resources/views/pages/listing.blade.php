@extends('layouts.app')

@section('title', $title.' | '.setting('site_name'))

@section('content')
  <div class="page-head">
    <div class="crumbs">
      @foreach ($crumbs as $crumb)
        @if (! empty($crumb['url']))
          <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a> <span>/</span>
        @else
          <span>{{ $crumb['label'] }}</span>
        @endif
      @endforeach
    </div>
    <h1>{{ $title }}</h1>
    @if (! empty($subtitle))<p class="sub">{{ $subtitle }}</p>@endif
  </div>

  @if ($products->count())
    @php($sort = request('sort', 'default'))
    <div class="sort-bar">
      <span>مرتب‌سازی:</span>
      @foreach (['default' => 'پیشنهاد ترمه', 'new' => 'جدیدترین', 'cheap' => 'ارزان‌ترین', 'expensive' => 'گران‌ترین', 'popular' => 'محبوب‌ترین'] as $key => $label)
        <a class="sort-chip {{ $sort === $key ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => $key === 'default' ? null : $key]) }}">{{ $label }}</a>
      @endforeach
    </div>
    <div class="listing">
      @foreach ($products as $product)
        <x-product-card :product="$product" />
      @endforeach
    </div>
  @else
    <div class="empty">
      <h2>محصولی پیدا نشد</h2>
      <p>عبارت دیگری امتحان کن یا یکی از دسته‌بندی‌ها را انتخاب کن.</p>
      <a class="btn-line" href="{{ route('home') }}">بازگشت به خانه</a>
    </div>
  @endif
@endsection
