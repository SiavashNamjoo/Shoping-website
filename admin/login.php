<?php
session_start();
include __DIR__ . '/../config.php';
$base_path = rtrim($site_settings['base_path'] ?? '', '/');

$error = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    // نسخه ساده (بعداً می‌تونیم از دیتابیس/هش پسورد استفاده کنیم)
    if ($username === 'admin' && $password === '1234') {
        $_SESSION['loggedin'] = true;
        $_SESSION['admin_username'] = $username;
        header('Location: index.php');
        exit;
    }

    $error = 'نام کاربری یا رمز اشتباه است.';
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ورود ادمین</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
      body { font-family: Vazirmatn, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="relative min-h-screen overflow-hidden">
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(34,197,94,0.18),_transparent_55%)]"></div>
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom,_rgba(56,189,248,0.14),_transparent_55%)]"></div>

      <div class="relative mx-auto grid min-h-screen max-w-6xl place-items-center px-4 py-10">
        <div class="w-full max-w-md">
          <div class="mb-6 text-center">
            <div class="mx-auto inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-xs text-white/70 ring-1 ring-white/10">
              پنل مدیریت محصولات
            </div>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight">ورود ادمین</h1>
            <p class="mt-2 text-sm text-white/60">برای مدیریت آرشیو رنگ‌ها وارد شوید.</p>
          </div>

          <div class="rounded-3xl border border-white/10 bg-white/5 p-6 ring-1 ring-white/10 backdrop-blur">
            <?php if ($error !== ''): ?>
              <div class="mb-4 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-3 text-sm text-rose-200">
                <?php echo htmlspecialchars($error); ?>
              </div>
            <?php endif; ?>

            <form method="post" class="space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-white/80">نام کاربری</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars((string)($_POST['username'] ?? '')); ?>"
                           class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60"
                           placeholder="مثلاً: admin" autocomplete="username" />
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold text-white/80">رمز عبور</label>
                    <input type="password" name="password"
                           class="w-full rounded-2xl bg-slate-950/40 px-4 py-3 text-sm text-white/90 ring-1 ring-white/10 outline-none transition focus:ring-2 focus:ring-emerald-400/60"
                           placeholder="رمز عبور" autocomplete="current-password" />
                </div>
                <button type="submit" class="w-full rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-extrabold text-emerald-950 transition hover:bg-emerald-400">
                  ورود
                </button>
            </form>

            <div class="mt-4 text-xs text-white/50 leading-relaxed">
              نسخه فعلی: نام کاربری <span class="font-semibold text-white/70">admin</span> و رمز <span class="font-semibold text-white/70">1234</span>.\n
              بعداً می‌تونیم امنیت را با پسورد هش‌شده و دیتابیس قوی‌تر کنیم.
            </div>
          </div>

          <div class="mt-6 text-center">
            <a href="<?php echo htmlspecialchars($base_path); ?>/index.php" class="text-sm text-white/70 underline decoration-white/20 underline-offset-4 transition hover:text-white">بازگشت به سایت</a>
          </div>
        </div>
      </div>
    </div>
</body>
</html>