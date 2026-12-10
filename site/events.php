<?php
require __DIR__ . '/inc/functions.php';
$active = 'events.php';
$page_title = 'Events in Subic Bay · ' . SITE_NAME;
$page_desc = 'Festivals and events coming up around Subic Bay, Olongapo and Zambales.';
$events = upcoming_events();
include __DIR__ . '/inc/header.php';
?>
  <main id="main">
    <section class="page-intro wrap wrap--narrow">
      <h1>Coming <strong>up</strong></h1>
      <p>Festivals, food fairs and nights out around the bay. Past events drop off this page automatically.</p>
    </section>
    <section class="wrap wrap--narrow section section--tight">
      <?php if ($events): ?>
        <div class="events"><?php foreach ($events as $ev) render_event($ev); ?></div>
      <?php else: ?>
        <p class="empty">No events listed right now. The next monthly update will add what's coming.</p>
      <?php endif; ?>
    </section>
  </main>
<?php include __DIR__ . '/inc/footer.php';
