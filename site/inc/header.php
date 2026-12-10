<?php
/** @var string $page_title  @var string $page_desc  @var string $active */
$page_title = $page_title ?? SITE_NAME;
$page_desc  = $page_desc ?? SITE_TAGLINE;
$active     = $active ?? '';
$meta = site_data()['meta'] ?? [];
$nav = [
  'index.php'          => 'Home',
  'eat-and-drink.php'  => 'Eat & Drink',
  'places-to-visit.php'=> 'Places to Visit',
  'stay.php'           => 'Stay & Book',
  'events.php'         => 'Events',
  'whats-new.php'      => 'What\'s New',
];
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_desc) ?>">
  <link rel="canonical" href="<?= e(SITE_URL . '/' . ($active === 'index.php' ? '' : $active)) ?>">
  <meta property="og:title" content="<?= e($page_title) ?>">
  <meta property="og:description" content="<?= e($page_desc) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/site.css?v=<?= e($meta['data_version'] ?? '1') ?>">
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  <header class="site-head">
    <div class="wrap site-head__in">
      <a class="logo" href="index.php"><?= e(SITE_NAME) ?></a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
      <nav id="nav" class="nav" aria-label="Main">
        <?php foreach ($nav as $href => $label): ?>
          <a href="<?= e($href) ?>"<?= $active === $href ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </header>
