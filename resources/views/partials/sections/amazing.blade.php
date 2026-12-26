<section class="blk" id="amazing">
  <div class="amazing">
    <div class="offer-card">
      <div class="when">{{ setting('offer_note') }}</div>
      <h2>پیشنهاد</h2>
      <div class="pill">شگفت‌انگیز</div>
      <div class="pct">%<small>تا</small>۴۰</div>
      <div class="big-cd" aria-label="شمارش معکوس پیشنهاد شگفت‌انگیز">
        <div><b id="am-d">۰۰</b><span>روز</span></div>
        <div><b id="am-h">۰۸</b><span>ساعت</span></div>
        <div><b id="am-m">۱۴</b><span>دقیقه</span></div>
        <div><b id="am-s">۳۲</b><span>ثانیه</span></div>
      </div>
      <a class="all" href="{{ route('search') }}">مشاهده همه تخفیف‌ها <svg class="ic" style="width:16px;height:16px"><use href="#i-chev-l"/></svg></a>
    </div>
    <div class="rail" id="amazing-rail">
      @foreach ($amazing as $product)
        <x-product-card :product="$product" />
      @endforeach
    </div>
  </div>
</section>
