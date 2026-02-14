<?php
include 'db.php';
include 'config.php';

$page_title = ($site_settings['site_title'] ?? 'کارخانه رنگ') . ' | خانه';
$active_nav = 'home';
include __DIR__ . '/partials/header.php';

// Featured products (latest 6)
$featured = [];
$sql = "SELECT id, color_code, color_name, color_base, gloss, cooking_conditions, image
        FROM products
        ORDER BY id DESC
        LIMIT 6";
if ($res = $conn->query($sql)) {
  while ($row = $res->fetch_assoc()) {
    $featured[] = $row;
  }
}

function is_hex_color($value) {
  return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value);
}
?>

<section class="relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-l from-emerald-500/10 via-sky-500/10 to-fuchsia-500/10 p-8 md:p-12">
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(255,255,255,0.10),_transparent_55%)]"></div>
  <div class="relative grid gap-8 md:grid-cols-2 md:items-center">
    <div class="space-y-5">
      <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-xs text-white/70 ring-1 ring-white/10 animate-floatUp">
        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
        تولید رنگ بر پایه رنگ + شرایط پخت دقیق
      </div>
      <h1 class="text-3xl font-extrabold tracking-tight md:text-4xl animate-floatUp" style="animation-delay: 80ms">
        <?php echo htmlspecialchars($site_settings['site_title'] ?? 'کارخانه رنگ'); ?>
      </h1>
      <p class="text-white/70 leading-farsi animate-floatUp" style="animation-delay: 140ms">
        اینجا رنگ‌ها فقط «رنگ» نیستند؛ هر محصول با یک <b>پایه رنگ</b> مشخص و <b>شرایط پخت</b> استاندارد تولید می‌شود تا نتیجه نهایی دقیقاً همان چیزی باشد که می‌خواهید.
      </p>
      <div class="flex flex-wrap gap-3 animate-floatUp" style="animation-delay: 220ms">
        <a href="<?php echo htmlspecialchars($base ?? ''); ?>/products.php" class="rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-bold text-emerald-950 transition hover:bg-emerald-400">
          مشاهده آرشیو محصولات
        </a>
        <a href="<?php echo htmlspecialchars($base ?? ''); ?>/contact.php" class="rounded-2xl bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 ring-1 ring-white/10 transition hover:bg-white/10">
          درخواست مشاوره / استعلام
        </a>
      </div>
      <div class="grid grid-cols-2 gap-3 pt-2 text-sm text-white/70 md:grid-cols-3">
        <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
          <div class="text-lg font-extrabold text-white">کنترل کیفیت</div>
          <div class="mt-1">پایداری رنگ و یکنواختی</div>
        </div>
        <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
          <div class="text-lg font-extrabold text-white">پایه‌های متنوع</div>
          <div class="mt-1">مناسب صنایع مختلف</div>
        </div>
        <div class="hidden rounded-2xl bg-white/5 p-4 ring-1 ring-white/10 md:block">
          <div class="text-lg font-extrabold text-white">پخت استاندارد</div>
          <div class="mt-1">طبق شرایط تعریف‌شده</div>
        </div>
      </div>
    </div>

    <div class="relative">
      <div class="absolute -inset-6 rounded-[2rem] bg-gradient-to-l from-emerald-500/20 via-sky-500/10 to-fuchsia-500/20 blur-2xl"></div>
      <div class="relative rounded-[2rem] border border-white/10 bg-slate-950/40 p-6 ring-1 ring-white/10">
        <div class="flex items-center justify-between">
          <div class="text-sm font-bold text-white/90">نمونه رنگ‌ها</div>
          <div class="text-xs text-white/60">براساس کد و پایه</div>
        </div>
        <div class="mt-5 grid grid-cols-6 gap-3">
          <?php
            $swatches = ['#22c55e', '#38bdf8', '#a78bfa', '#f97316', '#ef4444', '#facc15', '#14b8a6', '#fb7185', '#60a5fa', '#34d399', '#e879f9', '#cbd5e1'];
            foreach ($swatches as $c) {
              echo '<div class="h-10 rounded-2xl ring-1 ring-white/10" style="background:' . htmlspecialchars($c) . '"></div>';
            }
          ?>
        </div>
        <div class="mt-5 rounded-2xl bg-white/5 p-4 text-sm text-white/70 leading-farsi ring-1 ring-white/10">
          در پنل ادمین، تا زمان دریافت تصویر واقعی محصول، می‌توانید «نمونه رنگ» را با پالت انتخاب کنید.
        </div>
      </div>
    </div>
  </div>
