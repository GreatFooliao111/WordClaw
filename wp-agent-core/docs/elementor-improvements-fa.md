# بهبودهای یکپارچگی با المنتور

## خلاصه اجرایی

این نسخه شامل بهبودهای اساسی در یکپارچگی با المنتور است، از جمله:

- پشتیبانی کامل از **Flexbox Containers** و **Grid Containers**
- ابزارهای پیشرفته برای **تحلیل ساختار صفحات**
- مدیریت **واکنش‌گرا (Responsive)** برای موبایل و تبلت
- پشتیبانی اختیاری از **المنتور پرو** (قالب‌ساز، فرم‌ها، تگ‌های پویا)

---

## ویژگی‌های جدید

### ۱. موتور تولید کانتینر هوشمند

#### کانتینرهای Flexbox
```json
{
  "type": "container",
  "layout_type": "flexbox",
  "settings": {
    "display": "flex",
    "flex-direction": "row",
    "flex-wrap": "wrap",
    "justify-content": "center",
    "align-items": "center"
  }
}
```

#### کانتینرهای Grid
```json
{
  "type": "container",
  "layout_type": "grid",
  "settings": {
    "display": "grid",
    "grid-columns-grid": "columns",
    "grid-template-columns": "repeat(3, 1fr)"
  }
}
```

### ۲. سیستم طراحی واکنش‌گرا

اعمال استایل‌های متفاوت برای دستگاه‌های مختلف:

```json
{
  "tool": "apply_responsive_style",
  "params": {
    "device": "mobile",
    "styles": {
      "padding": "20",
      "font_size": "14",
      "width": "100"
    }
  }
}
```

### ۳. کتابخانه المان‌های داینامیک

پشتیبانی از المان‌های رایج با مقادیر پیش‌فرض:

| المان | تنظیمات پیش‌فرض |
|-------|----------------|
| Heading | عنوان بزرگ، وسط‌چین |
| Button | دکمه اطلاعات، وسط‌چین |
| Image | تصویر با تراز وسط |
| Icon Box | عنوان ویژگی + توضیحات |
| Text Editor | لورم ایپسوم |
| Spacer | فاصله ۵۰ پیکسل |
| Google Maps | نیویورک، زوم ۱۲ |

### ۴. تحلیلگر ساختار صفحه

درخواست:
> "ساختار صفحه ۱۲۳ را تحلیل کن"

پاسخ:
```
صفحه شامل ۵ کانتینر و ۱۲ ویجت است.
انواع ویجت: heading, text-editor, button, image, icon-box

جزئیات:
├── Container (flex, row, boxed)
│   ├── Widget: Heading [خوش آمدید]
│   └── Widget: Button [شروع کنید]
└── Container (flex, column, boxed)
    └── Widget: Image (ID: 45)
```

### ۵. قابلیت‌های المنتور پرو (اختیاری)

اگر المنتور پرو نصب باشد، این ابزارها فعال می‌شوند:

#### ایجاد قالب‌های Theme Builder
- Header
- Footer  
- Single Post
- Archive
- 404

#### ساخت فرم‌های سفارشی
```json
{
  "tool": "create_form",
  "params": {
    "form_name": "تماس با ما",
    "fields": [
      {"type": "text", "label": "نام", "required": true},
      {"type": "email", "label": "ایمیل", "required": true},
      {"type": "textarea", "label": "پیام"}
    ],
    "actions": ["email", "webhook"]
  }
}
```

#### Loop Grid برای نوشته‌ها/محصولات
```json
{
  "tool": "create_loop_grid",
  "params": {
    "query_args": {
      "post_type": "product",
      "posts_per_page": 6,
      "orderby": "date"
    },
    "item_template": {...}
  }
}
```

#### تگ‌های پویا (Dynamic Tags)
```json
{
  "tool": "apply_dynamic_tag",
  "params": {
    "widget_id": "elem_123",
    "setting_key": "title",
    "dynamic_tag": "post-title",
    "tag_settings": {"before": "عنوان: "}
  }
}
```

