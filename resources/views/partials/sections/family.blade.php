<div class="family">
  <img src="{{ asset('images/family.webp') }}" alt="پدر و پسر با بافت کرم ست روی پس‌زمینه آبی">
  <div class="txt">
    <div class="en">Family Match Collection</div>
    <h2>{{ setting('family_title') }}</h2>
    <p>{{ setting('family_text') }}</p>
    <div class="codebox">
      <div><small>کد تخفیف خرید ست</small><b>{{ setting('family_code') }}</b></div>
      <div class="off">{{ setting('family_off') }}</div>
    </div>
    <br>
    <a class="btn" href="{{ route('search') }}">مشاهده ست‌ها <span class="arr"><svg class="ic" style="width:16px;height:16px"><use href="#i-chev-l"/></svg></span></a>
  </div>
</div>
