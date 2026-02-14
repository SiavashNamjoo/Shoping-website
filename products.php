<?php
include 'db.php';
include 'config.php';

$page_title = ($site_settings['site_title'] ?? 'کارخانه رنگ') . ' | محصولات';
$active_nav = 'products';
$base_path = rtrim($site_settings['base_path'] ?? '', '/');

function is_hex_color($value) {
  return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value);
}

// Filters (GET)
$q = trim((string)($_GET['q'] ?? ''));
$base = trim((string)($_GET['base'] ?? ''));
$gloss = trim((string)($_GET['gloss'] ?? ''));
$sort = (string)($_GET['sort'] ?? 'newest');

$allowed_sort = [
  'newest' => 'id DESC',
  'name_asc' => 'color_name ASC',
  'code_asc' => 'color_code ASC',
];
$order_by = $allowed_sort[$sort] ?? $allowed_sort['newest'];

// Options for selects (distinct values)
$bases = [];
$glosses = [];
if ($res = $conn->query("SELECT DISTINCT color_base FROM products WHERE color_base IS NOT NULL AND color_base <> '' ORDER BY color_base ASC")) {
  while ($r = $res->fetch_assoc()) $bases[] = (string)$r['color_base'];
}
if ($res = $conn->query("SELECT DISTINCT gloss FROM products WHERE gloss IS NOT NULL AND gloss <> '' ORDER BY gloss ASC")) {
  while ($r = $res->fetch_assoc()) $glosses[] = (string)$r['gloss'];
}

// Build WHERE dynamically + prepared statement
$where = [];
$params = [];
$types = '';

if ($base !== '') { $where[] = "color_base = ?"; $params[] = $base; $types .= 's'; }
if ($gloss !== '') { $where[] = "gloss = ?"; $params[] = $gloss; $types .= 's'; }
if ($q !== '') {
  $where[] = "(color_name LIKE ? OR color_code LIKE ?)";
  $like = '%' . $q . '%';
  $params[] = $like; $params[] = $like;
  $types .= 'ss';
}

$sql = "SELECT id, color_code, color_name, color_base, gloss, cooking_conditions, image FROM products";
if (count($where)) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY " . $order_by;

$products = [];
try {
  $stmt = $conn->prepare($sql);
  if ($stmt) {
    if (count($params)) {
      $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
      while ($row = $result->fetch_assoc()) $products[] = $row;
    }
    $stmt->close();
  }
} catch (mysqli_sql_exception $e) {
  throw $e;
}

include __DIR__ . '/partials/header.php';
?>

<section class="space-y-2">
  <h1 class="text-3xl font-extrabold tracking-tight">آرشیو محصولات</h1>
  <p class="text-sm text-white/60 leading-farsi">
    فیلتر کنید، جستجو کنید و مرتب‌سازی را تغییر دهید. هر کارت شامل کد رنگ، پایه، براقیت و شرایط پخت است.
  </p>
</section>

