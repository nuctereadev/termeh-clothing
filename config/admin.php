<?php

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Story;

return [

    'resources' => [
        'products' => [
            'label' => 'محصولات',
            'singular' => 'محصول',
            'model' => Product::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام محصول', 'type' => 'text', 'required' => true],
                'group_label' => ['label' => 'گروه (مثل زنانه · کت)', 'type' => 'text'],
                'audience' => ['label' => 'مخاطب', 'type' => 'select', 'options' => Product::AUDIENCES],
                'tab' => ['label' => 'تب فیلتر', 'type' => 'select', 'options' => ['all' => 'عمومی', 'manto' => 'مانتو و کت', 'shirt' => 'پیراهن', 'pants' => 'شلوار', 'girl' => 'دخترانه', 'boy' => 'پسرانه', 'baby' => 'نوزاد']],
                'category_id' => ['label' => 'دسته‌بندی', 'type' => 'relation', 'model' => Category::class],
                'image' => ['label' => 'عکس محصول (خالی یعنی عکس قبلی بماند)', 'type' => 'image'],
                'price' => ['label' => 'قیمت (تومان)', 'type' => 'money', 'required' => true],
                'old_price' => ['label' => 'قیمت قبل از تخفیف', 'type' => 'money'],
                'discount' => ['label' => 'درصد تخفیف', 'type' => 'number'],
                'rating' => ['label' => 'امتیاز (مثل ۴٫۸)', 'type' => 'text'],
                'votes' => ['label' => 'تعداد نظر', 'type' => 'number'],
                'is_new' => ['label' => 'تازه‌رسیده', 'type' => 'bool'],
                'is_amazing' => ['label' => 'پیشنهاد شگفت‌انگیز', 'type' => 'bool'],
                'stock' => ['label' => 'موجودی', 'type' => 'number'],
                'description' => ['label' => 'توضیح', 'type' => 'textarea'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'categories' => [
            'label' => 'دسته‌بندی‌ها',
            'singular' => 'دسته',
            'model' => Category::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام', 'type' => 'text', 'required' => true],
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'items_count' => ['label' => 'تعداد کالا برای نمایش', 'type' => 'number'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'stories' => [
            'label' => 'استوری‌ها',
            'singular' => 'استوری',
            'model' => Story::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'badge' => ['label' => 'برچسب (مثل جدید)', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش', 'type' => 'bool'],
            ],
        ],
        'banners' => [
            'label' => 'بنرهای کالکشن',
            'singular' => 'بنر',
            'model' => Banner::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'subtitle_en' => ['label' => 'زیرنویس انگلیسی', 'type' => 'text'],
                'text' => ['label' => 'متن', 'type' => 'textarea'],
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'section' => ['label' => 'بخش', 'type' => 'select', 'options' => ['women' => 'کالکشن بانوان', 'dress' => 'کالکشن پیراهن']],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش', 'type' => 'bool'],
            ],
        ],
    ],

    'setting_groups' => [
        'general' => [
            'label' => 'اطلاعات فروشگاه',
            'fields' => [
                'site_name' => ['label' => 'نام فروشگاه', 'type' => 'text'],
                'site_sub' => ['label' => 'زیرنویس لوگو', 'type' => 'text'],
                'topbar_text' => ['label' => 'نوار حراج', 'type' => 'text'],
                'phone' => ['label' => 'تلفن پشتیبانی', 'type' => 'text'],
                'email' => ['label' => 'ایمیل', 'type' => 'text'],
                'address' => ['label' => 'نشانی', 'type' => 'text'],
                'footer_about' => ['label' => 'معرفی در فوتر', 'type' => 'textarea'],
                'copyright' => ['label' => 'کپی‌رایت', 'type' => 'text'],
            ],
        ],
        'hero' => [
            'label' => 'هیرو و پیشنهاد',
            'fields' => [
                'hero_kicker' => ['label' => 'نوشته‌ی بالای هیرو', 'type' => 'text'],
                'hero_title' => ['label' => 'عنوان هیرو', 'type' => 'text'],
                'hero_lead' => ['label' => 'متن هیرو', 'type' => 'textarea'],
                'hero_cta' => ['label' => 'دکمه‌ی هیرو', 'type' => 'text'],
                'float_label' => ['label' => 'کارت شناور — برچسب', 'type' => 'text'],
                'float_name' => ['label' => 'کارت شناور — نام', 'type' => 'text'],
                'float_price' => ['label' => 'کارت شناور — قیمت', 'type' => 'text'],
                'offer_note' => ['label' => 'یادداشت پیشنهاد شگفت‌انگیز', 'type' => 'text'],
            ],
        ],
        'family' => [
            'label' => 'ست خانوادگی',
            'fields' => [
                'family_title' => ['label' => 'عنوان', 'type' => 'text'],
                'family_text' => ['label' => 'متن', 'type' => 'textarea'],
                'family_code' => ['label' => 'کد تخفیف', 'type' => 'text'],
                'family_off' => ['label' => 'درصد تخفیف', 'type' => 'text'],
            ],
        ],
    ],
];
