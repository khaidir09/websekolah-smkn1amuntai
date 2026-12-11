#!/usr/bin/env bash
# Menjalankan Playwright di image resmi (host tidak perlu library sistem Chromium).
# Jalankan `pnpm build` dulu. Argumen diteruskan ke `playwright test`.
set -euo pipefail
cd "$(dirname "$0")"
VERSION=$(node -p "require('@playwright/test/package.json').version")
exec docker run --rm --network host --ipc host -v "$PWD":/work -w /work -u "$(id -u):$(id -g)" \
  -e HOME=/tmp -e CI="${CI:-}" "mcr.microsoft.com/playwright:v${VERSION}-noble" \
  node node_modules/@playwright/test/cli.js test "$@"
