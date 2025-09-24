# 🚀 Getting Started with Laravel App

## Installation


Clone the repo:

```bash
git clone https://github.com/hamidAchaou/ecommerce-app-laravel-10.git
cd moroccan-crafts-ecommerce
```
Install dependencies:
```bash
cd app
composer install
npm install
```
Set up environment:
```bash
cp .env.example .env
php artisan key:generate
```
. Configure .env with:

. Stripe keys
```bash
STRIPE_KEY=pk_test_xxxxxxxxxxxxxxxxxxxxx
STRIPE_SECRET=sk_test_xxxxxxxxxxxxxxxxxxxxx
STRIPE_WEBHOOK_SECRET=whsec_xxxxxxxxxxxxxxxxxxxxx
```
Run migrations & seeders:
```bash
php artisan migrate --seed
```
Start development servers:
```bash
php artisan serve
npm run dev
```an serve
```
Useful Commands

```bash
php artisan migrate:fresh --seed → Reset DB with seeders

php artisan storage:link → Link storage

php artisan test → Run tests

```