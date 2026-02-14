  </main>

  <footer class="border-t border-white/10 bg-slate-950/60">
    <div class="mx-auto grid max-w-6xl gap-6 px-4 py-10 md:grid-cols-2 md:items-center">
      <div class="space-y-2">
        <div class="text-sm font-bold text-white/90"><?php echo htmlspecialchars($site_settings['site_title'] ?? 'کارخانه رنگ'); ?></div>
        <p class="text-sm text-white/60 leading-farsi">
          <?php echo htmlspecialchars($site_settings['site_description'] ?? ''); ?>
        </p>
      </div>
      <div class="flex flex-col gap-2 text-sm text-white/60 md:items-end">
        <div><?php echo htmlspecialchars($site_settings['footer_text'] ?? ''); ?></div>
        <?php $base = rtrim($site_settings['base_path'] ?? '', '/'); ?>
        <a class="text-white/70 underline decoration-white/20 underline-offset-4 transition hover:text-white" href="<?php echo htmlspecialchars($base); ?>/admin/login.php">ورود ادمین</a>
      </div>
    </div>
  </footer>

  <script>
    // Mobile nav toggle
    (function () {
      const btn = document.getElementById('mobileNavBtn');
      const panel = document.getElementById('mobileNav');
      if (!btn || !panel) return;
      btn.addEventListener('click', () => panel.classList.toggle('hidden'));
    })();

    // Simple reveal-on-scroll animation
    (function () {
      const els = document.querySelectorAll('[data-reveal]');
      if (!els.length) return;
      const reveal = (el) => {
        el.classList.remove('opacity-0', 'translate-y-3');
        el.classList.add('opacity-100', 'translate-y-0');
      };
      const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
          if (e.isIntersecting) {
            reveal(e.target);
            io.unobserve(e.target);
          }
        });
      }, { threshold: 0.12 });

      els.forEach((el) => {
        el.classList.add('opacity-0', 'translate-y-3', 'transition', 'duration-700', 'ease-out');
        io.observe(el);
      });
    })();
  </script>
</body>
</html>
