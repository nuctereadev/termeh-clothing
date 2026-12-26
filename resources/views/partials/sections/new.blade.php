<section class="blk" id="new">
  <div class="sec-head">
    <div class="sec-ic"><svg class="ic"><use href="#i-spark"/></svg></div>
    <div class="tt">
      <div class="over">تازه‌رسیده‌ها · {{ fa_num($fresh->count()) }} مدل جدید</div>
      <h2>همین حالا <em>رسید</em></h2>
      <p class="sub">جدیدترین مدل‌های این هفته را در ترمه ببینید؛ موجودی هر مدل محدود است.</p>
    </div>
    <div class="tabs" data-tabs="new-rail">
      <button class="on" data-f="all">همه</button><button data-f="women">زنانه</button>
      <button data-f="men">مردانه</button><button data-f="kids">بچگانه</button>
    </div>
    <div class="rail-btns">
      <button data-rail="new-rail" data-dir="1" aria-label="محصول‌های قبلی"><svg class="ic"><use href="#i-chev-r"/></svg></button>
      <button class="dark" data-rail="new-rail" data-dir="-1" aria-label="محصول‌های بعدی"><svg class="ic"><use href="#i-chev-l"/></svg></button>
    </div>
  </div>
  <div class="rail" id="new-rail">
    @foreach ($fresh as $product)
      <x-product-card :product="$product" :filter="$product->audience" />
    @endforeach
  </div>
</section>
