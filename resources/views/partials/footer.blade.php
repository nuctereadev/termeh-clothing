<footer id="footer">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <div class="logo"><div class="fa">{{ setting('site_name') }}<i style="color:var(--red);font-style:normal">.</i></div>
          <div class="en" style="text-align:right">TERMEH</div></div>
        <p>{{ setting('footer_about') }}</p>
        <div class="socials">
          <a href="#footer" aria-label="اینستاگرام ترمه" data-toast="اینستاگرام ترمه"><svg class="ic"><use href="#i-spark"/></svg></a>
          <a href="#footer" aria-label="تلگرام ترمه" data-toast="تلگرام ترمه"><svg class="ic"><use href="#i-mail"/></svg></a>
          <a href="tel:+982191004500" aria-label="تماس با ترمه"><svg class="ic"><use href="#i-phone"/></svg></a>
        </div>
      </div>
      <div>
        <h4>خرید از ترمه</h4>
        <ul>
          <li><a href="{{ route('home') }}#women">پوشاک زنانه</a></li>
          <li><a href="{{ route('home') }}#new">پوشاک مردانه</a></li>
          <li><a href="{{ route('home') }}#kids">پوشاک بچگانه</a></li>
          <li><a href="{{ route('home') }}#amazing">تخفیف‌ها و حراج</a></li>
          <li><a href="{{ route('home') }}#categories">همه دسته‌بندی‌ها</a></li>
        </ul>
      </div>
      <div>
        <h4>خدمات مشتریان</h4>
        <ul>
          <li><a href="{{ route('order.track') }}">پیگیری سفارش</a></li>
          <li><a href="#footer" data-toast="شرایط تعویض سایز">تعویض و بازگشت</a></li>
          <li><a href="#footer" data-toast="راهنمای انتخاب سایز">راهنمای سایز</a></li>
          <li><a href="#footer" data-toast="پرسش‌های پرتکرار">پرسش‌های پرتکرار</a></li>
          <li><a href="#footer" data-toast="حریم خصوصی">حریم خصوصی</a></li>
        </ul>
      </div>
      <div>
        <h4>خبرنامه ترمه</h4>
        <p>از حراج‌ها و مدل‌های تازه زودتر از بقیه باخبر شوید؛ هفته‌ای یک ایمیل، بدون اسپم.</p>
        <form class="news" id="news-form" method="POST" action="{{ route('newsletter.store') }}">@csrf
          <input type="email" name="email" required placeholder="ایمیل شما" aria-label="ایمیل برای خبرنامه">
          <button type="submit">عضویت</button>
        </form>
        <ul class="contact" style="margin-top:14px">
          <li><svg class="ic" style="width:17px;height:17px"><use href="#i-phone"/></svg> {{ setting('phone') }} (هر روز ۹ تا ۲۱)</li>
          <li><svg class="ic" style="width:17px;height:17px"><use href="#i-mail"/></svg> {{ setting('email') }}</li>
          <li><svg class="ic" style="width:17px;height:17px"><use href="#i-pin"/></svg> {{ setting('address') }}</li>
        </ul>
      </div>
    </div>
    <div class="foot-bottom">
      <span>{{ setting('copyright') }}</span>
      <div class="pay"><span>نماد اعتماد الکترونیکی</span><span>درگاه پرداخت امن</span><span>پرداخت اقساطی</span></div>
    </div>
  </div>
</footer>
