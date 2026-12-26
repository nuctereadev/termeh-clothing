# ترمه (Termeh) — فروشگاه اینترنتی پوشاک زنانه، مردانه و بچگانه

[![Live Demo](https://img.shields.io/badge/Live%20Demo-termehclothing.dequa.ir-e4022d?style=for-the-badge)](https://termehclothing.dequa.ir/)

**پیش‌نمایش زنده (Live Demo):** [https://termehclothing.dequa.ir/](https://termehclothing.dequa.ir/)

یک فروشگاه اینترنتی کامل و داینامیک (راست‌به‌چپ فارسی) برای پوشاک **ترمه**، پیاده‌سازی‌شده با **Laravel 13** و **SQLite** همراه با سبد خرید، ثبت سفارش، پیگیری سفارش و پنل مدیریت.

## امکانات

### فروشگاه (Storefront)
- **صفحه اصلی داینامیک**: نوار تخفیف با شمارش‌معکوس، استوری‌ها، بخش هیرو، دسته‌بندی‌های پرطرفدار، پیشنهاد شگفت‌انگیز، تازه‌رسیده‌ها، کالکشن زنانه (با تب‌های فیلتر مانتو و کت / پیراهن / شلوار)، کالکشن بچگانه، بنرهای کالکشن و ست خانوادگی
- **صفحات داخلی کامل**: صفحات دسته‌بندی (`/category/{id}`)، جست‌وجو (`/search`)، صفحه جزئیات محصول (`/product/{id}`) با رنگ‌ها و محصولات مرتبط
- **سبد خرید و ثبت سفارش**: سبد خرید مبتنی بر Session (`App\Support\Cart`) با محاسبه خودکار هزینه ارسال و ارسال رایگان بالای ۲٬۵۰۰٬۰۰۰ تومان، فرم ثبت سفارش و صفحه تایید سفارش با شماره پیگیری `TM-...`
- **پیگیری سفارش**: صفحه `/track` با پشتیبانی از جست‌وجوی شماره سفارش و شماره تماس (با ارقام فارسی و انگلیسی)
- **خبرنامه**: عضویت در خبرنامه با ذخیره ایمیل در دیتابیس

### پنل مدیریت (`/admin`)
- داشبورد آمار سفارش‌ها، فروش، محصولات و اعضای خبرنامه
- مدیریت کامل سفارش‌ها (فیلتر وضعیت، مشاهده اقلام سفارش، تغییر وضعیت و حذف)
- مدیریت داینامیک منابع: **محصولات**، **دسته‌بندی‌ها**، **استوری‌ها** و **بنرهای کالکشن** همراه با آپلود تصویر
- تنظیمات عمومی فروشگاه، بخش هیرو و ست خانوادگی (`/admin/settings`)

---

## راه‌اندازی سریع (Local Setup)

```bash
git clone https://github.com/nuctereadev/termeh-clothing.git
cd termeh-clothing

composer install
cp .env.example .env
php artisan key:generate

# ساخت فایل دیتابیس SQLite (در ویندوز می‌توانید فایل خالی database/database.sqlite بسازید)
touch database/database.sqlite

php artisan migrate --seed
php artisan serve
```

اجرای تست‌ها:

```bash
php artisan test
```

### حساب ادمین (پس از تنظیم محیط)
برای ایجاد حساب مدیریت هنگام Seed، حتماً در فایل `.env` (یا در Environment Variables روی Vercel) متغیرهای `ADMIN_EMAIL` و یک رمز عبور قوی حداقل ۱۲ کاراکتری در `ADMIN_PASSWORD` تنظیم کنید؛ سیدر به‌صورت عمدی هیچ رمز پیش‌فرض ناامنی نمی‌سازد.

- **آدرس ورود:** `/admin/login`
- **ایمیل نمونه:** `admin@termeh.shop` (`ADMIN_EMAIL`)
- **رمز عبور:** مقدار `ADMIN_PASSWORD` (حداقل ۱۲ کاراکتر)

---

## دیپلوی نسخه دمو روی Vercel

این پروژه برای اجرای Serverless روی Vercel با ران تایم `vercel-php@0.9.0` و دیتابیس SQLite موقت در `/tmp` آماده شده است:

- فایل‌های [vercel.json](vercel.json)، [api/index.php](api/index.php) و [.vercelignore](.vercelignore) درخواست‌ها را به جای Vite Static Build به PHP Serverless هدایت می‌کنند و فایل‌های `public/` را مستقیماً سرو می‌کنند.
- در اجرای اولیه روی Vercel، دیتابیس SQLite به‌صورت خودکار با قفل فایل (`flock`) و فایل نشانگر `.ready` در `/tmp/database.sqlite` ایجاد، Migrate و Seed می‌شود (بدون اجرای تکراری در درخواست‌های بعدی).
- نشست‌ها (از جمله سبد خرید و لاگین ادمین) روی `cookie`، کش روی `file` (در `/tmp/storage`)، لاگ‌ها روی `stderr` و آپلود تصویر دمو فقط به‌صورت موقت در `/tmp/uploads` انجام می‌شوند تا نیازی به ذخیره‌سازی دائمی روی فایل‌سیستم محلی نباشد.

> **توجه:** در حالت دمو روی Vercel، دیتابیس و آپلودهای موقت در `/tmp` نگهداری می‌شوند و با ری‌دیپلوی یا خاموش شدن کانتینر Serverless به حالت اولیه برمی‌گردند.

### تنظیمات Vercel Dashboard
- **Framework Preset:** `Other`
- **Build Command:** Override روشن و خالی بماند
- **Install Command:** Override روشن و خالی بماند
- **Output Directory:** Override روشن و خالی بماند
- **Node.js Version:** `22.x`

### Environment Variables موردنیاز در Vercel
- `APP_NAME`: `ترمه`
- `APP_ENV`: `production`
- `APP_DEBUG`: `false`
- `APP_LOCALE`: `fa`
- `APP_URL`: `https://termehclothing.dequa.ir`
- `APP_KEY`: خروجی `php artisan key:generate --show`
- `ADMIN_EMAIL`: `admin@termeh.shop`
- `ADMIN_PASSWORD`: یک رمز عبور قوی حداقل ۱۲ کاراکتری

---

## پیش‌نمایش تصاویر (Screenshots)

### نسخه دسکتاپ (Desktop)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/01-termeh-clothing-desktop-light-homepage-hero.webp" alt="Homepage Hero" width="420"><br>
      <sub>صفحه اصلی و هیرو</sub>
    </td>
    <td align="center">
      <img src="screenshots/02-termeh-clothing-desktop-light-categories-amazing-offers.webp" alt="Categories and Amazing Offers" width="420"><br>
      <sub>دسته‌بندی‌ها و پیشنهاد شگفت‌انگیز</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/03-termeh-clothing-desktop-light-new-arrivals-collection.webp" alt="New Arrivals Collection" width="420"><br>
      <sub>تازه‌رسیده‌ها</sub>
    </td>
    <td align="center">
      <img src="screenshots/04-termeh-clothing-desktop-light-women-collection-banners.webp" alt="Women Collection and Banners" width="420"><br>
      <sub>کالکشن زنانه و بنرها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/05-termeh-clothing-desktop-light-kids-family-bundle.webp" alt="Kids and Family Bundle" width="420"><br>
      <sub>استایل بچگانه و ست خانوادگی</sub>
    </td>
    <td align="center">
      <img src="screenshots/06-termeh-clothing-desktop-light-category-coats-listing.webp" alt="Category Listing" width="420"><br>
      <sub>صفحه دسته‌بندی</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/07-termeh-clothing-desktop-light-search-results.webp" alt="Search Results" width="420"><br>
      <sub>نتایج جست‌وجو</sub>
    </td>
    <td align="center">
      <img src="screenshots/08-termeh-clothing-desktop-light-product-detail.webp" alt="Product Detail" width="420"><br>
      <sub>جزئیات محصول</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/09-termeh-clothing-desktop-light-shopping-cart.webp" alt="Shopping Cart" width="420"><br>
      <sub>سبد خرید</sub>
    </td>
    <td align="center">
      <img src="screenshots/10-termeh-clothing-desktop-light-checkout-form.webp" alt="Checkout Form" width="420"><br>
      <sub>فرم ثبت سفارش</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/11-termeh-clothing-desktop-light-order-confirmation.webp" alt="Order Confirmation" width="420"><br>
      <sub>تایید نهایی سفارش</sub>
    </td>
    <td align="center">
      <img src="screenshots/12-termeh-clothing-desktop-light-order-tracking.webp" alt="Order Tracking" width="420"><br>
      <sub>پیگیری سفارش</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/13-termeh-clothing-desktop-light-admin-login.webp" alt="Admin Login" width="420"><br>
      <sub>ورود به پنل مدیریت</sub>
    </td>
    <td align="center">
      <img src="screenshots/14-termeh-clothing-desktop-light-admin-orders-management.webp" alt="Admin Orders Management" width="420"><br>
      <sub>مدیریت سفارش‌ها</sub>
    </td>
  </tr>
  <tr>
    <td align="center" colspan="2">
      <img src="screenshots/15-termeh-clothing-desktop-light-admin-order-detail.webp" alt="Admin Order Detail" width="420"><br>
      <sub>جزئیات سفارش در ادمین</sub>
    </td>
  </tr>
</table>

### نسخه موبایل (Mobile)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/16-termeh-clothing-mobile-light-homepage-hero.webp" alt="Mobile Homepage Hero" width="240"><br>
      <sub>صفحه اصلی</sub>
    </td>
    <td align="center">
      <img src="screenshots/17-termeh-clothing-mobile-light-amazing-offers.webp" alt="Mobile Amazing Offers" width="240"><br>
      <sub>پیشنهاد شگفت‌انگیز</sub>
    </td>
    <td align="center">
      <img src="screenshots/18-termeh-clothing-mobile-light-new-arrivals-collection.webp" alt="Mobile New Arrivals" width="240"><br>
      <sub>تازه‌رسیده‌ها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/19-termeh-clothing-mobile-light-women-collection-banners.webp" alt="Mobile Women Collection" width="240"><br>
      <sub>کالکشن زنانه</sub>
    </td>
    <td align="center">
      <img src="screenshots/20-termeh-clothing-mobile-light-family-bundle.webp" alt="Mobile Family Bundle" width="240"><br>
      <sub>ست خانوادگی</sub>
    </td>
    <td align="center">
      <img src="screenshots/21-termeh-clothing-mobile-light-category-coats-listing.webp" alt="Mobile Category Listing" width="240"><br>
      <sub>صفحه دسته‌بندی</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/22-termeh-clothing-mobile-light-search-results.webp" alt="Mobile Search Results" width="240"><br>
      <sub>نتایج جست‌وجو</sub>
    </td>
    <td align="center">
      <img src="screenshots/23-termeh-clothing-mobile-light-product-detail.webp" alt="Mobile Product Detail" width="240"><br>
      <sub>جزئیات محصول</sub>
    </td>
    <td align="center">
      <img src="screenshots/24-termeh-clothing-mobile-light-shopping-cart.webp" alt="Mobile Shopping Cart" width="240"><br>
      <sub>سبد خرید</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/25-termeh-clothing-mobile-light-checkout-form.webp" alt="Mobile Checkout Form" width="240"><br>
      <sub>ثبت سفارش</sub>
    </td>
    <td align="center">
      <img src="screenshots/26-termeh-clothing-mobile-light-order-confirmation.webp" alt="Mobile Order Confirmation" width="240"><br>
      <sub>تایید سفارش</sub>
    </td>
    <td align="center">
      <img src="screenshots/27-termeh-clothing-mobile-light-order-tracking.webp" alt="Mobile Order Tracking" width="240"><br>
      <sub>پیگیری سفارش</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/28-termeh-clothing-mobile-light-admin-orders-management.webp" alt="Mobile Admin Orders" width="240"><br>
      <sub>سفارش‌ها در ادمین</sub>
    </td>
    <td align="center">
      <img src="screenshots/29-termeh-clothing-mobile-light-admin-products-management.webp" alt="Mobile Admin Products" width="240"><br>
      <sub>مدیریت محصولات</sub>
    </td>
    <td align="center">
      <img src="screenshots/30-termeh-clothing-mobile-light-admin-settings.webp" alt="Mobile Admin Settings" width="240"><br>
      <sub>تنظیمات سایت</sub>
    </td>
  </tr>
</table>
