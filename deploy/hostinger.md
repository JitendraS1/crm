# Hostinger Deployment (Shared Hosting)

1. Upload project files outside `public_html` (e.g., `/home/u123/landerp`).
2. Copy `public/*` into `public_html` or point domain document root to `/landerp/public` when available.
3. Update `public_html/index.php` paths to `../landerp/vendor/autoload.php` and `../landerp/bootstrap/app.php`.
4. Configure `.env` for MySQL, SMTP, WhatsApp Cloud API, SMS provider.
5. Run artisan commands through SSH:
   - `php artisan key:generate`
   - `php artisan migrate --seed --force`
   - `php artisan config:cache`
   - `php artisan route:cache`
6. Set `storage` and `bootstrap/cache` writable.
