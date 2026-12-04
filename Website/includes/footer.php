<?php $isHome = ($page ?? 'home') === 'home'; ?>
<?php if (!$isHome): ?></div><?php endif; ?>
</main>

<footer class="footer">
  <div class="wrap foot-inner">
    <a class="brand" href="<?= e(page_url('home')) ?>"><img src="<?= e(asset('img/logo.png')) ?>" alt="" width="32" height="32"><span>DayQuest</span></a>
    <p>An Android learning app for kindergarten teachers and their learners. Built with Java and Android Studio. This site runs on PHP and MySQL.</p>
  </div>
</footer>

<script src="<?= e(asset('js/validate.js')) ?>" defer></script>
<script src="<?= e(asset('js/pwa.js')) ?>" defer></script>
</body>
</html>
