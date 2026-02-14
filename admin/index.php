<?php 
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}
include '../db.php';
include __DIR__ . '/../config.php';
$base_path = rtrim($site_settings['base_path'] ?? '', '/');

$error = '';
$success = '';

function is_hex_color($value) {
  return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value);
}

// Add product (prepared statement)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add'])) {
    $color_code = trim((string)($_POST['color_code'] ?? ''));
    $color_name = trim((string)($_POST['color_name'] ?? ''));
    $color_base = trim((string)($_POST['color_base'] ?? ''));
    $gloss = trim((string)($_POST['gloss'] ?? ''));
    $cooking_conditions = trim((string)($_POST['cooking_conditions'] ?? ''));

    // "image" is a placeholder in this version: either HEX color (#RRGGBB) or an URL (optional)
    $image_color = trim((string)($_POST['image_color'] ?? ''));
    $image_url = trim((string)($_POST['image_url'] ?? ''));
    $image = '';
    if ($image_color !== '' && is_hex_color($image_color)) {
      $image = $image_color;
    } elseif ($image_url !== '') {
      $image = $image_url;
    }

    if ($color_code === '' || $color_name === '') {
      $error = 'کد رنگ و نام رنگ الزامی است.';
    } else {
      $stmt = $conn->prepare("INSERT INTO products (color_code, color_name, color_base, gloss, cooking_conditions, image) VALUES (?, ?, ?, ?, ?, ?)");
      if (!$stmt) {
        $error = 'خطا در آماده‌سازی دیتابیس.';
      } else {
        $stmt->bind_param('ssssss', $color_code, $color_name, $color_base, $gloss, $cooking_conditions, $image);
        if ($stmt->execute()) {
          $success = 'محصول با موفقیت اضافه شد.';
        } else {
          $error = 'ثبت محصول انجام نشد.';
        }
        $stmt->close();
      }
    }
}

// Delete product (prepared statement)
if (isset($_GET['delete'])) {
    $id = (int)($_GET['delete']);
    if ($id > 0) {
      $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
      if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
      }
    }
    header('Location: index.php');
    exit;
}

// Edit product (simple)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
  $id = (int)($_POST['id'] ?? 0);
  $color_code = trim((string)($_POST['color_code'] ?? ''));
  $color_name = trim((string)($_POST['color_name'] ?? ''));
  $color_base = trim((string)($_POST['color_base'] ?? ''));
  $gloss = trim((string)($_POST['gloss'] ?? ''));
  $cooking_conditions = trim((string)($_POST['cooking_conditions'] ?? ''));

  $image_color = trim((string)($_POST['image_color'] ?? ''));
  $image_url = trim((string)($_POST['image_url'] ?? ''));
  $image = '';
  if ($image_color !== '' && is_hex_color($image_color)) {
    $image = $image_color;
  } elseif ($image_url !== '') {
    $image = $image_url;
  }

  if ($id <= 0 || $color_code === '' || $color_name === '') {
    $error = 'برای ویرایش، کد و نام رنگ الزامی است.';
  } else {
    $stmt = $conn->prepare("UPDATE products SET color_code=?, color_name=?, color_base=?, gloss=?, cooking_conditions=?, image=? WHERE id=?");
    if ($stmt) {
      $stmt->bind_param('ssssssi', $color_code, $color_name, $color_base, $gloss, $cooking_conditions, $image, $id);
      if ($stmt->execute()) {
        $success = 'محصول ویرایش شد.';
      } else {
        $error = 'ویرایش انجام نشد.';
      }
      $stmt->close();
    } else {
      $error = 'خطا در آماده‌سازی دیتابیس.';
    }
  }
}

