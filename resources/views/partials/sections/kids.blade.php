<section class="blk" id="kids">
  <div class="sec-head">
    <div class="sec-ic"><svg class="ic"><use href="#i-spark"/></svg></div>
    <div class="tt">
      <div class="over">کالکشن کودکان · {{ fa_num($kids->count()) }} مدل</div>
      <h2>استایل <em>بچگانه</em></h2>
      <p class="sub">راحت، رنگی و شاد برای بچه‌ها؛ پارچه‌های نرم و بدون حساسیت.</p>
    </div>
    <div class="tabs" data-tabs="kids-rail">
      <button class="on" data-f="all">همه</button><button data-f="girl">دخترانه</button>
      <button data-f="boy">پسرانه</button><button data-f="baby">نوزاد</button>
    </div>
    <div class="rail-btns">
      <button data-rail="kids-rail" data-dir="1" aria-label="محصول‌های قبلی"><svg class="ic"><use href="#i-chev-r"/></svg></button>
      <button class="dark" data-rail="kids-rail" data-dir="-1" aria-label="محصول‌های بعدی"><svg class="ic"><use href="#i-chev-l"/></svg></button>
    </div>
  </div>
  <div class="rail" id="kids-rail">
    @foreach ($kids as $product)
      <x-product-card :product="$product" :filter="$product->tab" />
    @endforeach
  </div>
</section>
