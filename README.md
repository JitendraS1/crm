# LandERP ULTRA PRO

LandERP ULTRA PRO is a Laravel-structured Real Estate CRM + ERP starter implementation designed for Hostinger-style shared hosting and modular expansion.

## What's included
- Laravel-style folder structure and route definitions
- MySQL migrations for all requested modules
- Seeders for roles, permissions, and admin user
- Web + API controller stubs with core business logic examples
- Bootstrap 5 responsive UI with the requested color palette
- Chart.js dashboard widgets
- Plot visual map prototype
- PWA assets (`manifest.json`, `service-worker.js`)
- Deployment helper for Hostinger (`deploy/hostinger.md`)

## Quick setup (when integrated into a full Laravel runtime)
1. Install dependencies with Composer in a network-enabled environment.
2. Copy `.env.example` to `.env`, configure database + SMTP/API credentials.
3. Run migrations + seeders:
   ```bash
   php artisan migrate --seed
   ```
4. Build frontend assets and serve.

## Theme Colors
- Primary: `#0C2C55`
- Secondary: `#296374`
- Accent: `#629FAD`
- Background: `#EDEDCE`
- Highlight: `#571184`