$editing_id = (int)($_GET['edit'] ?? 0);
$editing = null;
if ($editing_id > 0) {
  $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
  if ($stmt) {
    $stmt->bind_param('i', $editing_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res) $editing = $res->fetch_assoc();
    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>پنل مدیریت</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
      body { font-family: Vazirmatn, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
      .leading-farsi { line-height: 2.05; }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto max-w-6xl px-4 py-10">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <div class="text-xs text-white/60">خوش آمدید، <?php echo htmlspecialchars((string)($_SESSION['admin_username'] ?? 'ادمین')); ?></div>
          <h1 class="text-3xl font-extrabold tracking-tight">پنل مدیریت محصولات</h1>
        </div>
        <div class="flex gap-2">
          <a class="rounded-2xl bg-white/5 px-4 py-2 text-sm font-semibold text-white/90 ring-1 ring-white/10 transition hover:bg-white/10" href="<?php echo htmlspecialchars($base_path); ?>/index.php">نمایش سایت</a>
          <a class="rounded-2xl bg-rose-500/15 px-4 py-2 text-sm font-semibold text-rose-200 ring-1 ring-rose-500/30 transition hover:bg-rose-500/20" href="logout.php">خروج</a>
        </div>
      </div>

      <?php if ($error !== ''): ?>
        <div class="mt-5 rounded-3xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-200 leading-farsi">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>
      <?php if ($success !== ''): ?>
        <div class="mt-5 rounded-3xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-100 leading-farsi">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <?php
        $count = 0;
        $last_name = '';
        if ($res = $conn->query("SELECT COUNT(*) AS c FROM products")) {
          $r = $res->fetch_assoc();
          $count = (int)($r['c'] ?? 0);
        }
        if ($res = $conn->query("SELECT color_name FROM products ORDER BY id DESC LIMIT 1")) {
          $r = $res->fetch_assoc();
          $last_name = (string)($r['color_name'] ?? '');
        }
      ?>
      <div class="mt-7 grid gap-4 md:grid-cols-3">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10">
          <div class="text-xs text-white/60">تعداد محصولات</div>
          <div class="mt-2 text-3xl font-extrabold"><?php echo (int)$count; ?></div>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 ring-1 ring-white/10 md:col-span-2">
          <div class="text-xs text-white/60">آخرین محصول</div>
          <div class="mt-2 text-xl font-extrabold"><?php echo htmlspecialchars($last_name !== '' ? $last_name : '—'); ?></div>
          <div class="mt-1 text-sm text-white/60">از اینجا می‌توانید سریع محصولات را اضافه/ویرایش/حذف کنید.</div>
        </div>
      </div>

      <div class="mt-10 grid gap-6 lg:grid-cols-5">
        <div class="lg:col-span-2">
          <div class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
            <div class="flex items-end justify-between gap-3">
              <div>
                <div class="text-sm font-extrabold text-white/90"><?php echo $editing ? 'ویرایش محصول' : 'افزودن محصول جدید'; ?></div>
                <div class="mt-1 text-xs text-white/60 leading-farsi">برای «تصویر»، فعلاً از پالت رنگ استفاده کنید (یا اگر دارید لینک تصویر واقعی).</div>
              </div>
              <?php if ($editing): ?>
                <a class="rounded-2xl bg-white/5 px-3 py-2 text-xs font-semibold text-white/80 ring-1 ring-white/10 transition hover:bg-white/10" href="index.php">لغو ویرایش</a>
              <?php endif; ?>
            </div>

            <form method="post" class="mt-5 space-y-4">
              <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?php echo (int)$editing['id']; ?>">
              <?php endif; ?>

              <div>
                <label class="mb-1 block text-sm font-semibold text-white/80">کد رنگ</label>
                <input type="text" name="color_code" required
                       value="<?php echo htmlspecialchars((string)($editing['color_code'] ?? '')); ?>"
                       class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60"
                       placeholder="مثلاً: RAL 9010" />
              </div>

              <div>
                <label class="mb-1 block text-sm font-semibold text-white/80">نام رنگ</label>
                <input type="text" name="color_name" required
                       value="<?php echo htmlspecialchars((string)($editing['color_name'] ?? '')); ?>"
                       class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60"
                       placeholder="مثلاً: سفید براق" />
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="mb-1 block text-sm font-semibold text-white/80">پایه رنگ</label>
                  <input type="text" name="color_base"
                         value="<?php echo htmlspecialchars((string)($editing['color_base'] ?? '')); ?>"
                         class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60"
                         placeholder="مثلاً: اپوکسی" />
                </div>
                <div>
                  <label class="mb-1 block text-sm font-semibold text-white/80">براقیت (Gloss)</label>
                  <input type="text" name="gloss"
                         value="<?php echo htmlspecialchars((string)($editing['gloss'] ?? '')); ?>"
                         class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60"
                         placeholder="مثلاً: براق" />
                </div>
              </div>

              <div>
                <label class="mb-1 block text-sm font-semibold text-white/80">شرایط پخت</label>
                <textarea name="cooking_conditions" rows="4"
                          class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60"
                          placeholder="مثلاً: ۲۰ دقیقه در ۱۸۰ درجه"><?php echo htmlspecialchars((string)($editing['cooking_conditions'] ?? '')); ?></textarea>
              </div>

              <?php
                $editing_image = (string)($editing['image'] ?? '');
                $editing_color = is_hex_color($editing_image) ? $editing_image : '#22c55e';
                $editing_url = is_hex_color($editing_image) ? '' : $editing_image;
              ?>
              <div class="rounded-3xl border border-white/10 bg-slate-950/30 p-4 ring-1 ring-white/10">
                <div class="flex items-center justify-between gap-3">
                  <div class="text-sm font-extrabold text-white/90">تصویر (موقت)</div>
                  <div class="text-xs text-white/60">پالت رنگ یا لینک عکس</div>
                </div>
                <div class="mt-4 grid gap-3">
                  <div class="flex items-center gap-3">
                    <input type="color" name="image_color" value="<?php echo htmlspecialchars($editing_color); ?>" class="h-12 w-14 cursor-pointer rounded-2xl border-0 bg-transparent" />
                    <div class="min-w-0">
                      <div class="text-xs text-white/60">نمونه رنگ انتخابی</div>
                      <div class="mt-1 truncate text-sm font-semibold text-white/80"><?php echo htmlspecialchars($editing_color); ?></div>
                    </div>
                  </div>
                  <div>
                    <label class="mb-1 block text-xs font-semibold text-white/70">اگر تصویر واقعی دارید (اختیاری)</label>
                    <input type="text" name="image_url" value="<?php echo htmlspecialchars($editing_url); ?>"
                           class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60"
                           placeholder="https://example.com/product.jpg" />
                  </div>
                </div>
              </div>

              <button type="submit" name="<?php echo $editing ? 'update' : 'add'; ?>"
                      class="w-full rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-extrabold text-emerald-950 transition hover:bg-emerald-400">
                <?php echo $editing ? 'ذخیره تغییرات' : 'اضافه کن'; ?>
              </button>
            </form>
          </div>
        </div>

        <div class="lg:col-span-3">
          <div class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10">
            <div class="flex items-end justify-between gap-3">
              <div>
                <div class="text-sm font-extrabold text-white/90">لیست محصولات</div>
                <div class="mt-1 text-xs text-white/60 leading-farsi">برای حذف/ویرایش از دکمه‌ها استفاده کنید.</div>
              </div>
            </div>

            <div class="mt-5 overflow-x-auto">
              <table class="w-full min-w-[720px] text-right text-sm">
                <thead class="text-xs text-white/60">
                  <tr class="border-b border-white/10">
                    <th class="py-3 pl-3">نمونه</th>
                    <th class="py-3 pl-3">نام رنگ</th>
                    <th class="py-3 pl-3">کد</th>
                    <th class="py-3 pl-3">پایه</th>
                    <th class="py-3 pl-3">Gloss</th>
                    <th class="py-3">عملیات</th>
                  </tr>
                </thead>
                <tbody class="text-white/80">
                  <?php
                    $sql = "SELECT id, color_code, color_name, color_base, gloss, image FROM products ORDER BY id DESC";
                    $result = $conn->query($sql);
                    while($row = $result->fetch_assoc()) {
                      $img = (string)($row['image'] ?? '');
                      $has_color = is_hex_color($img);
                      echo '<tr class="border-b border-white/5 hover:bg-white/5 transition">';
                      echo '<td class="py-3 pl-3">';
                      if ($has_color) {
                        echo '<div class="h-9 w-9 rounded-2xl ring-2 ring-white/20" style="background:' . htmlspecialchars($img) . '"></div>';
                      } elseif ($img !== '') {
                        echo '<img src="' . htmlspecialchars($img) . '" class="h-9 w-9 rounded-2xl object-cover ring-1 ring-white/10" alt="img">';
                      } else {
                        echo '<div class="h-9 w-9 rounded-2xl bg-slate-900 ring-1 ring-white/10"></div>';
                      }
                      echo '</td>';
                      echo '<td class="py-3 pl-3 font-semibold">' . htmlspecialchars((string)$row["color_name"]) . '</td>';
                      echo '<td class="py-3 pl-3">' . htmlspecialchars((string)$row["color_code"]) . '</td>';
                      echo '<td class="py-3 pl-3">' . htmlspecialchars((string)$row["color_base"]) . '</td>';
                      echo '<td class="py-3 pl-3">' . htmlspecialchars((string)$row["gloss"]) . '</td>';
                      echo '<td class="py-3">';
                      echo '<div class="flex flex-wrap gap-2">';
                      echo '<a class="rounded-xl bg-white/5 px-3 py-2 text-xs font-semibold text-white/80 ring-1 ring-white/10 transition hover:bg-white/10" href="?edit=' . (int)$row["id"] . '">ویرایش</a>';
                      echo '<a class="rounded-xl bg-rose-500/15 px-3 py-2 text-xs font-semibold text-rose-200 ring-1 ring-rose-500/30 transition hover:bg-rose-500/20" href="?delete=' . (int)$row["id"] . '" onclick="return confirm(\'مطمئنی حذف کنم؟\')">حذف</a>';
                      echo '</div>';
                      echo '</td>';
                      echo '</tr>';
                    }
                  ?>
                </tbody>
              </table>
            </div>

          </div>
        </div>
      </div>
    </div>
</body>
</html>