<section data-reveal class="mt-6 rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
  <form method="get" class="grid gap-4 md:grid-cols-12 md:items-end">
    <div class="md:col-span-5">
      <label class="mb-1 block text-sm font-semibold text-white/80">جستجو (نام یا کد)</label>
      <input name="q" value="<?php echo htmlspecialchars($q); ?>" type="text"
             class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60"
             placeholder="مثلاً: RAL 9010 یا سفید" />
    </div>

    <div class="md:col-span-3">
      <label class="mb-1 block text-sm font-semibold text-white/80">پایه رنگ</label>
      <select name="base" class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60">
        <option value="">همه</option>
        <?php foreach ($bases as $b): ?>
          <option value="<?php echo htmlspecialchars($b); ?>" <?php echo ($b === $base) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($b); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="md:col-span-2">
      <label class="mb-1 block text-sm font-semibold text-white/80">براقیت</label>
      <select name="gloss" class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60">
        <option value="">همه</option>
        <?php foreach ($glosses as $g): ?>
          <option value="<?php echo htmlspecialchars($g); ?>" <?php echo ($g === $gloss) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($g); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="md:col-span-2">
      <label class="mb-1 block text-sm font-semibold text-white/80">مرتب‌سازی</label>
      <select name="sort" class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60">
        <option value="newest" <?php echo ($sort === 'newest') ? 'selected' : ''; ?>>جدیدترین</option>
        <option value="name_asc" <?php echo ($sort === 'name_asc') ? 'selected' : ''; ?>>نام (الف→ی)</option>
        <option value="code_asc" <?php echo ($sort === 'code_asc') ? 'selected' : ''; ?>>کد رنگ (صعودی)</option>
      </select>
    </div>

    <div class="md:col-span-12 flex flex-wrap gap-3 pt-1">
      <button type="submit" class="rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-extrabold text-emerald-950 transition hover:bg-emerald-400">
        اعمال فیلتر
      </button>
      <a href="<?php echo htmlspecialchars($base_path); ?>/products.php" class="rounded-2xl bg-white/5 px-5 py-3 text-sm font-semibold text-white/90 ring-1 ring-white/10 transition hover:bg-white/10">
        پاک کردن
      </a>
      <div class="mr-auto text-xs text-white/50 self-center">
        تعداد نتیجه: <?php echo (int)count($products); ?>
      </div>
    </div>
  </form>
</section>

<section class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
  <?php if (count($products) === 0): ?>
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-sm text-white/70 ring-1 ring-white/10 leading-farsi sm:col-span-2 lg:col-span-3">
      نتیجه‌ای یافت نشد. فیلترها را تغییر دهید یا محصول جدیدی اضافه کنید.
    </div>
  <?php else: ?>
    <?php foreach ($products as $p): ?>
      <?php
        $img = (string)($p['image'] ?? '');
        $has_color = is_hex_color($img);
      ?>
      <article data-reveal class="group overflow-hidden rounded-3xl border border-white/10 bg-white/5 ring-1 ring-white/10 transition hover:-translate-y-1 hover:bg-white/[0.07]">
        <div class="relative h-40">
          <?php if ($has_color): ?>
            <div class="absolute inset-0" style="background: <?php echo htmlspecialchars($img); ?>"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent"></div>
          <?php elseif ($img !== ''): ?>
            <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['color_name'] ?? ''); ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent"></div>
          <?php else: ?>
            <div class="absolute inset-0 bg-slate-900"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent"></div>
          <?php endif; ?>

          <div class="absolute bottom-3 right-3 left-3 flex items-center justify-between gap-3">
            <div class="min-w-0">
              <h3 class="truncate text-sm font-extrabold text-white"><?php echo htmlspecialchars($p['color_name'] ?? ''); ?></h3>
              <div class="mt-0.5 text-xs text-white/70"><?php echo htmlspecialchars($p['color_code'] ?? ''); ?></div>
            </div>
            <?php if ($has_color): ?>
              <div class="h-9 w-9 rounded-2xl ring-2 ring-white/30" style="background: <?php echo htmlspecialchars($img); ?>"></div>
            <?php endif; ?>
          </div>
        </div>

        <div class="space-y-3 p-5 text-sm text-white/70">
          <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl bg-slate-950/30 p-3 ring-1 ring-white/10">
              <div class="text-xs text-white/60">پایه رنگ</div>
              <div class="mt-1 font-semibold text-white/80"><?php echo htmlspecialchars($p['color_base'] ?? ''); ?></div>
            </div>
            <div class="rounded-2xl bg-slate-950/30 p-3 ring-1 ring-white/10">
              <div class="text-xs text-white/60">براقیت (Gloss)</div>
              <div class="mt-1 font-semibold text-white/80"><?php echo htmlspecialchars($p['gloss'] ?? ''); ?></div>
            </div>
          </div>

          <div class="rounded-2xl bg-slate-950/30 p-3 text-xs text-white/60 ring-1 ring-white/10 leading-farsi">
            <span class="font-semibold text-white/70">شرایط پخت:</span>
            <?php echo nl2br(htmlspecialchars((string)($p['cooking_conditions'] ?? ''))); ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</section>

<?php
$conn->close();
include __DIR__ . '/partials/footer.php';
?>

