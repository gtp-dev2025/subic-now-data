<?php
require __DIR__ . '/inc/functions.php';
$active = 'stay.php';
$page_title = 'Stay & Book · Hotels and resorts in Subic Bay, Barretto, Olongapo and Zambales · ' . SITE_NAME;
$page_desc = 'Book hotels and beach resorts around Subic Bay, Barretto, Olongapo and Zambales with live rates through GoTo.';
$stays = stays();
$in  = date('Y-m-d');
$out = date('Y-m-d', strtotime('+1 day'));
include __DIR__ . '/inc/header.php';
?>
  <main id="main">
    <section class="page-intro wrap wrap--narrow">
      <h1>Stay <strong>&amp; book</strong></h1>
      <p>Pick your dates, then book direct. Bookings go through GoTo's secure booking engine, the same one subic.com uses.</p>
    </section>

    <section class="wrap section section--tight">
      <div class="dates" id="dates">
        <label>Check-in <input type="date" id="dateIn" value="<?= e($in) ?>" min="<?= e($in) ?>"></label>
        <label>Check-out <input type="date" id="dateOut" value="<?= e($out) ?>" min="<?= e($out) ?>"></label>
      </div>
      <?php render_filters($stays); ?>
      <div class="grid" data-filterable>
        <?php foreach ($stays as $s): ?>
        <article class="card" data-area="<?= e(slugify($s['area'])) ?>">
          <div class="card__media card__media--1">
            <?php if (!empty($s['image'])): ?><img src="<?= e($s['image']) ?>" alt="<?= e($s['name']) ?>" loading="lazy" width="640" height="400"><?php endif; ?>
          </div>
          <?php render_credit($s); ?>
          <div class="card__body">
            <p class="card__meta">Hotel · <?= e($s['area']) ?></p>
            <h3 class="card__title"><?= e($s['name']) ?></h3>
            <p class="card__blurb"><?= e($s['blurb']) ?></p>
            <ul class="card__facts"><li><span>Where</span> <?= e($s['address']) ?></li></ul>
            <div class="book">
              <p class="book__price"><?php if (!empty($s['price_from'])): ?>from <strong>₱<?= e(number_format((int)$s['price_from'])) ?></strong> a night<?php endif; ?></p>
              <form class="book__form" action="<?= e(GOTO_BOOKING_URL) ?>" method="post">
                <input type="hidden" name="txtDateStart" value="<?= e($in) ?>">
                <input type="hidden" name="txtDateEnd" value="<?= e($out) ?>">
                <input type="hidden" name="online_hid" value="<?= e((string)(int)$s['goto_id']) ?>">
                <input type="hidden" name="txtHomePage" value="">
                <button type="submit" class="btn btn--book">Book now</button>
              </form>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <p class="empty" hidden>Nothing listed for that area yet.</p>
      <p class="fineprint">Rates shown are starting prices and can change. You'll see the live rate for your dates before you pay.</p>
    </section>
  </main>
<?php include __DIR__ . '/inc/footer.php';
