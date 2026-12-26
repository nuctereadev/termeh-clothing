<section class="blk" id="categories">
  <div class="sec-head">
    <div class="sec-ic"><svg class="ic"><use href="#i-grid"/></svg></div>
    <div class="tt">
      <div class="over">خرید سریع · {{ fa_num($categories->count()) }} دسته</div>
      <h2>دسته‌های <em>پرطرفدار</em></h2>
      <p class="sub">سریع پیدا کن، راحت بخر؛ هر دسته با تعداد مدل‌های موجود.</p>
    </div>
    <a class="all-link" href="#categories">همه دسته‌بندی‌ها <svg class="ic" style="width:16px;height:16px"><use href="#i-chev-l"/></svg></a>
    <div class="rail-btns">
      <button data-rail="cat-rail" data-dir="1" aria-label="دسته‌های قبلی"><svg class="ic"><use href="#i-chev-r"/></svg></button>
      <button class="dark" data-rail="cat-rail" data-dir="-1" aria-label="دسته‌های بعدی"><svg class="ic"><use href="#i-chev-l"/></svg></button>
    </div>
  </div>
  <div class="rail" id="cat-rail">
    @foreach ($categories as $category)
      <a class="cat-card" href="{{ route('category', $category) }}">
        <span class="circle"><img src="{{ asset('images/'.$category->image) }}" alt="{{ $category->name }}">
        <span class="go"><svg class="ic"><use href="#i-chev-l"/></svg></span></span>
        <b>{{ $category->name }}</b><small>{{ fa_num($category->items_count) }} کالا</small>
      </a>
    @endforeach
  </div>
</section>
