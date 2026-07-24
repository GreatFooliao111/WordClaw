# راهنمای ویژگی‌های پیشرفته المنتور

## نمای کلی

WP Agent Core اکنون شامل یکپارچگی جامع با المنتور است که قابلیت‌های حرفه‌ای برای ساخت صفحات را فراهم می‌کند. این راهنما تمام ویژگی‌های موجود و نحوه استفاده موثر از آن‌ها را پوشش می‌دهد.

## فهرست مطالب

1. [سیستم کانتینر پیشرفته](#سیستم-کانتینر-پیشرفته)
2. [طراحی واکنش‌گرا](#طراحی-واکنش‌گرا)
3. [کتابخانه ویجت‌ها](#کتابخانه-ویجت‌ها)
4. [بهینه‌سازی عملکرد](#بهینه‌سازی-عملکرد)
5. [تحلیل دسترس‌پذیری](#تحلیل-دسترس‌پذیری)
6. [ویژگی‌های المنتور پرو](#ویژگی‌های-المنتور-پرو)

---

## سیستم کانتینر پیشرفته

### کانتینرهای Flexbox

چیدمان‌های انعطاف‌پذیر با کنترل کامل جهت، پیچیدن و تراز ایجاد کنید:

```json
{
  "tool": "create_advanced_container",
  "input": {
    "page_id": 123,
    "container_type": "flex",
    "structure": {
      "direction": "row",
      "wrap": "wrap",
      "justify_content": "space-between",
      "align_items": "center",
      "gap": "20px"
    },
    "content": [
      {
        "type": "widget",
        "widget_type": "heading",
        "text": "به سایت ما خوش آمدید"
      },
      {
        "type": "widget", 
        "widget_type": "button",
        "text": "شروع کنید",
        "url": "/contact"
      }
    ]
  }
}
```

### کانتینرهای Grid

چیدمان‌های گرید پیچیده ایجاد کنید:

```json
{
  "tool": "create_advanced_container",
  "input": {
    "page_id": 123,
    "container_type": "grid",
    "structure": {
      "columns": 3,
      "rows": 2,
      "gap": "30px"
    },
    "global_colors": true,
    "global_typography": true
  }
}
```

### کانتینرهای تو در تو

با مشخص کردن کانتینر والد، سلسله مراتب پیچیده بسازید:

```json
{
  "tool": "create_advanced_container",
  "input": {
    "page_id": 123,
    "container_type": "flex",
    "parent_id": "container-abc123",
    "structure": {
      "direction": "column",
      "gap": "15px"
    }
  }
}
```

---

## طراحی واکنش‌گرا

استایل‌های مختلف برای نقاط شکست تبلت و موبایل اعمال کنید:

```json
{
  "tool": "apply_responsive_design",
  "input": {
    "page_id": 123,
    "element_id": "container-xyz789",
    "breakpoint": "mobile",
    "changes": {
      "flex_direction": "column",
      "width": "100%",
      "padding": "10px",
      "font_size": "14px"
    }
  }
}
```

نقاط شکست پشتیبانی شده:
- `tablet` - برای دستگاه‌های تبلت (768px - 1024px)
- `mobile` - برای دستگاه‌های موبایل (< 768px)

---

## کتابخانه ویجت‌ها

### ویجت‌های موجود

| نوع ویجت | توضیحات | تنظیمات کلیدی |
|----------|---------|---------------|
| `heading` | تیترهای H1-H6 | title, size, align |
| `button` | دکمه‌های قابل کلیک | text, link, size, align |
| `image` | تصاویر با متن جایگزین | image, size, align, alt |
| `icon-box` | آیکون با عنوان و توضیحات | selected_icon, title_text, description_text |
| `text-editor` | محتوای متنی غنی | editor (HTML مجاز) |
| `spacer` | فاصله عمودی | space (height) |
| `divider` | خطوط افقی | weight, style, color |
| `google_maps` | نقشه‌های تعبیه شده | address, zoom, height |

### افزودن ویجت به کانتینرها

```json
{
  "tool": "add_widget_to_container",
  "input": {
    "page_id": 123,
    "container_id": "container-abc123",
    "widget_type": "icon-box",
    "settings": {
      "selected_icon": "fas fa-star",
      "title_text": "کیفیت ممتاز",
      "description_text": "ما بهترین خدمات را ارائه می‌دهیم"
    },
    "position": 0,
    "animations": {
      "entrance_animation": "fadeInUp",
      "entrance_animation_duration": "1s"
    }
  }
}
```

---

## بهینه‌سازی عملکرد

صفحات را برای عملکرد بهتر به طور خودکار بهینه کنید:

```json
{
  "tool": "optimize_performance",
  "input": {
    "page_id": 123,
    "optimizations": [
      "reduce_dom",
      "lazy_load_images",
      "remove_unused_widgets"
    ]
  }
}
```

### بهینه‌سازی‌های موجود

| بهینه‌سازی | توضیحات | تاثیر |
|------------|---------|-------|
| `reduce_dom` | حذف کانتینرهای خالی | بالا |
| `lazy_load_images` | فعال کردن بارگذاری تنبل برای تصاویر | متوسط |
| `remove_unused_widgets` | حذف ویجت‌های پنهان | کم |
| `minify_css` | فشرده کردن CSS داخلی | متوسط |
| `optimize_fonts` | بهینه‌سازی بارگذاری فونت | متوسط |

---

## تحلیل دسترس‌پذیری

صفحات را برای مشکلات دسترس‌پذیری تحلیل کنید:

```json
{
  "tool": "analyze_page_structure",
  "input": {
    "page_id": 123,
    "include_performance": true,
    "include_accessibility": true
  }
}
```

### نمونه پاسخ

```json
{
  "success": true,
  "data": {
    "total_elements": 45,
    "containers": ["container-1", "container-2"],
    "widgets": {
      "heading": 5,
      "button": 3,
      "image": 8
    },
    "depth_levels": 4,
    "performance": {
      "dom_elements": 45,
      "recommendation": "ساختار DOM بهینه است",
      "estimated_load_impact": "low"
    },
    "accessibility": {
      "issues": [],
      "warnings": [
        {
          "type": "warning",
          "message": "2 تصویر بدون متن جایگزین"
        }
      ],
      "score": 90
    }
  }
}
```

---

## ویژگی‌های المنتور پرو

⚠️ **نیازمند المنتور پرو**

### قالب‌های Theme Builder

هدر، فوتر و سایر قالب‌های تم ایجاد کنید:

```json
{
  "tool": "create_theme_builder_template",
  "input": {
    "template_type": "header",
    "display_conditions": [
      {
        "type": "site-wide",
        "include": true
      }
    ],
    "structure": {
      // ساختار قالب
    }
  }
}
```

انواع قالب پشتیبانی شده:
- `header` - هدر سایت
- `footer` - فوتر سایت
- `single-post` - چیدمان نوشته تکی
- `single-page` - چیدمان برگه تکی
- `archive` - صفحات آرشیو
- `404` - صفحه خطا
- `product` - صفحه محصول ووکامرس
- `product-archive` - صفحه فروشگاه ووکامرس

### فرم‌های داینامیک

فرم‌های پیشرفته با منطق شرطی ایجاد کنید:

```json
{
  "tool": "create_dynamic_form",
  "input": {
    "form_name": "فرم تماس",
    "fields": [
      {
        "type": "text",
        "label": "نام",
        "required": true
      },
      {
        "type": "email",
        "label": "ایمیل",
        "required": true
      },
      {
        "type": "textarea",
        "label": "پیام"
      }
    ],
    "actions_after_submit": ["email", "redirect"],
    "conditional_logic": [
      {
        "field": "name",
        "condition": "is_not_empty",
        "action": "show_field",
        "target": "message"
      }
    ]
  }
}
```

### Loop Grid

گریدهای پویا برای نوشته‌ها/محصولات ایجاد کنید:

```json
{
  "tool": "create_loop_grid",
  "input": {
    "query_type": "posts",
    "layout": "grid",
    "columns": 3,
    "posts_per_page": 9,
    "template_structure": {
      // قالب آیتم
    }
  }
}
```

### برچسب‌های داینامیک

محتوای پویا را به المان‌ها اعمال کنید:

```json
{
  "tool": "apply_dynamic_tags",
  "input": {
    "page_id": 123,
    "element_id": "heading-abc",
    "field": "title",
    "dynamic_tag": "post-title",
    "settings": {}
  }
}
```

برچسب‌های داینامیک رایج:
- `post-title` - عنوان نوشته فعلی
- `post-content` - محتوای نوشته
- `author-name` - نام نویسنده نوشته
- `site-logo` - لوگوی سایت
- `site-title` - عنوان سایت
- `current-date` - تاریخ فعلی

### CSS سفارشی

CSS سفارشی به المان‌ها اضافه کنید (ویژگی پرو):

```json
{
  "tool": "add_custom_css",
  "input": {
    "page_id": 123,
    "element_id": "container-xyz",
    "css_code": "background: linear-gradient(45deg, #ff6b6b, #4ecdc4); border-radius: 10px;",
    "scope": "element"
  }
}
```

---

## بهترین روش‌ها

### 1. استفاده از استایل‌های جهانی

همیشه رنگ‌ها و تایپوگرافی جهانی را برای سازگاری ترجیح دهید:

```json
{
  "tool": "apply_global_styles",
  "input": {
    "page_id": 123,
    "element_ids": ["container-1", "container-2"],
    "color_id": "accent",
    "typography_id": "heading"
  }
}
```

### 2. بهینه‌سازی برای موبایل اول

با استایل‌های موبایل شروع کنید، سپس برای صفحات بزرگ‌تر بهبود دهید.

### 3. DOM کم‌عمق نگه دارید

از کانتینرهای تو در تو عمیق (> 5 سطح) برای عملکرد بهتر اجتناب کنید.

### 4. استفاده از تیترهای معنایی

اطمینان حاصل کنید سلسله مراتب تیتر صحیح است (H1 → H2 → H3).

### 5. افزودن متن جایگزین

همیشه برای تصاویر متن جایگزین برای دسترس‌پذیری فراهم کنید.

---

## عیب‌یابی

### مشکلات رایج

#### "المنتور در دسترس نیست"
- اطمینان حاصل کنید افزونه المنتور نصب و فعال است
- حداقل نسخه مورد نیاز را بررسی کنید (3.6.0+)

#### "کانتینر یافت نشد"
- تأیید کنید شناسه کانتینر صحیح است
- از `analyze_page_structure` برای دریافت شناسه‌های معتبر استفاده کنید

#### "ویژگی پرو نیازمند المنتور پرو است"
- برخی ویژگی‌ها نیاز به لایسنس المنتور پرو دارند
- بررسی کنید پرو نصب و فعال است

#### CSS به‌روزرسانی نمی‌شود
- کش المنتور را پاک کنید: المنتور → ابزارها → بازسازی CSS
- کش مرورگر را پاک کنید

---

## مرجع API

برای مستندات کامل API، کد منبع را ببینید در:
- `/includes/skills/class-skill-elementor-advanced.php`

هر ابزار شامل اعتبارسنجی دقیق ورودی است.
