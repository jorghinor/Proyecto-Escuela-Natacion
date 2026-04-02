#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

cd "$ROOT_DIR"

echo "Levantando MySQL y phpMyAdmin..."
if command -v docker-compose >/dev/null 2>&1; then
  docker-compose up -d
else
  docker compose up -d
fi

if [ ! -d "$ROOT_DIR/frontend/node_modules" ]; then
  echo "Instalando dependencias del frontend..."
  (cd "$ROOT_DIR/frontend" && npm install)
fi

echo "Iniciando backend en :8001 (log en backend/laravel.log)..."
(cd "$ROOT_DIR/backend" && php artisan serve --host=0.0.0.0 --port=8001) > "$ROOT_DIR/backend/laravel.log" 2>&1 &

echo "Iniciando frontend en :9000 (log en frontend/quasar.log)..."
(cd "$ROOT_DIR/frontend" && npm run dev -- --host 0.0.0.0 --port 9000) > "$ROOT_DIR/frontend/quasar.log" 2>&1 &

echo "Listo."
echo "Backend:   http://localhost:8001"
echo "Frontend:  http://localhost:9000"
echo "phpMyAdmin: http://localhost:8081"