---

## مثال‌های کاربردی

### ایجاد بخش Hero

درخواست فارسی:
> "یک بخش هیرو با عنوان اصلی، زیرعنوان و دکمه CTA در مرکز صفحه بساز"

خروجی:
```
Container (Flexbox, Column, Centered)
├── Heading: "به سایت ما خوش آمدید"
├── Text Editor: "زیرعنوان جذاب شما اینجا قرار می‌گیرد"
└── Button: "شروع کنید"
```

### کپی کردن یک سکشن

درخواست:
> "از سکشن با شناسه elem_abc123 یک کپی بگیر"

پاسخ:
```
✅ سکشن با موفقیت تکثیر شد.
شناسه جدید: elem_xyz789
```

### بهینه‌سازی برای موبایل

درخواست:
> "اندازه فونت عنوان را در موبایل کوچکتر کن"

عملیات:
```json
{
  "tool": "apply_responsive_style",
  "device": "mobile",
  "styles": {
    "title_size": "small"
  }
}
```

---

## امنیت و مجوزها

- تمام عملیات نیازمند دسترسی `edit_posts` هستند
- بررسی فعال بودن المنتور با `did_action('elementor/loaded')`
- حداقل نسخه ۳.۶.۰ برای پشتیبانی از کانتینرها
- بازسازی خودکار CSS پس از هر تغییر

---

## سازگاری و رفتار گرادیال

### اگر المنتور نصب نباشد:
- ❌ مهارت المنتور غیرفعال می‌شود
- ✅ هیچ خطای مهلکی رخ نمی‌دهد
- ✅ سایر مهارت‌ها正常工作 می‌کنند

### اگر المنتور پرو نصب نباشد:
- ❌ ابزارهای پرو مخفی می‌شوند
- ✅ ویژگی‌های رایگان正常工作 می‌کنند

---

## عیب‌یابی

### خطای "المنتور فعال نیست"
مطمئن شوید افزونه المنتور نصب و فعال است.

### خطای "نسخه ناسازگار"
المنتور را به نسخه ۳.۶.۰ یا بالاتر به‌روزرسانی کنید.

### به‌روزرسانی نشدن استایل‌ها
۱. کش مرورگر را پاک کنید
۲. از منوی المنتور → ابزارها → بازسازی فایل‌ها استفاده کنید

### ویجت پیدا نشد
مطمئن شوید شناسه ویجت دقیقاً با شناسه المنتور مطابقت دارد.

---

## نکات توسعه‌دهندگان

### افزودن ویجت‌های سفارشی

متد `get_default_widget_settings()` را در `class-elementor-skill.php` گسترش دهید:

```php
private function get_default_widget_settings( string $type ): array {
    $defaults = [
        // ویجت‌های موجود...
        'my-custom-widget' => [
            'setting1' => 'مقدار پیش‌فرض',
        ],
    ];
    return $defaults[ $type ] ?? [];
}
```

### هوک در ذخیره‌سازی المنتور

```php
add_action( 'elementor/document/save_data', function( $data, $document ) {
    // لاگ یا تغییر داده‌های ذخیره شده
}, 10, 2 );
```

---

## بهترین روش‌ها

۱. **ابتدا پشتیبان بگیرید**: قبل از تغییرات عمده
۲. **در محیط آزمایشی تست کنید**: قبل از اعمال در سایت اصلی
۳. **تغییرات تدریجی**: به جای بازسازی کامل، تغییرات کوچک اعمال کنید
۴. **بررسی کد تولید شده**: بعد از تغییرات AI، ویرایشگر المنتور را بررسی کنید

---

## مستندات مرتبط

- 📄 [README.md](../README.md) - راهنمای اصلی
- 📄 [elementor-integration-guide.md](./elementor-integration-guide.md) - راهنمای انگلیسی
- 📄 [release-readiness.md](./release-readiness.md) - گزارش آماده‌سازی انتشار

---

*تهیه شده برای WP Agent Core نسخه ۱.۱.۰*
