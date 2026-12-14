<?php
require __DIR__ . '/inc/functions.php';
$active = 'eat-and-drink.php';
$page_title = 'Eat & Drink · New cafes and restaurants in Subic Bay · ' . SITE_NAME;
$page_desc = 'New and favourite cafes, restaurants and bars in Subic Bay Freeport, Olongapo, Barretto and Zambales, checked twice a week.';
$list = places('eat');
include __DIR__ . '/inc/header.php';
?>
  <main id="main">
    <section class="page-intro wrap wrap--narrow">
      <h1>Eat <strong>&amp; drink</strong></h1>
      <p>Specialty coffee in the Freeport, Korean bars in Olongapo, Mexican on the beach at Barretto. New openings sit at the top, marked <span class="badge badge--inline">New</span>.</p>
    </section>
    <section class="wrap section section--tight">
      <?php render_filters($list); ?>
      <div class="grid" data-filterable><?php foreach ($list as $p) render_card($p); ?></div>
      <p class="empty" hidden>Nothing listed for that area yet.</p>
    </section>
  </main>
<?php include __DIR__ . '/inc/footer.php';
