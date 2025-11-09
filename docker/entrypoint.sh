#!/bin/sh

echo "🚀 Starting Bimbel Excellent Application..."

# Wait for database to be ready
echo "⏳ Waiting for database..."
until nc -z -v -w30 db 3306
do
  echo "Waiting for database connection..."
  sleep 5
done

echo "✅ Database is ready!"

# Set proper permissions
echo "🔒 Setting permissions..."
chown -R www-data:www-data /var/www/html
chmod -R 775 /var/www/html/storage
chmod -R 775 /var/www/html/bootstrap/cache

# Create storage symlink if not exists
if [ ! -L /var/www/html/public/storage ]; then
    echo "🔗 Creating storage symlink..."
    php artisan storage:link
fi

# Run migrations
echo "📦 Running database migrations..."
php artisan migrate --force

# Clear and cache configuration
echo "🧹 Clearing cache..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo "⚡ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize for production
echo "🚀 Optimizing application..."
php artisan optimize

echo "✅ Application ready!"

# Execute the main command
exec "$@"
