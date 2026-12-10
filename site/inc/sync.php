<?php
// Keeps data/places.json current.
//  - PULL: if DATA_REMOTE_URL is set, the site checks it every SYNC_EVERY_HOURS
//    (on a normal page view, max 4 seconds) and installs any newer version.
//  - PUSH: api/update.php accepts a new file over HTTPS with a secret token.
// Either way, install_data() validates first and keeps the previous file as a backup.

function validate_data(string $raw, ?string &$err = null): ?array {
    $d = json_decode($raw, true);
    if (!is_array($d))                                   { $err = 'Not valid JSON';            return null; }
    foreach (['meta', 'places', 'events', 'changes'] as $k)
        if (!isset($d[$k]) || !is_array($d[$k]))        { $err = "Missing \"$k\"";            return null; }
    if (empty($d['meta']['data_version']))               { $err = 'Missing meta.data_version'; return null; }
    if (count($d['places']) < 5)                         { $err = 'Too few places, refusing';  return null; }
    foreach ($d['places'] as $i => $p)
        foreach (['id', 'name', 'kind', 'area'] as $k)
            if (empty($p[$k]))                           { $err = "Place #$i missing \"$k\""; return null; }
    return $d;
}

function version_num(string $v): float { return (float)ltrim($v, 'vV'); }

/** Installs $raw if it validates and is newer than the current file. Returns [ok, message]. */
function install_data(string $raw, bool $force = false): array {
    $new = validate_data($raw, $err);
    if (!$new) return [false, $err];
    $curRaw = @file_get_contents(DATA_FILE);
    $cur = $curRaw ? json_decode($curRaw, true) : null;
    $curV = $cur['meta']['data_version'] ?? 'v0';
    $newV = $new['meta']['data_version'];
    if (!$force && version_num($newV) <= version_num($curV)) return [true, "Already up to date ($curV)"];

    $dir = dirname(DATA_FILE);
    if (!is_dir("$dir/backup")) @mkdir("$dir/backup", 0755, true);
    if ($curRaw) @file_put_contents("$dir/backup/places_$curV.json", $curRaw);
    $tmp = DATA_FILE . '.tmp';
    if (file_put_contents($tmp, json_encode($new, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) === false || !rename($tmp, DATA_FILE))
        return [false, 'Could not write data file (check folder permissions)'];
    return [true, "Updated $curV -> $newV"];
}

function fetch_url(string $url, int $timeout = 4): ?string {
    if (function_exists('curl_init')) {
        $c = curl_init($url);
        curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => $timeout,
                               CURLOPT_CONNECTTIMEOUT => $timeout, CURLOPT_USERAGENT => 'SubicNow-sync']);
        $body = curl_exec($c); $code = curl_getinfo($c, CURLINFO_HTTP_CODE); curl_close($c);
        return ($body !== false && $code === 200) ? $body : null;
    }
    $ctx = stream_context_create(['http' => ['timeout' => $timeout, 'header' => "User-Agent: SubicNow-sync\r\n"]]);
    $body = @file_get_contents($url, false, $ctx);
    return $body === false ? null : $body;
}

/** Called on page views. Cheap: does nothing unless the check interval has passed. */
function maybe_pull(): void {
    if (!DATA_REMOTE_URL) return;
    $stamp = dirname(DATA_FILE) . '/.last_pull';
    if (is_file($stamp) && time() - filemtime($stamp) < SYNC_EVERY_HOURS * 3600) return;
    $lock = @fopen($stamp, 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) return;   // another request is already checking
    touch($stamp);                                            // even on failure, wait a full interval before retrying
    $raw = fetch_url(DATA_REMOTE_URL);
    [$ok, $msg] = $raw ? install_data($raw) : [false, 'Fetch failed'];
    @file_put_contents(dirname(DATA_FILE) . '/sync.log', date('c') . " pull: $msg\n", FILE_APPEND);
    flock($lock, LOCK_UN); fclose($lock);
}
