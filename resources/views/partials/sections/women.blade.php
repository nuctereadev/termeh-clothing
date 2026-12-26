@php($womenBanners = $banners->get('women', collect()))
<section class="blk" id="women">
  <div class="sec-head">
    <div class="sec-ic"><svg class="ic"><use href="#i-spark"/></svg></div>
    <div class="tt">
      <div class="over">کالکشن بانوان · پاییز و زمستان</div>
      <h2>استایل <em>زنانه</em></h2>
      <p class="sub">انتخاب‌های تازه فصل برای خانم‌ها؛ از کت پشمی تا مانتوی کتان.</p>
    </div>
    <div class="tabs" data-tabs="women-rail">
      <button class="on" data-f="all">همه</button><button data-f="manto">مانتو و کت</button>
      <button data-f="shirt">پیراهن</button><button data-f="pants">شلوار</button>
    </div>
    <div class="rail-btns">
      <button data-rail="women-rail" data-dir="1" aria-label="محصول‌های قبلی"><svg class="ic"><use href="#i-chev-r"/></svg></button>
      <button class="dark" data-rail="women-rail" data-dir="-1" aria-label="محصول‌های بعدی"><svg class="ic"><use href="#i-chev-l"/></svg></button>
    </div>
  </div>
  <div class="rail" id="women-rail">
    @foreach ($women as $product)
      <x-product-card :product="$product" :filter="$product->tab" />
    @endforeach
  </div>
  <div class="cols2" style="margin-top:14px">
    @foreach ($womenBanners as $banner)
      <div class="col-banner">
        <img src="{{ asset('images/'.$banner->image) }}" alt="{{ $banner->title }}">
        <div class="shade"></div>
        <div class="in">
          <div class="en">{{ $banner->subtitle_en }}</div>
          <h3>{{ $banner->title }}</h3>
          <p>{{ $banner->text }}</p>
          <a class="more" href="{{ route('search') }}">مشاهده بیشتر <svg class="ic" style="width:16px;height:16px"><use href="#i-chev-l"/></svg></a>
        </div>
      </div>
    @endforeach
  </div>
</section>
