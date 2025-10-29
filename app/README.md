# 🚀 Getting Started with Laravel App

## 📦 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/hamidAchaou/ecommerce-app-laravel-10.git
cd moroccan-crafts-ecommerce
```

2. Install Dependencies
```bash
Copy code
cd app
composer install
npm install
```
3. Set Up Environment
```bash
Copy code
cp .env.example .env
php artisan key:generate
```
4. Configure .env
Add your Stripe credentials (or placeholders if you don’t have them yet):

```bash
Copy code
STRIPE_KEY=pk_test_xxxxxxxxxxxxxxxxxxxxx
STRIPE_SECRET=sk_test_xxxxxxxxxxxxxxxxxxxxx
STRIPE_WEBHOOK_SECRET=whsec_xxxxxxxxxxxxxxxxxxxxx
```
🧱 Database Setup
Run migrations and seeders:

```bash
Copy code
php artisan migrate --seed
```
💻 Run Development Servers
```bash
Copy code
php artisan serve
npm run dev
Your application should now be available at:

👉 http://127.0.0.1:8000
```
🧰 Useful Artisan Commands
```bash
Copy code
php artisan migrate:fresh --seed   # Reset the database with seeders
php artisan storage:link           # Link the storage directory
php artisan test                   # Run tests
```
💳 Stripe Integration
1. Install Stripe CLI (for local webhook testing)
If you don’t have Stripe installed, use the Stripe CLI to simulate webhook events locally.

Installation Guide:
➡️ Official docs: https://stripe.com/docs/stripe-cli#install

Mac (Homebrew):
```bash
Copy code
brew install stripe/stripe-cli/stripe
```
Cross-platform (via npm):
```bash
Copy code
npm install -g stripe-cli
```
2. Login to Stripe CLI
```bash
Copy code
stripe login
This opens your browser to authenticate with your Stripe account.
```
3. Forward Webhooks to Your Laravel App
Make sure your Laravel server is running:

```bash
Copy code
php artisan serve
Then, forward Stripe webhook events:
```
Copy code
```bash
stripe listen --forward-to http://127.0.0.1:8000/stripe/webhook
```
✅ Once connected, Stripe will send checkout.session.completed and other events to your app.

1. Trigger a Test Event
To simulate a payment success:

```bash
Copy code
stripe trigger checkout.session.completed
Check your Laravel logs to verify:
```
Copy code
```bash
tail -f storage/logs/laravel.log
```
🧪 Troubleshooting
If your Stripe webhook fails:

Ensure .env has the correct STRIPE_WEBHOOK_SECRET (shown in the Stripe CLI output).

Confirm /stripe/webhook is excluded from CSRF middleware (already handled in web.php).

Verify your local URL matches the one used in stripe listen.

🏁 Summary
Command	Description
composer install	Install PHP dependencies
npm install	Install frontend dependencies
php artisan migrate --seed	Migrate + seed database
php artisan serve	Run Laravel development server
stripe listen --forward-to	Forward Stripe webhooks
stripe trigger checkout.session.completed	Trigger test payment

🧡 Author
Hamid Achaou
Full Stack Developer — Laravel | React | MySQL
📍 Morocco
🔗 GitHub

Copy code

```bash
Would you like me to add **badges (Laravel, PHP, Stripe, License, etc.)** and a **“Project Structure”** section next (for a more professional GitHub README layout)?
```





