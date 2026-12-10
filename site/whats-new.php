<?php
require __DIR__ . '/inc/functions.php';
$active = 'whats-new.php';
$page_title = 'What\'s New · Monthly updates · ' . SITE_NAME;
$page_desc = 'Every month we add new openings and remove places that have closed. Here\'s what changed.';
$byId = [];
foreach (site_data()['places'] ?? [] as $p) $byId[$p['id']] = $p['name'];
foreach (site_data()['events'] ?? [] as $p) $byId[$p['id']] = $p['name'];
foreach (site_data()['stays'] ?? [] as $p) $byId[$p['id']] = $p['name'];
$changes = site_data()['changes'] ?? [];
usort($changes, fn($a, $b) => strcmp($b['date'], $a['date']));
include __DIR__ . '/inc/header.php';
?>
  <main id="main">
    <section class="page-intro wrap wrap--narrow">
      <h1>What's <strong>new</strong></h1>
      <p>We check every listing once a month. New openings go in, closures come out, and hours get corrected. This is the log.</p>
    </section>
    <section class="wrap wrap--narrow section section--tight">
      <?php foreach ($changes as $c): ?>
        <article class="log">
          <h2 class="log__date"><?= e(date('F Y', strtotime($c['date']))) ?></h2>
          <p><?= e($c['summary']) ?></p>
          <?php foreach (['added' => 'Added', 'updated' => 'Updated', 'removed' => 'Removed'] as $k => $label): ?>
            <?php if (!empty($c[$k])): ?>
              <p class="log__list"><span><?= e($label) ?>:</span>
                <?= e(implode(', ', array_map(fn($id) => $byId[$id] ?? $id, $c[$k]))) ?></p>
            <?php endif; ?>
          <?php endforeach; ?>
        </article>
      <?php endforeach; ?>
    </section>
  </main>
<?php include __DIR__ . '/inc/footer.php';
