# 🚀 راهنمای استقرار روی هاست (ریشه دامنه، بدون پوشه shop)

این راهنما برای زمانی است که فایل‌ها را **مستقیماً در ریشه دامنه** (مثلاً `public_html/`) قرار می‌دهی و پوشه `shop` وجود ندارد.

**دامنه:** https://alafamasiacompany.ir

---

## مرحله ۱: آپلود فایل‌ها

محتوای داخل پوشه `shop` را به `public_html/` کپی کن (نه خود پوشه shop، بلکه محتویاتش).

ساختار نهایی روی هاست:
```
public_html/
├── index.php
├── config.php
├── db.php
├── about.php
├── contact.php
├── products.php
├── admin/
│   ├── index.php
│   ├── login.php
│   └── logout.php
├── partials/
│   ├── header.php
│   └── footer.php
└── db.config.php   ← این را مرحله ۲ می‌سازی
```

---

## مرحله ۲: تنظیم دیتابیس

### ۲.۱ ساخت فایل db.config.php

1. فایل `db.config.example.php` را کپی کن و اسمش را بگذار `db.config.php`
2. محتوایش را این‌طوری بگذار (با اطلاعات واقعی خودت):

```php
<?php
return [
    'host'   => 'localhost',
    'user'   => 'alafamas_colorshop_user',
    'pass'   => 'پسورد_واقعی_یوزر_دیتابیس',
    'dbname' => 'alafamas_colorshop',
];
```

3. `پسورد_واقعی_یوزر_دیتابیس` را با پسوردی که هنگام ساخت یوزر MySQL در cPanel گذاشتی عوض کن.

### ۲.۲ ساخت جدول products

1. cPanel → phpMyAdmin
2. دیتابیس `alafamas_colorshop` را انتخاب کن
3. تب **SQL** → این دستور را اجرا کن:

```sql
CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  color_code VARCHAR(100) NOT NULL,
  color_name VARCHAR(255) NOT NULL,
  color_base VARCHAR(255) NULL,
  gloss VARCHAR(255) NULL,
  cooking_conditions TEXT NULL,
  image VARCHAR(500) NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## مرحله ۳: تنظیم config.php

در `config.php` این مقدار را بررسی کن:

```php
'base_path' => '',   // برای ریشه دامنه خالی بگذار
```

اگر سایت در ریشه است (مثل `https://alafamasiacompany.ir/`)، همین `''` درست است.

---

## مرحله ۴: بررسی نهایی

| آدرس | باید کار کند |
|------|---------------|
| https://alafamasiacompany.ir/ | صفحه اصلی |
| https://alafamasiacompany.ir/products.php | محصولات |
| https://alafamasiacompany.ir/about.php | درباره ما |
| https://alafamasiacompany.ir/contact.php | تماس با ما |
| https://alafamasiacompany.ir/admin/login.php | ورود ادمین (admin / 1234) |

---

## صفحه سفید؟

1. **db.config.php** درست ساخته و آپلود شده؟
2. **پسورد دیتابیس** درست است؟
3. **جدول products** در phpMyAdmin ساخته شده؟
4. موقتاً در **اول** `index.php` این دو خط را اضافه کن تا خطاها را ببینی:

```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
// ...
```

بعد از رفع مشکل، این دو خط را حذف کن.

---

## لوکال (XAMPP با پوشه shop)

اگر روی لوکال با مسیر `http://localhost/shop/` کار می‌کنی:

- در `config.php`: `'base_path' => '/shop'`
- `db.config.php` لازم نیست (از پیش‌فرض root/خالی استفاده می‌شود)
