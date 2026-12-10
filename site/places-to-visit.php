<?php
require __DIR__ . '/inc/functions.php';
$active = 'places-to-visit.php';
$page_title = 'Places to Visit · Subic Bay and Zambales · ' . SITE_NAME;
$page_desc = 'Beaches, coves, forest trails, wildlife parks and waterfront spots around Subic Bay, Olongapo, Barretto and Zambales.';
$list = places('visit');
include __DIR__ . '/inc/header.php';
?>
  <main id="main">
    <section class="page-intro wrap wrap--narrow">
      <h1>Places <strong>to visit</strong></h1>
      <p>Tigers and dolphins in the Freeport, Aeta-guided forest treks, and the coves and surf beaches up the Zambales coast. Rates and opening times change often, so check before you go.</p>
    </section>
    <section class="wrap section section--tight">
      <?php render_filters($list); ?>
      <div class="grid" data-filterable><?php foreach ($list as $p) render_card($p); ?></div>
      <p class="empty" hidden>Nothing listed for that area yet.</p>
    </section>
  </main>
<?php include __DIR__ . '/inc/footer.php';
