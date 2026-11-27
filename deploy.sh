#!/bin/bash
# =====================================================================
#  ScoutPro: publicare pe server (Hostico / cPanel)
#  Folosire, în Terminalul cPanel:   cd ~/repositories/scoutapp && ./deploy.sh
# =====================================================================
set -e

APP_DIR="/home/rlwrgzez/repositories/scoutapp"
PHP="/opt/alt/php83/usr/bin/php"
COMPOSER="$PHP -d disable_functions= $HOME/bin/composer"

cd "$APP_DIR"

echo "▶ Pun site-ul în mentenanță…"
$PHP artisan down --retry=30 || true

# Orice s-ar întâmpla mai jos, site-ul revine online la final
trap '$PHP artisan up >/dev/null 2>&1; echo "▶ Site-ul e din nou online."' EXIT

echo "▶ Iau codul nou de pe GitHub…"
git checkout -- public/.htaccess 2>/dev/null || true
git pull --ff-only

echo "▶ Pachete PHP…"
$COMPOSER install --no-dev --optimize-autoloader --no-interaction

echo "▶ Stiluri și JavaScript…"
npm install --no-audit --no-fund
npm run build

echo "▶ Baza de date…"
$PHP artisan migrate --force

echo "▶ Optimizare…"
$PHP artisan config:cache
$PHP artisan route:cache
$PHP artisan view:cache

echo "✅ Publicare reușită!"
