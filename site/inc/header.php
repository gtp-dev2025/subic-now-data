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
  <meta name="google-site-verification" content="EHSVzA8jzNMXvdhm7Pexnsf8VgY5uBQTJejqLh_ek0o">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_desc) ?>">
  <link rel="canonical" href="<?= e(SITE_URL . '/' . ($active === 'index.php' ? '' : $active)) ?>">
  <meta property="og:title" content="<?= e($page_title) ?>">
  <meta property="og:description" content="<?= e($page_desc) ?>">
  <meta property="og:image" content="<?= e(SITE_URL) ?>/img/brand/share-card.jpg">
  <meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
  <meta name="theme-color" content="#034196">
  <link rel="icon" href="img/brand/subic-now-icon.svg" type="image/svg+xml">
  <link rel="icon" href="img/brand/favicon-32.png" sizes="32x32">
  <link rel="apple-touch-icon" href="img/brand/apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/site.css?v=<?= filemtime(__DIR__ . '/../css/site.css') ?>">
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  <header class="site-head">
    <div class="wrap site-head__in">
      <a class="logo" href="index.php"><img src="img/brand/subic-now-logo-horizontal.svg" alt="<?= e(SITE_NAME) ?>" width="164" height="58"></a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
      <nav id="nav" class="nav" aria-label="Main">
        <?php foreach ($nav as $href => $label): ?>
          <a href="<?= e($href) ?>"<?= $active === $href ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </header>
