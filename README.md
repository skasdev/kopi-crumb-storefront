# Kopi & Crumb — Malaysian F&B & Retail Storefront + Owner Admin

A split-tone editorial storefront and live menu management system built with **Laravel 13**, **MySQL**, and **Tailwind CSS** for Malaysian cafés, bakeries, and local retail brands.

## Key Features
- **Split-Tone Editorial Storefront (`/`):** Live Open/Closed store status, house bestseller highlight, category-filtered menu, and Waze / Google Maps / WhatsApp quick actions.
- **Interactive WhatsApp Takeaway Cart:** Slide-over order drawer that calculates RM totals and generates pre-formatted WhatsApp pickup orders.
- **PIN-Protected Owner Portal (`/admin`):** Live control panel for uploading dish photos, updating RM prices, toggling Sold Out status, and editing opening hours.

## Local Setup
1. Clone the repository and run `composer install`.
2. Copy `.env.example` to `.env`, configure MySQL (`kopi_crumb`), and run `php artisan key:generate`.
3. Run `php artisan migrate` and `php artisan storage:link`, then start with `php artisan serve`.