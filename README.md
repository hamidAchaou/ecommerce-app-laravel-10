# 🛍️ Moroccan Crafts E-commerce (Laravel 10)

A modern **Full-Stack E-commerce Platform** built with **Laravel 10, Vite, Tailwind CSS, and Alpine.js**, featuring **admin panel, user authentication, Stripe payment integration, and product management**.  

This project demonstrates **best practices in Laravel** including **clean routing, role-based authorization (Spatie Permission), modular controllers, and Stripe checkout**.

---

## 🚀 Features

### 🖥️ Frontend (Users & Customers)
- 🏠 Home, About, Contact pages  
- 🛍️ Browse products & categories  
- 🛒 Shopping cart (add, update, remove items)  
- ❤️ Wishlist for authenticated users  
- ✅ Checkout process with **Stripe payment integration**  
- 📦 View order history & details  

### 🛡️ Admin Panel
- 📊 Dashboard with statistics  
- 👥 Manage users, roles, and permissions  
- 📦 Manage products & categories (CRUD, import/export, images, set main image)  
- 📝 Manage orders (view, pending orders, update statuses)  
- 🔐 Role-based access using **Spatie Laravel Permission**  

### 🔑 Authentication
- Secure login/register system  
- User profile management (edit, update, delete account)  
- Change password functionality  
- Role-based panels (Customer, Seller, Admin)  

### 💳 Payment Integration
- Stripe checkout with webhook handling  
- Order & payment records saved in DB  
- Debug routes for Stripe config & checkout testing  

---

## 🛠️ Tech Stack

- **Backend**: [Laravel 10](https://laravel.com/)  
- **Frontend**: [Tailwind CSS](https://tailwindcss.com/), [Alpine.js](https://alpinejs.dev/), [Vite](https://vitejs.dev/)  
- **Database**: MySQL  
- **Auth & Roles**: Laravel Breeze + Spatie Permission  
- **Payments**: Stripe  
- **UI Enhancements**: Chart.js, SweetAlert2, Choices.js, Tom-select, FontAwesome  

---

## 📂 Routes Overview

### 🔹 Frontend (`routes/web.php`)
- `/` → Home page  
- `/products` → Products (CRUD)  
- `/categories` → Categories (CRUD)  
- `/cart` → Cart operations (add, update, clear)  
- `/checkout` → Checkout (Stripe payment)  
- `/orders` → User orders (list & details)  
- `/wishlist` → Wishlist (auth only)  
- `/about`, `/contact` → Static pages  

### 🔹 Admin (`routes/admin.php`)
- `/admin/dashboard` → Admin Dashboard  
- `/admin/products` → Manage products (CRUD, import/export, images)  
- `/admin/categories` → Manage categories  
- `/admin/orders` → Manage orders (pending, CRUD)  
- `/admin/users` → Manage users  
- `/admin/roles`, `/admin/permissions` → Manage roles & permissions  

---

## 📦 Installation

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
```

## 📸 Screenshots

### 🏠 Home Page  
![Home Page](./docs/screenshots/home.png)  

### 🛍️ Product Listing  
![Product Listing](./docs/screenshots/products.png)  

### 🛒 Cart & Checkout  
![Cart & Checkout](./docs/screenshots/cart-checkout.png)  

### 📊 Admin Dashboard  
![Admin Dashboard](./docs/screenshots/admin-dashboard.png)  


---

## 👨‍💻 Author

**Achaou Hamid**  

- 💼 Full Stack Developer (Laravel, React, Symfony, FastAPI)  
- 🌍 Freelance & Open to Work  
- 📧 [hamidachaou379@gmail.com](hamidachaou379@gmail.com)  
- 🔗 [Portfolio](https://hamidachaou.github.io/hamid-achaou/) | [LinkedIn](https://www.linkedin.com/in/hamid-achaou-093682253/) | [GitHub](https://github.com/hamidAchaou)  