</section>

<section class="mt-12">
  <div class="flex items-end justify-between gap-4">
    <div>
      <h2 class="text-2xl font-extrabold tracking-tight">محصولات منتخب</h2>
      <p class="mt-1 text-sm text-white/60">آخرین رنگ‌های اضافه‌شده به آرشیو</p>
    </div>
    <a href="<?php echo htmlspecialchars($base ?? ''); ?>/products.php" class="rounded-2xl bg-white/5 px-4 py-2 text-sm font-semibold text-white/90 ring-1 ring-white/10 transition hover:bg-white/10">
      مشاهده همه
    </a>
  </div>

  <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    <?php if (count($featured) === 0): ?>
      <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-sm text-white/70 ring-1 ring-white/10 leading-farsi">
        هنوز محصولی ثبت نشده. از پنل ادمین یک محصول اضافه کنید تا اینجا نمایش داده شود.
      </div>
    <?php else: ?>
      <?php foreach ($featured as $p): ?>
        <?php
          $img = (string)($p['image'] ?? '');
          $has_color = is_hex_color($img);
        ?>
        <div data-reveal class="group overflow-hidden rounded-3xl border border-white/10 bg-white/5 ring-1 ring-white/10 transition hover:-translate-y-1 hover:bg-white/[0.07]">
          <div class="relative h-36">
            <?php if ($has_color): ?>
              <div class="absolute inset-0" style="background: <?php echo htmlspecialchars($img); ?>"></div>
              <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 to-transparent"></div>
            <?php elseif (!empty($img)): ?>
              <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['color_name'] ?? ''); ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
              <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 to-transparent"></div>
            <?php else: ?>
              <div class="absolute inset-0 bg-slate-900"></div>
              <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 to-transparent"></div>
            <?php endif; ?>

            <div class="absolute bottom-3 right-3 left-3 flex items-center justify-between gap-3">
              <div class="min-w-0">
                <div class="truncate text-sm font-extrabold text-white"><?php echo htmlspecialchars($p['color_name'] ?? ''); ?></div>
                <div class="mt-0.5 text-xs text-white/70"><?php echo htmlspecialchars($p['color_code'] ?? ''); ?></div>
              </div>
              <div class="shrink-0 rounded-2xl bg-white/10 px-3 py-1 text-xs text-white/80 ring-1 ring-white/10">
                <?php echo htmlspecialchars($p['gloss'] ?? ''); ?>
              </div>
            </div>
          </div>

          <div class="space-y-2 p-5 text-sm text-white/70">
            <div class="flex items-center justify-between gap-3">
              <div class="text-white/60">پایه رنگ</div>
              <div class="font-semibold text-white/80"><?php echo htmlspecialchars($p['color_base'] ?? ''); ?></div>
            </div>
            <div class="text-xs text-white/60 leading-farsi">
              <span class="font-semibold text-white/70">شرایط پخت:</span>
              <?php echo nl2br(htmlspecialchars((string)($p['cooking_conditions'] ?? ''))); ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<section class="mt-10">
  <h2 class="text-2xl font-extrabold tracking-tight">چرا به ما اعتماد کنید</h2>
  <p class="mt-2 text-sm text-white/60 leading-farsi">تولید رنگ صنعتی با کنترل کیفیت و پشتیبانی فنی.</p>
  <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
      <div class="text-lg font-extrabold">سال‌ها تجربه</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">تجربه بلندمدت در صنعت رنگ و پوشش‌های صنعتی برای خودرو، ساختمان و صنایع.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
      <div class="text-lg font-extrabold">گواهینامه‌های کیفیت</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">استانداردهای ISO و کنترل کیفیت در خط تولید.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
      <div class="text-lg font-extrabold">مشتریان صنعتی</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">همکاری با خودروسازان، کارخانجات ساختمانی و صنایع مختلف.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
      <div class="text-lg font-extrabold">تضمین پایداری رنگ</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">شرایط پخت استاندارد و نتیجه قابل پیش‌بینی برای هر محصول.</p>
    </div>
    <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
      <div class="text-lg font-extrabold">پشتیبانی فنی</div>
      <p class="mt-2 text-sm text-white/70 leading-farsi">مشاوره در انتخاب پایه رنگ، شرایط پخت و کاربرد صنعتی.</p>
    </div>
  </div>
