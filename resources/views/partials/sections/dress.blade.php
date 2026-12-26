@php($dressBanners = $banners->get('dress', collect()))
<section class="blk" aria-label="کالکشن پیراهن‌ها">
  <div class="cols2">
    @foreach ($dressBanners as $banner)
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
