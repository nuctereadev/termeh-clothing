@props(['product', 'filter' => null])

<article class="pcard" data-cat="{{ $filter ?? $product->tab }}" data-name="{{ $product->name }}">
  <div class="ph">
    <a href="{{ route('product', $product) }}"><img src="{{ asset('images/'.($product->image ?: 'p-trench.jpg')) }}" alt="{{ $product->name }}" loading="lazy"></a>
    @if ($product->discount)
      <span class="flag off">{{ fa_num($product->discount) }}٪ تخفیف</span>
    @elseif ($product->is_new)
      <span class="flag new">جدید</span>
    @endif
    <span class="rate"><svg class="ic" style="width:14px;height:14px;fill:currentColor"><use href="#i-star"/></svg>{{ $product->rating }} <small>({{ fa_num($product->votes) }})</small></span>
    <button class="fav" data-id="{{ $product->id }}" aria-label="افزودن {{ $product->name }} به علاقه‌مندی‌ها"><svg class="ic"><use href="#i-heart"/></svg></button>
    <span class="colors">
      @foreach (array_slice($product->colors ?? [], 0, 3) as $color)
        <i style="background:{{ $color }}"></i>
      @endforeach
      <span>+{{ fa_num(count($product->colors ?? [])) }}</span>
    </span>
  </div>
  <div class="bd">
    <span class="cat">{{ $product->group_label }}</span>
    <h3><a href="{{ route('product', $product) }}">{{ $product->name }}</a></h3>
    <div class="old">{{ $product->old_price ? toman($product->old_price).' تومان' : '' }}</div>
    <div class="row">
      <span class="price">{{ toman($product->price) }} <small>تومان</small></span>
      <button class="add" data-url="{{ route('cart.add', $product) }}" data-name="{{ $product->name }}" aria-label="افزودن {{ $product->name }} به سبد خرید"><svg class="ic"><use href="#i-bag"/></svg></button>
    </div>
  </div>
</article>
