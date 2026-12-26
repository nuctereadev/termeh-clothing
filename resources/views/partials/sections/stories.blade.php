<div class="stories" id="stories" aria-label="دسته‌های سریع">
  @foreach ($stories as $story)
    <a class="story" href="{{ route('home') }}#categories">
      <span class="ring"><img src="{{ asset('images/'.$story->image) }}" alt="{{ $story->title }}"></span>
      <span>{{ $story->title }}</span>
      @if ($story->badge)<span class="new">{{ $story->badge }}</span>@endif
    </a>
  @endforeach
  <a class="story" href="{{ route('home') }}#amazing">
    <span class="ring sale"><svg class="ic"><use href="#i-spark"/></svg></span><span>تخفیف‌ها</span>
  </a>
</div>
