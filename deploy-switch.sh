#!/usr/bin/env bash
# ==============================================================================
# Production Theme-Switching Helper for DOM Cloud / Shared Hosting
# Safely switches between:
#   - main                   (Editorial Modernist Postcard Theme)
#   - feat/3d-sticker-canvas (One-Page Interactive 3D Sticker Canvas)
#
# Preserves database/database.sqlite, .env, and storage/app/public untouched.
# Usage:
#   ./deploy-switch.sh feat/3d-sticker-canvas
#   ./deploy-switch.sh main
# ==============================================================================

set -euo pipefail

TARGET_BRANCH="${1:-feat/3d-sticker-canvas}"

echo "=================================================="
echo "  PORTFOLIO PRODUCTION THEME SWITCHER"
echo "  Target Branch: ${TARGET_BRANCH}"
echo "=================================================="

echo "[1/4] Fetching latest remote branches..."
git fetch origin

echo "[2/4] Switching to branch '${TARGET_BRANCH}'..."
git checkout "${TARGET_BRANCH}"

echo "[3/4] Pulling latest compiled assets & templates..."
git pull origin "${TARGET_BRANCH}"

echo "[4/4] Clearing Laravel caches (view, config, route, cache)..."
php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan cache:clear

echo "--------------------------------------------------"
echo "DONE! Active theme branch: $(git branch --show-current)"
echo "Latest commit: $(git log -1 --oneline)"
echo "--------------------------------------------------"
