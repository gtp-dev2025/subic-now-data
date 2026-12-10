<?php
// Push endpoint for listings data.
//   GET  /api/update.php                      -> current version (public, harmless)
//   POST /api/update.php  (body = places.json)
//        Header: Authorization: Bearer <API_TOKEN from config.php>
//        Optional: ?force=1 to install even if the version isn't higher
//   POST /api/update.php?pull=1  (with token)  -> pull from DATA_REMOTE_URL right now
require __DIR__ . '/../config.php';
require __DIR__ . '/../inc/sync.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function out(int $code, array $body): void { http_response_code($code); echo json_encode($body, JSON_UNESCAPED_SLASHES); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $cur = json_decode((string)@file_get_contents(DATA_FILE), true);
    out(200, ['version' => $cur['meta']['data_version'] ?? null, 'updated' => $cur['meta']['updated'] ?? null]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(405, ['ok' => false, 'error' => 'Use GET or POST']);

if (strlen(API_TOKEN) < 32) out(503, ['ok' => false, 'error' => 'API disabled: set a long API_TOKEN in config.php']);
$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
if (!preg_match('/^Bearer\s+(.+)$/i', $auth, $m) || !hash_equals(API_TOKEN, trim($m[1]))) {
    sleep(1);
    out(401, ['ok' => false, 'error' => 'Bad or missing token']);
}

if (isset($_GET['pull'])) {
    if (!DATA_REMOTE_URL) out(400, ['ok' => false, 'error' => 'DATA_REMOTE_URL not set']);
    $raw = fetch_url(DATA_REMOTE_URL, 10);
    if (!$raw) out(502, ['ok' => false, 'error' => 'Could not fetch DATA_REMOTE_URL']);
} else {
    $raw = file_get_contents('php://input', false, null, 0, 2000000);
}

[$ok, $msg] = install_data((string)$raw, isset($_GET['force']));
@file_put_contents(dirname(DATA_FILE) . '/sync.log', date('c') . ' push: ' . $msg . "\n", FILE_APPEND);
out($ok ? 200 : 422, ['ok' => $ok, 'message' => $msg]);
