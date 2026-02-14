<?php
// Shared header for all public pages (RTL + Tailwind CDN)
// Requires: include 'config.php' before including this file (so $site_settings exists)
$base = rtrim($site_settings['base_path'] ?? '', '/');
$page_title = isset($page_title) ? $page_title : ($site_settings['site_title'] ?? 'سایت کارخانه رنگ');
$active_nav = isset($active_nav) ? $active_nav : '';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($site_settings['site_description'] ?? ''); ?>" />

  <!-- Tailwind via CDN (simple cPanel-friendly setup) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Vazirmatn', 'ui-sans-serif', 'system-ui']
          },
          keyframes: {
            floatUp: { '0%': { transform: 'translateY(12px)', opacity: '0' }, '100%': { transform: 'translateY(0)', opacity: '1' } },
            shimmer: { '0%': { backgroundPosition: '0% 50%' }, '100%': { backgroundPosition: '100% 50%' } }
          },
          animation: {
            floatUp: 'floatUp 700ms ease-out both',
            shimmer: 'shimmer 10s ease-in-out infinite'
          }
        }
      }
    }
  </script>

  <!-- Persian font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <style>
    body { font-family: Vazirmatn, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
    /* Improve readability of long Persian text blocks */
    .leading-farsi { line-height: 2.05; }
  </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 selection:bg-emerald-500/20 selection:text-emerald-50">
  <header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/70 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
      <a href="<?php echo htmlspecialchars($base); ?>/index.php" class="group flex items-center gap-3">
        <div class="h-10 w-10 overflow-hidden rounded-xl bg-white/10 ring-1 ring-white/10">
          <?php if (!empty($site_settings['site_logo'])): ?>
            <img src="<?php echo htmlspecialchars($site_settings['site_logo']); ?>" alt="لوگو" class="h-full w-full object-cover">
          <?php else: ?>
            <div class="grid h-full w-full place-items-center text-xs text-white/70">LOGO</div>
          <?php endif; ?>
        </div>
        <div class="leading-tight">
          <div class="text-sm font-extrabold tracking-tight"><?php echo htmlspecialchars($site_settings['site_title'] ?? 'کارخانه رنگ'); ?></div>
          <div class="text-xs text-white/60"><?php echo htmlspecialchars($site_settings['site_description'] ?? ''); ?></div>
        </div>
      </a>

      <nav class="hidden items-center gap-2 text-sm md:flex">
        <?php
          $nav = [
            'home' => ['label' => 'خانه', 'href' => $base . '/index.php'],
            'products' => ['label' => 'محصولات', 'href' => $base . '/products.php'],
            'about' => ['label' => 'درباره ما', 'href' => $base . '/about.php'],
            'contact' => ['label' => 'تماس با ما', 'href' => $base . '/contact.php'],
          ];
          foreach ($nav as $key => $item) {
            $is_active = ($active_nav === $key);
            $cls = $is_active
              ? 'bg-white/10 text-white ring-1 ring-white/10'
              : 'text-white/70 hover:text-white hover:bg-white/5';
            echo '<a class="rounded-xl px-3 py-2 transition ' . $cls . '" href="' . htmlspecialchars($item['href']) . '">' . htmlspecialchars($item['label']) . '</a>';
          }
        ?>
      </nav>

      <button id="mobileNavBtn" class="inline-flex items-center justify-center rounded-xl bg-white/5 px-3 py-2 text-sm text-white/80 ring-1 ring-white/10 transition hover:bg-white/10 md:hidden" type="button">
        منو
      </button>
    </div>

    <div id="mobileNav" class="hidden border-t border-white/10 bg-slate-950/90 md:hidden">
      <div class="mx-auto grid max-w-6xl gap-1 px-4 py-3 text-sm">
        <?php
          foreach ($nav as $key => $item) {
            $is_active = ($active_nav === $key);
            $cls = $is_active ? 'bg-white/10 text-white' : 'text-white/80 hover:bg-white/5';
            echo '<a class="rounded-xl px-3 py-2 transition ' . $cls . '" href="' . htmlspecialchars($item['href']) . '">' . htmlspecialchars($item['label']) . '</a>';
          }
        ?>
      </div>
    </div>
  </header>

  <main class="mx-auto w-full max-w-6xl px-4 py-10">
