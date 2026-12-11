<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/sync.php';

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function site_data(): array {
    static $data = null;
    if ($data === null) {
        maybe_pull();
        $raw = @file_get_contents(DATA_FILE);
        $data = $raw ? json_decode($raw, true) : null;
        if (!is_array($data)) $data = ['meta' => [], 'changes' => [], 'places' => [], 'events' => []];
    }
    return $data;
}

function places(?string $kind = null): array {
    $all = site_data()['places'] ?? [];
    $out = array_values(array_filter($all, fn($p) => ($kind === null || ($p['kind'] ?? '') === $kind) && (($p['status'] ?? 'open') !== 'closed')));
    // newest first, then alphabetical
    usort($out, function ($a, $b) {
        $na = is_new($a); $nb = is_new($b);
        if ($na !== $nb) return $na ? -1 : 1;
        return strcasecmp($a['name'], $b['name']);
    });
    return $out;
}

function stays(): array {
    $s = array_values(array_filter(site_data()['stays'] ?? [], fn($x) => !empty($x['goto_id']) && (($x['status'] ?? 'open') !== 'closed')));
    usort($s, fn($a, $b) => [array_search($a['area'], ['Subic Bay Freeport','Olongapo','Barretto','Zambales']), $a['name']] <=> [array_search($b['area'], ['Subic Bay Freeport','Olongapo','Barretto','Zambales']), $b['name']]);
    return $s;
}

function is_new(array $p): bool {
    if (!empty($p['is_new'])) {
        $added = strtotime($p['added'] ?? '') ?: time();
        return (time() - $added) < NEW_BADGE_DAYS * 86400;
    }
    return false;
}

function upcoming_events(): array {
    $today = date('Y-m-d');
    $ev = array_filter(site_data()['events'] ?? [], fn($x) => (($x['end_date'] ?: $x['date']) >= $today));
    usort($ev, fn($a, $b) => strcmp($a['date'], $b['date']));
    return array_values($ev);
}

function areas(array $list): array {
    $a = array_unique(array_map(fn($p) => $p['area'], $list));
    $order = ['Subic Bay Freeport', 'Olongapo', 'Barretto', 'Zambales'];
    $rank = fn($v) => ($i = array_search($v, $order, true)) === false ? 99 : $i;
    usort($a, fn($x, $y) => $rank($x) <=> $rank($y));
    return $a;
}

function slugify(string $s): string { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-'); }

function maps_link(array $p): string {
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($p['name'] . ', ' . $p['address']);
}

function nice_date(string $ymd): string {
    $t = strtotime($ymd);
    return $t ? date('j F Y', $t) : $ymd;
}

function opened_label(string $o): string {
    if ($o === '') return '';
    if (preg_match('/^\d{4}-\d{2}$/', $o)) return 'Opened ' . date('F Y', strtotime($o . '-01'));
    return 'Opened ' . $o;
}

function initials(string $name): string {
    $w = preg_split('/\s+/', preg_replace('/[^A-Za-z0-9 ]/', '', $name));
    $w = array_values(array_filter($w, fn($x) => !in_array(strtolower($x), ['the', 'and', 'of', 'co'])));
    return strtoupper(substr($w[0] ?? '', 0, 1) . substr($w[1] ?? '', 0, 1));
}

function render_card(array $p): void {
    $new = is_new($p);
    $hue = abs(crc32($p['id'])) % 5; ?>
    <article class="card" data-area="<?= e(slugify($p['area'])) ?>" data-type="<?= e(slugify($p['type'])) ?>">
      <div class="card__media card__media--<?= $hue ?>">
        <?php if (!empty($p['image'])): ?>
          <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy" width="640" height="400"<?php if (!empty($p['image_position']) && preg_match('/^[a-z0-9% .-]+$/i', $p['image_position'])): ?> style="object-position: <?= e($p['image_position']) ?>"<?php endif; ?>>
        <?php else: ?>
          <span class="card__mono" aria-hidden="true"><?= e(initials($p['name'])) ?></span>
        <?php endif; ?>
        <?php if ($new): ?><span class="badge">New</span><?php endif; ?>
      </div>
      <?php render_credit($p); ?>
      <div class="card__body">
        <p class="card__meta"><?= e($p['type']) ?> · <?= e($p['area']) ?></p>
        <h3 class="card__title"><?= e($p['name']) ?></h3>
        <p class="card__blurb"><?= e($p['blurb']) ?></p>
        <ul class="card__facts">
          <li><span>Where</span> <?= e($p['address']) ?></li>
          <?php if (!empty($p['hours'])): ?><li><span>Hours</span> <?= e($p['hours']) ?></li><?php endif; ?>
          <?php if (!empty($p['opened'])): ?><li><span>New</span> <?= e(opened_label($p['opened'])) ?></li><?php endif; ?>
        </ul>
        <?php if (!empty($p['tags'])): ?>
          <p class="card__tags"><?php foreach ($p['tags'] as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></p>
        <?php endif; ?>
        <p class="card__links">
          <a href="<?= e(maps_link($p)) ?>" target="_blank" rel="noopener">Map</a>
          <?php if (!empty($p['facebook'])): ?><a href="<?= e($p['facebook']) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
        </p>
      </div>
    </article>
<?php }

/** Photo credit line, e.g. "Photo: Juan dela Cruz / CC BY-SA 4.0". Shown only when the card has a photo. */
function render_credit(array $p): void {
    $c = $p['image_credit'] ?? null;
    if (empty($p['image']) || empty($c['author'])) return;
    $who = !empty($c['url'])
        ? '<a href="' . e($c['url']) . '" target="_blank" rel="noopener">' . e($c['author']) . '</a>'
        : e($c['author']);
    $lic = $c['license'] ?? '';
    if ($lic && !empty($c['license_url'])) $lic = '<a href="' . e($c['license_url']) . '" target="_blank" rel="noopener license">' . e($lic) . '</a>';
    elseif ($lic) $lic = e($lic);
    echo '<p class="card__credit">Photo: ' . $who . ($lic ? ' / ' . $lic : '') . '</p>';
}

function render_filters(array $list): void { ?>
    <div class="filters" role="group" aria-label="Filter by area">
      <button type="button" class="chip is-on" data-filter="all">All areas</button>
      <?php foreach (areas($list) as $a): ?>
        <button type="button" class="chip" data-filter="<?= e(slugify($a)) ?>"><?= e($a) ?></button>
      <?php endforeach; ?>
    </div>
<?php }

function render_event(array $ev): void { ?>
    <article class="event">
      <time class="event__date" datetime="<?= e($ev['date']) ?>">
        <span class="event__day"><?= e(date('j', strtotime($ev['date']))) ?></span>
        <span class="event__mon"><?= e(date('M', strtotime($ev['date']))) ?></span>
      </time>
      <div>
        <h3 class="event__title"><?= e($ev['name']) ?></h3>
        <p class="event__meta"><?= e($ev['venue']) ?><?= $ev['time'] ? ' · ' . e($ev['time']) : '' ?><?= $ev['end_date'] ? ' · until ' . e(nice_date($ev['end_date'])) : '' ?></p>
        <p><?= e($ev['blurb']) ?></p>
      </div>
    </article>
<?php }
