#!/bin/bash
echo "start worker"
docker-compose exec app php artisan queue:flush
docker-compose exec app php artisan queue:work --tries=3 --timeout=60 --sleep=3
