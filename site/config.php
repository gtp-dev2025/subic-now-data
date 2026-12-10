<?php
// Site settings.
// This file is deployed from GitHub, so edits made on the server get overwritten.
// To change a setting on the server only (for example a secret API_TOKEN), create
// config.local.php next to this file with lines like:
//     <?php define('API_TOKEN', 'your-long-random-secret');
// Anything set there wins. config.local.php is never overwritten by deploys.
if (is_file(__DIR__ . '/config.local.php')) require __DIR__ . '/config.local.php';

$defaults = [
    'SITE_NAME'        => 'Subic Now',
    'SITE_TAGLINE'     => 'What\'s new to eat, drink and do around Subic Bay, Olongapo, Barretto and Zambales',
    'SITE_URL'         => 'https://subic.com/guide',   // your address, no trailing slash
    'CONTACT_EMAIL'    => 'contact@gotoplus.com',
    'FACEBOOK_URL'     => '',
    'DATA_FILE'        => __DIR__ . '/data/places.json',
    'NEW_BADGE_DAYS'   => 90,                          // "New" badge lasts this many days

    // Booking: same GoTo booking engine subic.com posts to
    'GOTO_BOOKING_URL' => 'https://goto.plus/booking/',

    // Listings updates. GitHub deploys already upload the newest file; this pull is a backup.
    'DATA_REMOTE_URL'  => 'https://raw.githubusercontent.com/gtp-dev2025/subic-now-data/main/places.json',
    'SYNC_EVERY_HOURS' => 6,
    'API_TOKEN'        => '',                          // set only in config.local.php, never here
];
foreach ($defaults as $k => $v) if (!defined($k)) define($k, $v);

date_default_timezone_set('Asia/Manila');
