<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Story;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();

        if (Category::query()->exists() || Product::query()->exists()) {
            return;
        }

        $categories = [];
        $cats = [
            ['کت و کاپشن', 'p-olive.jpg', 210],
            ['پالتو', 'p-burgundy.jpg', 96],
            ['بافت', 'p-navy-knit.jpg', 184],
            ['پیراهن', 'p-white-shirt.jpg', 132],
            ['شلوار جین', 'p-jeans.jpg', 114],
            ['سویشرت', 'p-olive.jpg', 88],
            ['تیشرت کودک', 'p-girl-yellow.jpg', 64],
            ['لباس نوزاد', 'p-baby-dress.jpg', 48],
        ];
        foreach ($cats as $i => [$name, $image, $count]) {
            $categories[$name] = Category::create([
                'name' => $name,
                'image' => $image,
                'items_count' => $count,
                'sort_order' => $i,
            ]);
        }

        $stories = [
            ['تازه‌رسیده‌ها', 'p-trench.jpg', 'جدید'],
            ['پالتو و کت', 'p-burgundy.jpg', null],
            ['جلیقه و بافت', 'p-camel.jpg', null],
            ['کت چرم', 'p-leather.jpg', null],
            ['پیراهن مردانه', 'p-white-shirt.jpg', null],
            ['بافت مردانه', 'p-navy-knit.jpg', null],
            ['سویشرت', 'p-olive.jpg', null],
            ['شلوار جین', 'p-jeans.jpg', null],
            ['دخترانه', 'p-girl-pink.jpg', null],
            ['پسرانه', 'p-boy-striped.jpg', null],
            ['نوزاد', 'p-baby-dress.jpg', null],
        ];
        foreach ($stories as $i => [$title, $image, $badge]) {
            Story::create(['title' => $title, 'image' => $image, 'badge' => $badge, 'sort_order' => $i]);
        }

        $banners = [
            ['پیراهن‌های چین‌دار', 'Ruffle Dresses Collection', 'مدل‌های گرم و لایه‌لایه برای روزهای شاد؛ از سایز ۳۶ تا ۴۶.', 'banner-dress-red.webp', 'women'],
            ['لباس‌های شب', 'Ball Gowns Collection', 'برای مهمانی‌هایی که می‌درخشی؛ دوخت تمیز و پارچه ساتن اصل.', 'banner-dress-pink.webp', 'women'],
            ['پیراهن‌های مجلسی', 'Evening Dresses · FW26', 'استایل خاص برای شب‌های خاص؛ پلیسه‌های ظریف و برش اندازه.', 'banner-dress-lilac.webp', 'dress'],
            ['پیراهن‌های بلند', 'Maxi Dresses Collection', 'سبک، رها و از جنس خوب؛ برای هر فصل و هر مهمانی.', 'banner-dress-green.webp', 'dress'],
        ];
        foreach ($banners as $i => [$title, $en, $text, $image, $section]) {
            Banner::create([
                'title' => $title,
                'subtitle_en' => $en,
                'text' => $text,
                'image' => $image,
                'section' => $section,
                'sort_order' => $i,
            ]);
        }

        $rows = [
            // amazing
            ['بافت کلاسیک سرمه‌ای', 'مردانه · بافت', 'men', 'all', 'p-navy-knit.jpg', 1190000, 1590000, 25, false, true, '۴٫۸', 86, ['#1d2a52', '#5b5b5b', '#8a6d4b'], 'بافت'],
            ['کاپشن زیتونی', 'زنانه · کاپشن', 'women', 'manto', 'p-olive.jpg', 2250000, 2740000, 18, false, true, '۴٫۷', 64, ['#5c6636', '#2e2e2e', '#c9b18c'], 'کت و کاپشن'],
            ['پیراهن راه‌راه پسرانه', 'بچگانه · پیراهن', 'kids', 'boy', 'p-boy-striped.jpg', 590000, 820000, 28, false, true, '۴٫۸', 52, ['#dfe6f2', '#ffffff', '#7fa3c7'], 'پیراهن'],
            ['پالتوی زرشکی بلند', 'زنانه · پالتو', 'women', 'manto', 'p-burgundy.jpg', 2980000, 3720000, 20, false, true, '۴٫۹', 41, ['#6d1226', '#222222', '#a98a68'], 'پالتو'],
            // fresh
            ['کت کرم کمربنددار', 'زنانه · کت', 'women', 'manto', 'p-trench.jpg', 2640000, null, null, true, false, '۴٫۹', 38, ['#d8c3a5', '#222222', '#7d7466'], 'کت و کاپشن'],
            ['کت چرم مشکی', 'زنانه · کت چرم', 'women', 'manto', 'p-leather.jpg', 3980000, 4680000, 15, false, false, '۴٫۸', 57, ['#1b1b1b', '#5a3a28'], 'کت و کاپشن'],
            ['پیراهن سفید مردانه', 'مردانه · پیراهن', 'men', 'all', 'p-white-shirt.jpg', 980000, null, null, true, false, '۴٫۷', 93, ['#ffffff', '#cfe0f2', '#2b3a55'], 'پیراهن'],
            ['کت جیر شتری', 'زنانه · کت', 'women', 'manto', 'p-camel.jpg', 2190000, null, null, true, false, '۴٫۸', 29, ['#b98a5e', '#6d4c2f', '#e5d6bf'], 'کت و کاپشن'],
            ['تیشرت زرد دخترانه', 'بچگانه · تیشرت', 'kids', 'girl', 'p-girl-yellow.jpg', 420000, null, null, true, false, '۴٫۹', 71, ['#f2c618', '#ffffff', '#e4022d'], 'تیشرت کودک'],
            ['بافت یقه‌گرد سرمه‌ای', 'مردانه · بافت', 'men', 'all', 'p-navy-knit.jpg', 1340000, 1580000, 15, false, false, '۴٫۶', 48, ['#1d2a52', '#3c3c3c', '#7a6a55'], 'بافت'],
            // women
            ['کت پشمی زرشکی', 'زنانه · کت', 'women', 'manto', 'p-burgundy.jpg', 2980000, 3450000, 14, false, false, '۴٫۹', 66, ['#6d1226', '#1b1b1b'], 'کت و کاپشن'],
            ['کت چرم و پارچه مشکی', 'زنانه · کت', 'women', 'manto', 'p-black-blazer.jpg', 3290000, null, null, true, false, '۴٫۸', 44, ['#1b1b1b', '#4a3728', '#8a8a8a'], 'کت و کاپشن'],
            ['کت کتان شتری', 'زنانه · کت', 'women', 'manto', 'p-camel.jpg', 2190000, null, null, true, false, '۴٫۸', 29, ['#b98a5e', '#e5d6bf'], 'کت و کاپشن'],
            ['پالتوی پشمی کرم', 'زنانه · پالتو', 'women', 'shirt', 'p-cream-coat.jpg', 2690000, null, null, true, false, '۴٫۹', 52, ['#efe6d8', '#c9b18c'], 'پالتو'],
            ['شلوار جین راسته آبی', 'زنانه · شلوار', 'women', 'pants', 'p-jeans.jpg', 1140000, 1390000, 18, false, false, '۴٫۶', 88, ['#3d6396', '#222222', '#9db8d6'], 'شلوار جین'],
            // kids
            ['ست روزمره دخترانه', 'بچگانه · ست', 'kids', 'girl', 'p-girl-pink.jpg', 680000, null, null, true, false, '۴٫۹', 77, ['#e8a7bf', '#ffffff', '#f2c618'], 'تیشرت کودک'],
            ['بافت نرم پسرانه', 'بچگانه · بافت', 'kids', 'boy', 'p-boy-knit.jpg', 790000, null, null, true, false, '۴٫۷', 43, ['#cbb79b', '#5b6b7a'], 'بافت'],
            ['پیراهن گل‌دار نوزادی', 'نوزاد · پیراهن', 'kids', 'baby', 'p-baby-dress.jpg', 540000, null, null, true, false, '۴٫۸', 35, ['#ffffff', '#f6dfe8'], 'لباس نوزاد'],
            ['تیشرت قرمز بچگانه', 'بچگانه · تیشرت', 'kids', 'boy', 'p-red-tee.jpg', 360000, 450000, 20, false, false, '۴٫۵', 60, ['#e4022d', '#ffffff', '#222222'], 'تیشرت کودک'],
        ];

        foreach ($rows as $i => $row) {
            [$name, $group, $audience, $tab, $image, $price, $old, $discount, $isNew, $isAmazing, $rating, $votes, $colors, $category] = $row;

            Product::create([
                'name' => $name,
                'group_label' => $group,
                'audience' => $audience,
                'tab' => $tab,
                'image' => $image,
                'price' => $price,
                'old_price' => $old,
                'discount' => $discount,
                'is_new' => $isNew,
                'is_amazing' => $isAmazing,
                'rating' => $rating,
                'votes' => $votes,
                'colors' => $colors,
                'stock' => 20,
                'category_id' => $categories[$category]->id ?? null,
                'sort_order' => $i,
            ]);
        }
    }

    private function settings(): void
    {
        $settings = [
            'site_name' => 'ترمه',
            'site_sub' => 'پوشاک ایرانی',
            'topbar_text' => 'حراج زمستانه ترمه؛ تا ۴۰٪ تخفیف روی پالتو، کت و بافت',
            'phone' => '۰۲۱-۹۱۰۰ ۴۵۰۰',
            'email' => 'support@termeh.shop',
            'address' => 'تهران، خیابان ولیعصر، مرکز خرید ونک',
            'footer_about' => 'فروشگاه پوشاک ترمه از سال ۱۳۹۵ لباس زنانه، مردانه و بچگانه را با قیمت منصفانه و ارسال سریع به سراسر کشور می‌رساند. فروشگاه حضوری ما در تهران، خیابان ولیعصر، مرکز خرید ونک، طبقه دوم است.',
            'copyright' => '© ۱۴۰۵ فروشگاه پوشاک ترمه؛ همه حقوق محفوظ است.',
            'hero_kicker' => 'فصل جدید · پاییز و زمستان ۱۴۰۵',
            'hero_title' => 'گرم بپوش،<br><u>خاص بمون</u>',
            'hero_lead' => 'کت‌ها، پالتوها و بافت‌های تازه فصل؛ برای روزهایی که هم گرما می‌خوای، هم استایل و راحتی.',
            'hero_cta' => 'خرید کالکشن',
            'float_label' => 'پیشنهاد این هفته',
            'float_name' => 'پالتوی پشمی کرم',
            'float_price' => '۲٬۶۹۰٬۰۰۰ تومان',
            'offer_note' => '✦ هر روز ساعت ۱۰ صبح ✦',
            'family_title' => 'با کوچولوت ست شو!',
            'family_text' => 'ست خانوادگی ترمه؛ بافت و پیراهن هم‌رنگ برای پدر، مادر و بچه‌ها تا عکس‌های خانوادگی‌تان یکدست شود.',
            'family_code' => 'FAMILY15',
            'family_off' => '۱۵٪',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
