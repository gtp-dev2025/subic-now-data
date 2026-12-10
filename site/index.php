<?php
require __DIR__ . '/inc/functions.php';
$active = 'index.php';
$page_title = SITE_NAME . ' · Subic Bay, Olongapo & Zambales guide';
$meta = site_data()['meta'] ?? [];
$new = array_values(array_filter(places(), 'is_new'));
$eat = array_slice(array_values(array_filter(places('eat'), fn($p) => !is_new($p))), 0, 4);
$visit = array_slice(places('visit'), 0, 4);
$events = array_slice(upcoming_events(), 0, 3);
include __DIR__ . '/inc/header.php';
?>
  <main id="main">
    <section class="hero">
      <div class="wrap">
        <p class="hero__kicker">Updated <?= e(date('F Y', strtotime($meta['updated'] ?? 'now'))) ?></p>
        <h1>Subic, <strong>right now</strong></h1>
        <p class="hero__lede">The new cafes, restaurants and places worth your weekend around Subic Bay, Olongapo, Barretto and Zambales. Checked and refreshed every month.</p>
        <p class="hero__cta">
          <a class="btn" href="eat-and-drink.php">Where to eat</a>
          <a class="btn btn--ghost" href="places-to-visit.php">Where to go</a>
          <a class="btn btn--ghost" href="stay.php">Book a stay</a>
        </p>
      </div>
    </section>

    <?php if ($new): ?>
    <section class="band">
      <div class="wrap">
        <div class="sec-head">
          <h2>New <strong>this season</strong></h2>
          <a href="whats-new.php">What changed this month</a>
        </div>
        <div class="grid"><?php foreach ($new as $p) render_card($p); ?></div>
      </div>
    </section>
    <?php endif; ?>

    <?php if ($events): ?>
    <section class="wrap section">
      <div class="sec-head">
        <h2>Coming <strong>up</strong></h2>
        <a href="events.php">All events</a>
      </div>
      <div class="events"><?php foreach ($events as $ev) render_event($ev); ?></div>
    </section>
    <?php endif; ?>

    <section class="wrap section">
      <div class="sec-head">
        <h2>Local <strong>favourites</strong></h2>
        <a href="eat-and-drink.php">All cafes and restaurants</a>
      </div>
      <div class="grid"><?php foreach ($eat as $p) render_card($p); ?></div>
    </section>

    <section class="band">
      <div class="wrap">
        <div class="sec-head">
          <h2>Places <strong>to visit</strong></h2>
          <a href="places-to-visit.php">See them all</a>
        </div>
        <div class="grid"><?php foreach ($visit as $p) render_card($p); ?></div>
      </div>
    </section>
  </main>
<?php include __DIR__ . '/inc/footer.php';
