# Subic Now

Website and listings data for Subic Now, a guide to new cafes, restaurants, places to visit, events and GoTo-bookable hotels around Subic Bay, Olongapo, Barretto and Zambales.

## What's here

- `places.json`: all listings. Updated on the 1st of each month.
- `site/`: the PHP website.
- `.github/workflows/deploy.yml`: uploads `site/` (with the latest `places.json`) to the web server by FTP whenever either changes.

## Deploying

Every push to `main` that touches `site/` or `places.json` uploads the changes automatically. You can also run it by hand: **Actions > Deploy website > Run workflow**.

It needs three repository secrets (**Settings > Secrets and variables > Actions**):

| Secret | Value |
|---|---|
| `FTP_SERVER` | FTP host, e.g. `ftp.subic.com` |
| `FTP_USERNAME` | an FTP account whose home folder is the site's folder |
| `FTP_PASSWORD` | that account's password |

If uploads fail with a TLS or certificate error, add a repository **variable** `FTP_PROTOCOL` with the value `ftp`.

## Server-only settings

Edits to `site/config.php` on the server get overwritten by the next deploy. Put server-only settings in `config.local.php` next to it (never uploaded or overwritten), e.g.

```php
<?php define('API_TOKEN', 'long-random-secret');
```

## Listings data URL

https://raw.githubusercontent.com/gtp-dev2025/subic-now-data/main/places.json
