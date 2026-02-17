# Installer Checklist
- Configure `.env` with DB, mail, queue, and API credentials.
- Run migrations and seeders.
- Set APP_ENV=production and APP_DEBUG=false.
- Configure cron: `* * * * * php /path/to/artisan schedule:run`.
- Configure queue worker for notifications and PDF generation.
