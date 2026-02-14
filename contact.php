<?php
include 'config.php';

$page_title = ($site_settings['site_title'] ?? 'کارخانه رنگ') . ' | تماس با ما';
$active_nav = 'contact';

$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Simple demo handler (no DB/email by default)
  $name = trim((string)($_POST['name'] ?? ''));
  $phone = trim((string)($_POST['phone'] ?? ''));
  $message = trim((string)($_POST['message'] ?? ''));

  if ($name === '' || $message === '') {
    $error = 'لطفاً نام و پیام را وارد کنید.';
  } else {
    $sent = true;
  }
}

include __DIR__ . '/partials/header.php';
?>

<section class="space-y-4">
  <h1 class="text-3xl font-extrabold tracking-tight">تماس با ما</h1>
  <p class="text-white/70 leading-farsi">
    برای دریافت مشاوره انتخاب پایه رنگ، استعلام قیمت، یا ثبت سفارش، پیام بگذارید. پاسخ‌گویی در اولین فرصت انجام می‌شود.
  </p>
</section>

<section class="mt-8 flex flex-wrap gap-3">
  <?php $base = rtrim($site_settings['base_path'] ?? '', '/'); ?>
  <a href="<?php echo htmlspecialchars($base); ?>/contact.php#form" class="rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-bold text-emerald-950 transition hover:bg-emerald-400">
    استعلام قیمت
  </a>
  <a href="<?php echo htmlspecialchars($base); ?>/contact.php#form" class="rounded-2xl bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 ring-1 ring-white/10 transition hover:bg-white/10">
    مشاوره فنی
  </a>
  <a href="<?php echo htmlspecialchars($base); ?>/products.php" class="rounded-2xl bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 ring-1 ring-white/10 transition hover:bg-white/10">
    مشاهده کاتالوگ محصولات
  </a>
</section>

<section class="mt-10 grid gap-8 lg:grid-cols-5">
  <div class="space-y-6 lg:col-span-2">
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
      <div class="text-sm font-extrabold text-white/90">اطلاعات تماس</div>
      <div class="mt-3 space-y-2 text-sm text-white/70">
        <div class="flex items-center justify-between gap-3">
          <span class="text-white/60">تلفن</span>
          <span class="font-semibold text-white/80"><?php echo htmlspecialchars($site_settings['contact_phone'] ?? '—'); ?></span>
        </div>
        <div class="flex items-center justify-between gap-3">
          <span class="text-white/60">ایمیل</span>
          <span class="font-semibold text-white/80"><?php echo htmlspecialchars($site_settings['contact_email'] ?? '—'); ?></span>
        </div>
        <div class="flex items-start justify-between gap-3">
          <span class="text-white/60">آدرس</span>
          <span class="text-left font-semibold text-white/80 leading-farsi"><?php echo htmlspecialchars($site_settings['contact_address'] ?? '—'); ?></span>
        </div>
      </div>
    </div>

    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
      <div class="text-sm font-extrabold text-white/90">ساعات کاری</div>
      <p class="mt-3 text-sm text-white/70 leading-farsi">
        <?php echo htmlspecialchars($site_settings['office_hours'] ?? 'شنبه تا چهارشنبه: ۸–۱۷ | پنج‌شنبه: ۸–۱۳ | جمعه تعطیل'); ?>
      </p>
    </div>

    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
      <div class="text-sm font-extrabold text-white/90">موقعیت</div>
      <div class="mt-3 overflow-hidden rounded-2xl bg-slate-900 ring-1 ring-white/10">
        <div class="flex aspect-video items-center justify-center text-sm text-white/50">
          نقشه | <?php echo htmlspecialchars($site_settings['contact_address'] ?? 'آدرس'); ?>
        </div>
      </div>
    </div>
  </div>

  <div class="lg:col-span-3">
    <div data-reveal id="form" class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
      <div class="text-sm font-extrabold text-white/90">فرم پیام</div>
      <p class="mt-2 text-xs text-white/60 leading-farsi">
        پیام خود را ارسال کنید؛ در اسرع وقت با شما تماس می‌گیریم.
      </p>

      <?php if ($error !== ''): ?>
      <div class="mt-4 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-3 text-sm text-rose-200 leading-farsi">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <?php if ($sent): ?>
      <div class="mt-4 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-3 text-sm text-emerald-100 leading-farsi">
        پیام شما ثبت شد. به زودی با شما تماس می‌گیریم.
      </div>
    <?php endif; ?>

    <form method="post" class="mt-5 space-y-4">
      <div>
        <label class="mb-1 block text-sm font-semibold text-white/80">نام</label>
        <input name="name" type="text" class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60" placeholder="مثلاً: علی رضایی" />
      </div>
      <div>
        <label class="mb-1 block text-sm font-semibold text-white/80">تلفن یا ایمیل (اختیاری)</label>
        <input name="phone" type="text" class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60" placeholder="مثلاً: 0912..." />
      </div>
      <div>
        <label class="mb-1 block text-sm font-semibold text-white/80">پیام</label>
        <textarea name="message" rows="5" class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60" placeholder="نیاز شما، پایه رنگ مدنظر، شرایط پخت و ..."></textarea>
      </div>
      <button type="submit" class="w-full rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-extrabold text-emerald-950 transition hover:bg-emerald-400">
        ارسال
      </button>
    </form>
    </div>
  </div>
</section>

<section class="mt-12">
  <h2 class="text-2xl font-extrabold tracking-tight">سوالات متداول</h2>
  <p class="mt-2 text-sm text-white/60 leading-farsi">پاسخ به پرسش‌های رایج درباره سفارش و محصولات.</p>
  <div class="mt-6 space-y-4">
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
      <div class="font-semibold text-white/90">حداقل مقدار سفارش چقدر است؟</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">بسته به نوع محصول متفاوت است. برای استعلام دقیق با ما تماس بگیرید یا فرم را پر کنید.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
      <div class="font-semibold text-white/90">آیا ارسال به سراسر کشور دارید؟</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">بله. ارسال با توجه به وزن و مقصد محاسبه می‌شود.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
      <div class="font-semibold text-white/90">آیا گارانتی یا تضمین کیفیت دارید؟</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">همه محصولات با کنترل کیفیت تولید می‌شوند. در صورت مغایرت با مشخصات اعلام‌شده، قابل پیگیری است.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
      <div class="font-semibold text-white/90">چطور می‌توانم مشاوره فنی بگیرم؟</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">از طریق تلفن، ایمیل یا فرم تماس. تیم فنی در ساعات کاری پاسخگو هستند.</p>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>

