#!/bin/bash

# Health check script for PHP-FPM service
set -e

# Check if PHP-FPM is running
if ! pgrep -f php-fpm > /dev/null; then
    echo "PHP-FPM process not found"
    exit 1
fi

# Check database connection
php -r "
try {
    \$pdo = new PDO('pgsql:host=postgres;port=5432;dbname=ecommerce', 'laravel', file_get_contents('/run/secrets/postgres_password'));
    \$pdo->query('SELECT 1');
    echo 'Database: OK' . PHP_EOL;
} catch (Exception \$e) {
    echo 'Database: FAILED - ' . \$e->getMessage() . PHP_EOL;
    exit(1);
}
"

# Check Redis connection
php -r "
try {
    \$redis = new Redis();
    \$redis->connect('redis', 6379);
    if (getenv('REDIS_PASSWORD')) {
        \$redis->auth(getenv('REDIS_PASSWORD'));
    }
    \$redis->ping();
    echo 'Redis: OK' . PHP_EOL;
} catch (Exception \$e) {
    echo 'Redis: FAILED - ' . \$e->getMessage() . PHP_EOL;
    exit(1);
}
"

# Check Elasticsearch connection
if ! curl -f -s http://elasticsearch:9200/_cluster/health > /dev/null; then
    echo "Elasticsearch: FAILED"
    exit 1
fi
echo "Elasticsearch: OK"

# Check Laravel application
cd /var/www/html
if ! php artisan tinker --execute="echo 'Laravel: OK';" 2>/dev/null; then
    echo "Laravel: FAILED"
    exit 1
fi

echo "All health checks passed!"
exit 0