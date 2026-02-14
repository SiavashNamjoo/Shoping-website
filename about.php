<?php
include 'config.php';

$page_title = ($site_settings['site_title'] ?? 'کارخانه رنگ') . ' | درباره ما';
$active_nav = 'about';
$industries = $site_settings['industries'] ?? ['خودروسازی', 'ساختمان', 'صنایع غذایی', 'دریایی', 'الکترونیک'];
if (!is_array($industries)) $industries = [$industries];
include __DIR__ . '/partials/header.php';
?>

<section class="space-y-4">
  <h1 class="text-3xl font-extrabold tracking-tight">درباره ما</h1>
  <p class="text-white/70 leading-farsi">
    <?php echo nl2br(htmlspecialchars($site_settings['about_text'] ?? 'ما یک کارخانه تولید رنگ هستیم که محصولات را بر پایه رنگ و شرایط پخت استاندارد تولید می‌کند.')); ?>
  </p>
</section>

<section data-reveal class="mt-10 rounded-3xl border border-white/10 bg-white/5 p-8 ring-1 ring-white/10">
  <h2 class="text-2xl font-extrabold tracking-tight">تاریخچه</h2>
  <p class="mt-3 text-white/70 leading-farsi">
    از سال <?php echo htmlspecialchars($site_settings['company_years'] ?? '۱۳۸۵'); ?> تأسیس شدیم و از آن زمان در تولید رنگ‌های صنعتی و ساختمانی فعال هستیم. هدف ما همیشه تولید محصول با کیفیت، پایه رنگ مشخص و شرایط پخت استاندارد برای صنایع مختلف بوده است.
  </p>
</section>

<section class="mt-10">
  <h2 class="text-2xl font-extrabold tracking-tight">ارزش‌های ما</h2>
  <p class="mt-2 text-sm text-white/60 leading-farsi">آنچه برای ما مهم است.</p>
  <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
      <div class="text-lg font-extrabold">کیفیت</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">کنترل کیفیت در هر مرحله تولید.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
      <div class="text-lg font-extrabold">شفافیت</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">مشخصات فنی و شرایط پخت شفاف روی هر محصول.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
      <div class="text-lg font-extrabold">مشتری‌محوری</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">پاسخگویی و همراهی در انتخاب و سفارش.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
      <div class="text-lg font-extrabold">نوآوری</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">توسعه فرمول‌ها و بهبود فرآیندها.</p>
    </div>
  </div>
</section>

<section class="mt-10">
  <h2 class="text-2xl font-extrabold tracking-tight">صنایع تحت پوشش</h2>
  <p class="mt-2 text-sm text-white/60 leading-farsi">رنگ‌های ما در صنایع مختلف به کار می‌روند.</p>
  <div class="mt-6 flex flex-wrap gap-3">
    <?php foreach ($industries as $ind): ?>
      <span class="rounded-2xl bg-white/5 px-4 py-2 text-sm font-semibold text-white/80 ring-1 ring-white/10">
        <?php echo htmlspecialchars($ind); ?>
      </span>
    <?php endforeach; ?>
  </div>
</section>

<section class="mt-10">
  <h2 class="text-2xl font-extrabold tracking-tight">گواهینامه‌ها</h2>
  <p class="mt-2 text-sm text-white/60 leading-farsi">استانداردهای کیفیت و ایمنی.</p>
  <div class="mt-6 flex flex-wrap gap-4">
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 px-6 py-4 ring-1 ring-white/10">
      <div class="text-sm font-extrabold text-white/90">ISO 9001</div>
      <div class="mt-1 text-xs text-white/60">سیستم مدیریت کیفیت</div>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 px-6 py-4 ring-1 ring-white/10">
      <div class="text-sm font-extrabold text-white/90">ISO 14001</div>
      <div class="mt-1 text-xs text-white/60">مدیریت زیست‌محیطی</div>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 px-6 py-4 ring-1 ring-white/10">
      <div class="text-sm font-extrabold text-white/90">کنترل کیفی</div>
      <div class="mt-1 text-xs text-white/60">آزمایشگاه اختصاصی</div>
    </div>
  </div>
</section>

<section class="mt-10">
  <h2 class="text-2xl font-extrabold tracking-tight">آمار</h2>
  <p class="mt-2 text-sm text-white/60 leading-farsi">عددی از آنچه انجام داده‌ایم.</p>
  <div class="mt-6 grid gap-4 sm:grid-cols-3">
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10 text-center">
      <div class="text-3xl font-extrabold text-emerald-400">۱۵+</div>
      <div class="mt-1 text-sm text-white/60">سال تجربه</div>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10 text-center">
      <div class="text-3xl font-extrabold text-emerald-400">۵۰+</div>
      <div class="mt-1 text-sm text-white/60">نوع محصول</div>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10 text-center">
      <div class="text-3xl font-extrabold text-emerald-400">۱۰۰+</div>
      <div class="mt-1 text-sm text-white/60">مشتری صنعتی</div>
    </div>
  </div>
</section>

<section class="mt-10 grid gap-6 md:grid-cols-3">
  <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
    <div class="text-lg font-extrabold">ماموریت</div>
    <p class="mt-2 text-sm text-white/70 leading-farsi">ساخت رنگ‌هایی با کیفیت پایدار، نتیجه قابل پیش‌بینی و مشخصات فنی شفاف.</p>
  </div>
  <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
    <div class="text-lg font-extrabold">تخصص</div>
    <p class="mt-2 text-sm text-white/70 leading-farsi">انتخاب پایه رنگ مناسب و کنترل شرایط پخت برای رسیدن به براقیت و دوام هدف.</p>
  </div>
  <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
    <div class="text-lg font-extrabold">تعهد</div>
    <p class="mt-2 text-sm text-white/70 leading-farsi">پاسخگویی، همراهی در انتخاب رنگ و ارائه اطلاعات دقیق برای مصرف صنعتی و ساختمانی.</p>
  </div>
</section>

<section class="mt-12">
  <h2 class="text-2xl font-extrabold tracking-tight">روند تولید (خلاصه)</h2>
  <p class="mt-2 text-sm text-white/60 leading-farsi">یک نگاه ساده و قابل فهم به اینکه محصول چطور ساخته می‌شود.</p>

  <div class="mt-6 grid gap-4 md:grid-cols-4">
    <?php
      $steps = [
        ['t' => '۱) انتخاب پایه رنگ', 'd' => 'انتخاب پایه مناسب بر اساس کاربرد و ویژگی‌های مورد انتظار.'],
        ['t' => '۲) ترکیب و آسیاب', 'd' => 'ترکیب مواد و رسیدن به یکنواختی و پخش مناسب رنگدانه‌ها.'],
        ['t' => '۳) کنترل براقیت', 'd' => 'تنظیم Gloss برای نتیجه نهایی (مات تا براق).'],
        ['t' => '۴) پخت و تثبیت', 'd' => 'اجرای شرایط پخت استاندارد برای دوام و چسبندگی بهتر.'],
      ];
      foreach ($steps as $s) {
        echo '<div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">';
        echo '<div class="text-sm font-extrabold text-white">' . htmlspecialchars($s['t']) . '</div>';
        echo '<div class="mt-2 text-sm text-white/70 leading-farsi">' . htmlspecialchars($s['d']) . '</div>';
        echo '</div>';
      }
    ?>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>

