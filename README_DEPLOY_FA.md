## آموزش ۰ تا ۱۰۰ (خیلی خیلی ساده) برای دیتابیس و cPanel

این پروژه یک سایت PHP ساده است که محصولات را از MySQL می‌خواند و یک پنل ادمین برای مدیریت محصولات دارد.

> **نصب در ریشه دامنه (بدون پوشه shop):** برای زمانی که فایل‌ها را مستقیم در `public_html/` می‌گذاری، راهنمای **[DEPLOYMENT.md](DEPLOYMENT.md)** را ببین.

### قسمت A) راه‌اندازی در لوکال (XAMPP) — مرحله به مرحله

#### 0) چک کن فایل‌ها کجا هستند

- پروژه باید داخل این مسیر باشد:
  - `c:\xampp\htdocs\shop`
- بعداً در مرورگر این آدرس را باز می‌کنی:
  - `http://localhost/shop/`

#### 1) XAMPP را روشن کن

- XAMPP Control Panel را باز کن
- روی **Start** برای این دو تا کلیک کن:
  - **Apache**
  - **MySQL**

#### 2) phpMyAdmin را باز کن

- در مرورگر برو به:
  - `http://localhost/phpmyadmin`

#### 3) دیتابیس بساز

- سمت چپ روی **New** کلیک کن
- اسم دیتابیس را بزن:
  - `products_db`
- روی **Create** کلیک کن

#### 4) جدول محصولات را بساز (خیلی مهم)

- دیتابیس `products_db` را انتخاب کن
- برو به تب **SQL**
- این کد را Paste کن و **Go** را بزن:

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

#### 5) تست سریع

- سایت:
  - `http://localhost/shop/index.php`
  - `http://localhost/shop/products.php`
- پنل ادمین:
  - `http://localhost/shop/admin/login.php`
  - نام کاربری: `admin`
  - رمز: `1234`

حالا از پنل ادمین چند تا محصول اضافه کن.

#### 6) «عکس محصول» فعلاً چیه؟

- چون هنوز عکس واقعی محصولات را نداری، تو پنل ادمین یک **پالت رنگ** داری.
- هر رنگی انتخاب کنی، در سایت به صورت یک **کارت با نمونه رنگ** نمایش داده می‌شود.
- اگر بعداً عکس واقعی داشتی، می‌تونی تو همان فرم، یک **لینک عکس واقعی** هم وارد کنی.

---

### قسمت B) انتقال به هاست cPanel — مرحله به مرحله

#### 7) فایل‌ها را آپلود کن

- فولدر پروژه `shop` را ZIP کن
- برو داخل cPanel → **File Manager**
- برو به:
  - `public_html`
  - (یا اگر می‌خوای سایت تو ساب‌فولدر باشه، همونجا فولدر `shop` بساز)
- فایل ZIP را Upload کن
- روی ZIP کلیک کن → **Extract**

حالا باید فایل‌ها اینجا باشند:
- `public_html/shop/index.php`
- `public_html/shop/products.php`
- `public_html/shop/admin/login.php`

#### 8) دیتابیس روی هاست بساز

داخل cPanel برو به **MySQL® Databases**:

- **Create New Database**
  - یک اسم بده (مثلاً `colorshop`)
  - cPanel خودش یک پیشوند هم اضافه می‌کند (مثلاً `username_colorshop`)
- **MySQL Users**
  - یک یوزر بساز (مثلاً `colorshop_user`) و یک پسورد قوی بده
- **Add User To Database**
  - یوزر را به دیتابیس اضافه کن
  - تیک **ALL PRIVILEGES** را بزن
  - **Make Changes**

نکته مهم:
- اسم واقعی دیتابیس و یوزر روی هاست معمولاً مثل این می‌شود:
  - DB: `username_colorshop`
  - User: `username_colorshop_user`

#### 9) جدول را روی هاست بساز (Import)

- cPanel → **phpMyAdmin**
- دیتابیس جدید را انتخاب کن
- تب **SQL**
- همان دستور `CREATE TABLE products ...` را اجرا کن

#### 10) اتصال دیتابیس را تنظیم کن (خیلی مهم)

فایل زیر را روی هاست ویرایش کن:
- `public_html/shop/db.php`

این‌ها را با اطلاعات دیتابیس هاست عوض کن:
- `$username`
- `$password`
- `$dbname`

معمولاً:
- `$servername = "localhost";` درست است

#### 11) تست روی هاست

- آدرس سایت (مثال):
  - `https://your-domain.com/shop/`
- پنل:
  - `https://your-domain.com/shop/admin/login.php`

اگر صفحه سفید دیدی:
- داخل `db.php` اطلاعات را دوباره چک کن
- مطمئن شو جدول `products` ساخته شده

---

### قسمت C) چند نکته خیلی مهم (مثل بچه ۲ ساله!)

- **اگر Apache/MySQL روشن نباشد** → سایت بالا نمی‌آید.
- **اگر دیتابیس و جدول نباشد** → محصولات نمایش داده نمی‌شوند.
- **اگر `db.php` اشتباه باشد** → اتصال برقرار نمی‌شود.
- **برای اینکه چیزی در سایت ببینی** → باید از پنل ادمین محصول اضافه کنی.

