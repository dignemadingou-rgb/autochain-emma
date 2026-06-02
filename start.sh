#!/bin/bash
set -e

echo "=== AutoChain Emma+ — Démarrage ==="

# Copier le .env si pas présent
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Générer la clé si pas définie
php artisan key:generate --force

# Créer le fichier SQLite si pas présent
mkdir -p database
touch database/database.sqlite

# Lancer les migrations
php artisan migrate --force

# Créer le lien de stockage
php artisan storage:link || true

# Vider les caches
php artisan config:clear
php artisan view:clear
php artisan route:clear

echo "=== Démarrage du serveur sur port $PORT ==="
php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
