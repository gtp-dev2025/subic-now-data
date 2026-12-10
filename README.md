# Subic Now

Website and listings data for Subic Now, a guide to new cafes, restaurants, places to visit, events and GoTo-bookable hotels around Subic Bay, Olongapo, Barretto and Zambales.

## What's here

- `places.json`: all listings. Updated on the 1st of each month.
- `site/`: the PHP website.
- `.github/workflows/deploy.yml`: uploads `site/` (with the latest `places.json`) to the web server by FTP whenever either changes.

## Deploying

Two ways. Use **A** if the server is on Tailscale, a home network or anywhere GitHub can't reach; use **B** for ordinary public hosting.

### A. Server pulls from GitHub (no passwords stored anywhere)

On the server, as root, once:

```sh
git clone https://github.com/gtp-dev2025/subic-now-data /opt/subic-now-data
sh /opt/subic-now-data/deploy/pull-deploy.sh --install
```

This copies the site into `/var/www/goto/subic/guide` (override with `WEBROOT=...`) now and adds a cron job (`/etc/cron.d/subic-now`) that checks GitHub every 5 minutes and copies in anything new. Log: `/var/log/subic-now-deploy.log`. Needs git, tar and PHP. Set `WEBUSER=...` if the web server doesn't run as www-data/apache/nginx.

### B. GitHub pushes to the server by FTP/SFTP


Every push to `main` that touches `site/` or `places.json` uploads the changes automatically. You can also run it by hand: **Actions > Deploy website > Run workflow**.

It needs three repository secrets (**Settings > Secrets and variables > Actions**):

| Secret | Value |
|---|---|
| `FTP_SERVER` | FTP host, e.g. `ftp.subic.com` |
| `FTP_USERNAME` | an FTP account whose home folder is the site's folder |
| `FTP_PASSWORD` | that account's password |

Optional repository **variables** (same page, Variables tab):

| Variable | When to set it |
|---|---|
| `FTP_PROTOCOL` | `sftp` to upload over SSH/SFTP; `ftp` if FTPS fails with a TLS or certificate error. Default `ftps`. |
| `FTP_PORT` | only if your host uses a non-standard port (SFTP is often 22, 2222 or 21098) |
| `FTP_SERVER_DIR` | folder to upload into. Leave unset for an FTP account whose home is the site folder. With SFTP and your main cPanel login, set it, e.g. `public_html/guide` |

Uploads only add and update files; nothing on the server is ever deleted.

## Server-only settings

Edits to `site/config.php` on the server get overwritten by the next deploy. Put server-only settings in `config.local.php` next to it (never uploaded or overwritten), e.g.

```php
<?php define('API_TOKEN', 'long-random-secret');
```

## Listings data URL

https://raw.githubusercontent.com/gtp-dev2025/subic-now-data/main/places.json
