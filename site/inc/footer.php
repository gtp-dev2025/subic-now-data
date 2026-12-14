<?php $meta = site_data()['meta'] ?? []; ?>
  <footer class="site-foot">
    <div class="wrap site-foot__in">
      <div>
        <p class="logo--foot"><img src="img/brand/subic-now-logo.svg" alt="<?= e(SITE_NAME) ?>" width="182" height="80"></p>
        <p><?= e(SITE_TAGLINE) ?>.</p>
      </div>
      <div>
        <p>Listings last checked <strong><?= e(nice_date($meta['updated'] ?? date('Y-m-d'))) ?></strong>. We refresh them twice a week.</p>
        <p>Opening hours and prices change. Check with the venue before you travel.</p>
        <p>New place or something out of date? <a href="mailto:<?= e(CONTACT_EMAIL) ?>">Tell us</a>.<?php if (FACEBOOK_URL): ?> · <a href="<?= e(FACEBOOK_URL) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?></p>
      </div>
    </div>
    <p class="wrap site-foot__copy">© <?= date('Y') ?> <?= e(SITE_NAME) ?> · data <?= e($meta['data_version'] ?? '') ?></p>
  </footer>
  <script src="js/site.js?v=<?= filemtime(__DIR__ . '/../js/site.js') ?>" defer></script>
</body>
</html>