</section>

<section data-reveal class="mt-10 rounded-3xl border border-white/10 bg-white/5 p-8 ring-1 ring-white/10">
  <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
      <h2 class="text-2xl font-extrabold tracking-tight">ما که هستیم؟</h2>
      <p class="mt-3 text-white/70 leading-farsi max-w-2xl">
        <?php echo htmlspecialchars($site_settings['about_short'] ?? $site_settings['about_text'] ?? 'کارخانه رنگ‌های صنعتی با تجربه در تولید رنگ‌های پایه‌دار و شرایط پخت استاندارد.'); ?>
      </p>
    </div>
    <a href="<?php echo htmlspecialchars($base ?? ''); ?>/about.php" class="shrink-0 rounded-2xl bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 ring-1 ring-white/10 transition hover:bg-white/10">
      بیشتر بدانید
    </a>
  </div>
</section>

<section data-reveal class="mt-10 rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
  <h2 class="text-2xl font-extrabold tracking-tight">مشخصات فنی</h2>
  <p class="mt-2 text-sm text-white/60 leading-farsi">خلاصه ویژگی‌های فنی محصولات رنگ صنعتی.</p>
  <div class="mt-6 overflow-x-auto">
    <table class="w-full min-w-[520px] text-right text-sm">
      <thead>
        <tr class="border-b border-white/20">
          <th class="py-3 pl-4 text-white/80">ویژگی</th>
          <th class="py-3 pl-4 text-white/80">مشخصات</th>
        </tr>
      </thead>
      <tbody class="text-white/70">
        <tr class="border-b border-white/10">
          <td class="py-3 pl-4 font-semibold text-white/90">پایه رنگ</td>
          <td class="py-3 pl-4">اپوکسی، پلی‌اورتان، آلکید، آکریلیک و …</td>
        </tr>
        <tr class="border-b border-white/10">
          <td class="py-3 pl-4 font-semibold text-white/90">درخشندگی</td>
          <td class="py-3 pl-4">مات، نیمه‌براق، براق</td>
        </tr>
        <tr class="border-b border-white/10">
          <td class="py-3 pl-4 font-semibold text-white/90">زمان خشک شدن / پخت</td>
          <td class="py-3 pl-4">طبق دما و زمان تعریف‌شده برای هر محصول</td>
        </tr>
        <tr class="border-b border-white/10">
          <td class="py-3 pl-4 font-semibold text-white/90">مقاومت محیطی</td>
          <td class="py-3 pl-4">مقاوم در برابر رطوبت، UV و شرایط صنعتی</td>
        </tr>
        <tr>
          <td class="py-3 pl-4 font-semibold text-white/90">کاربرد</td>
          <td class="py-3 pl-4">صنعتی، ساختمانی، خودرو، دریا، الکترونیک</td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

<section class="mt-10 grid gap-6 md:grid-cols-3">
  <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
    <div class="text-lg font-extrabold">تولید طبق فرمول</div>
    <p class="mt-2 text-sm text-white/70 leading-farsi">هر رنگ با فرمول مشخص و کنترل مرحله‌به‌مرحله تولید می‌شود.</p>
  </div>
  <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
    <div class="text-lg font-extrabold">پایه رنگ + نتیجه دقیق</div>
    <p class="mt-2 text-sm text-white/70 leading-farsi">پایه رنگ مناسب انتخاب می‌شود تا پوشش، براقیت و دوام بهینه باشد.</p>
  </div>
  <div data-reveal class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
    <div class="text-lg font-extrabold">شرایط پخت استاندارد</div>
    <p class="mt-2 text-sm text-white/70 leading-farsi">زمان/دما و شرایط پخت به‌صورت شفاف روی هر محصول ثبت می‌شود.</p>
  </div>
</section>

<?php
$conn->close();
include __DIR__ . '/partials/footer.php';
?>