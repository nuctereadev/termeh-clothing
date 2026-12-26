<div class="hero">
  <img src="{{ asset('images/hero.webp') }}" alt="زن و مرد با پالتو و ژاکت پاییزی در پس‌زمینه سبز">
  <div class="txt">
    <div class="kicker">{{ setting('hero_kicker') }}</div>
    <h1>{!! setting('hero_title') !!}</h1>
    <p>{{ setting('hero_lead') }}</p>
    <a class="btn" href="#new">{{ setting('hero_cta') }} <span class="arr"><svg class="ic" style="width:16px;height:16px"><use href="#i-chev-l"/></svg></span></a>
    <div class="slide-no"><span>01 / 04</span><span class="bar"><i></i></span></div>
  </div>
  <div class="float-card">
    <img src="{{ asset('images/float-coat.webp') }}" alt="{{ setting('float_name') }}">
    <div><small>{{ setting('float_label') }}</small><b>{{ setting('float_name') }}</b><span class="pr">{{ setting('float_price') }}</span></div>
  </div>
  <button class="navbtn prev" aria-label="اسلاید قبلی" data-toast="اسلاید قبلی"><svg class="ic"><use href="#i-chev-r"/></svg></button>
  <button class="navbtn next" aria-label="اسلاید بعدی" data-toast="اسلاید بعدی"><svg class="ic"><use href="#i-chev-l"/></svg></button>
</div>
