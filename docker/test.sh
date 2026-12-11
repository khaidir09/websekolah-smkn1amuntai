#!/usr/bin/env bash
# Menjalankan perintah di container PHP 8.4 dengan MariaDB 12.3 sementara (sama dengan produksi).
# Contoh: docker/test.sh vendor/bin/pest --filter SchemaBaselineTest
set -euo pipefail
cd "$(dirname "$0")/.."
NET=smkn1-test-net DB=smkn1-test-db
IMG="smkn1-test-php:8.4-$(sha1sum docker/test.Dockerfile | cut -c1-8)"
docker image inspect "$IMG" >/dev/null 2>&1 || docker build -q -t "$IMG" -f docker/test.Dockerfile docker >/dev/null
docker network inspect "$NET" >/dev/null 2>&1 || docker network create "$NET" >/dev/null
if ! docker ps --format '{{.Names}}' | grep -qx "$DB"; then
  docker rm -f "$DB" >/dev/null 2>&1 || true
  docker run -d --name "$DB" --network "$NET" --tmpfs /var/lib/mysql \
    -e MARIADB_ROOT_PASSWORD=secret -e MARIADB_DATABASE=smkn1_test mariadb:12.3 >/dev/null
fi
until docker exec "$DB" mariadb-admin ping -uroot -psecret --silent >/dev/null 2>&1; do sleep 2; done
exec docker run --rm --network "$NET" -v "$PWD":/app -w /app -u "$(id -u):$(id -g)" \
  -e HOME=/tmp -e DB_CONNECTION=mariadb -e DB_HOST="$DB" -e DB_DATABASE=smkn1_test \
  -e DB_USERNAME=root -e DB_PASSWORD=secret "$IMG" "$@"
