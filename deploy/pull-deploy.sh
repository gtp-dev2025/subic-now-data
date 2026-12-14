#!/bin/sh
# Subic Now: keep a web folder in sync with the GitHub repo.
# Runs on YOUR server, so it works behind Tailscale or NAT (outgoing only).
#
# One-off install (as root):
#   sh /opt/subic-now-data/deploy/pull-deploy.sh --install
#   (web folder defaults to /var/www/goto/subic/guide; override with WEBROOT=...)
# That copies the site in now and adds a cron job that checks GitHub every 5 minutes.
# Remove with: rm /etc/cron.d/subic-now
set -eu

REPO_DIR="${REPO_DIR:-/opt/subic-now-data}"
REPO_URL="https://github.com/gtp-dev2025/subic-now-data"
CONF=/etc/subic-now.conf
# A WEBROOT/WEBUSER given on the command line beats the saved settings file.
ARG_WEBROOT="${WEBROOT:-}"; ARG_WEBUSER="${WEBUSER:-}"
[ -f "$CONF" ] && . "$CONF"
[ -n "$ARG_WEBROOT" ] && WEBROOT="$ARG_WEBROOT"
[ -n "$ARG_WEBUSER" ] && WEBUSER="$ARG_WEBUSER"
WEBROOT="${WEBROOT:-/var/www/goto/subic/guide}"
[ -n "$WEBROOT" ] || { echo "Set WEBROOT, e.g. WEBROOT=/var/www/guide"; exit 1; }

if [ ! -d "$REPO_DIR/.git" ]; then
  git clone -q "$REPO_URL" "$REPO_DIR"
fi

OLD=$(git -C "$REPO_DIR" rev-parse HEAD)
git -C "$REPO_DIR" fetch -q origin main
git -C "$REPO_DIR" reset -q --hard origin/main
NEW=$(git -C "$REPO_DIR" rev-parse HEAD)

if [ "${1:-}" != "--install" ] && [ "$OLD" = "$NEW" ] && [ -f "$WEBROOT/index.php" ]; then
  exit 0   # nothing new
fi

# Check the listings file before touching the live site
php -r '
$d = json_decode(file_get_contents($argv[1]), true);
foreach (["meta","places","events","changes","stays"] as $k) if (!isset($d[$k])) exit(1);
exit(count($d["places"]) >= 5 ? 0 : 1);' "$REPO_DIR/places.json" || { echo "places.json failed checks; site left unchanged"; exit 1; }

mkdir -p "$WEBROOT"
tar -C "$REPO_DIR/site" -cf - \
  --exclude=./config.local.php \
  --exclude='./data/backup/places_*' \
  --exclude=./data/sync.log \
  --exclude=./data/.last_pull \
  . | tar -C "$WEBROOT" -xf - --no-same-owner
cp "$REPO_DIR/places.json" "$WEBROOT/data/places.json"

# The web server must be able to write to data/ (for the backup pull and logs)
OWNER="${WEBUSER:-}"
if [ -z "$OWNER" ]; then
  OWNER=$(stat -c %U "$(dirname "$WEBROOT")")
  if [ "$OWNER" = "root" ]; then
    for u in www-data apache nginx nobody; do id "$u" >/dev/null 2>&1 && { OWNER=$u; break; }; done
  fi
fi
chown -R "$OWNER" "$WEBROOT/data"
chmod 755 "$WEBROOT/data"

echo "$(date '+%F %T') deployed $(git -C "$REPO_DIR" log -1 --format='%h %s') to $WEBROOT (data owned by $OWNER)"

if [ "${1:-}" = "--install" ]; then
  printf 'WEBROOT=%s\n' "$WEBROOT" > "$CONF"
  [ -n "${WEBUSER:-}" ] && printf 'WEBUSER=%s\n' "$WEBUSER" >> "$CONF"
  cat > /etc/cron.d/subic-now <<EOF
PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin
*/5 * * * * root sh $REPO_DIR/deploy/pull-deploy.sh >> /var/log/subic-now-deploy.log 2>&1
EOF
  chmod 644 /etc/cron.d/subic-now
  echo "Installed: checks GitHub every 5 minutes. Log: /var/log/subic-now-deploy.log"
fi
