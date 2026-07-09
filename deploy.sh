#!/bin/bash
docker-compose down
docker-compose build --no-cache
docker-compose up -d
sleep 5
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan view:clear
./frontend-build.sh
docker-compose restart app
echo "OK. Open http://localhost:8080"
