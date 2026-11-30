# 🍯 Honey Nut Sell — Pure Natural Honey E-Commerce

A complete Laravel 11 + Tailwind CSS e-commerce platform for selling honey and natural products in Bangladesh. Built with bilingual support (English + Bengali), manual bKash/Nagad/Rocket payment flow with admin-verifiable TrxID system, and a beautiful PDF invoice generator.

## ✨ Features

### 🛍️ Storefront
- Beautiful responsive design (Tailwind CSS, honey/cream theme)
- Shop by category, search, sort by price/name/latest
- Product detail page with related products
- Shopping cart (session-based)
- User authentication (phone + password)
- Featured products on home page

### 💳 Payment System (Manual — NO SSLCommerz)
- Customers pay via **bKash / Nagad / Rocket** to admin-configured numbers
- Customer submits **Transaction ID (TrxID)** + optional screenshot
- Admin manually verifies TrxID in their bKash/Nagad/Rocket app
- Order statuses: pending → confirmed → processing → shipped → delivered
- Payment statuses: pending → verified / rejected

### 🧾 PDF Invoice Generator
A beautiful PDF invoice (DomPDF) with:
- **Top**: Company info (name, address, phone, email)
- **Middle**: Customer info + Payment info (method, number, TrxID) + Product table
- **Below products**: Subtotal, shipping, grand total
- **Below subtotal**: Policy & terms (admin-editable)
- **Bottom**: Authorized signature + customer signature

### 🔐 Admin Panel (`/admin`)
- Dashboard with stats (orders, revenue, products)
- **Categories CRUD** (Bengali + English fields, image upload)
- **Products CRUD** (price, discount, stock, weight, image, featured flag)
- **Orders management** with payment verification (verify/reject + admin note)
- **Payment Settings CRUD** — admin can edit bKash/Nagad/Rocket numbers + payment procedures
- Status filters (pending/verified/rejected) + search by order#/phone/TrxID

### 🌐 Bilingual (English + Bengali)
- Full UI translation via Laravel localization (`lang/en/messages.php`, `lang/bn/messages.php`)
- Language switcher in header (session-based)
- All database content stored in both `_en` and `_bn` fields

## 🚀 Quick Start

### Requirements
- PHP 8.2+
- Composer
- SQLite (default) or MySQL
- Node.js + npm (for frontend assets, optional)

### Installation

```bash
# 1. Clone the repo
git clone https://github.com/khairulhub/honey-nut-sell.git
cd honey-nut-sell

# 2. Install PHP dependencies
composer install

# 3. Install frontend dependencies (optional — CDN fallback works)
npm install && npm run build

# 4. Environment setup
cp .env.example .env
php artisan key:generate

# 5. Database (SQLite — zero config)
touch database/database.sqlite
php artisan migrate

# 6. Seed sample data (admin, customer, categories, products, payment settings)
php artisan db:seed

# 7. Link storage
php artisan storage:link

# 8. Start the server
php artisan serve
```

Or just run: `bash setup.sh`

Visit: **http://localhost:8000**

## 🔑 Default Admin Login

```
Phone:    01000000000
Password: admin123
```

Demo customer:
```
Phone:    01700000000
Password: customer123
```

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   ├── Auth/AuthController.php       # Login/register/logout
│   ├── HomeController.php            # Home, about, contact, language switch
│   ├── ShopController.php            # Shop listing + product detail
│   ├── CartController.php            # Session cart
│   ├── CheckoutController.php        # Checkout + PDF invoice
│   └── Admin/                        # Admin panel
│       ├── DashboardController.php
│       ├── CategoryController.php
│       ├── ProductController.php
│       ├── OrderController.php       # Verify/reject payment
│       └── PaymentSettingController.php
├── Http/Middleware/
│   ├── AdminMiddleware.php           # Admin-only access
│   └── SetLocale.php                 # Auto language detection
└── Models/                           # User, Category, Product, Order, OrderItem, PaymentSetting

database/migrations/                  # Users, categories, products, orders, items, payment_settings
database/seeders/DatabaseSeeder.php   # Sample admin, customer, products, payment settings

lang/
├── en/messages.php                   # English translations
└── bn/messages.php                   # Bengali translations

resources/views/
├── layouts/app.blade.php             # Storefront layout
├── layouts/admin.blade.php           # Admin layout
├── home.blade.php                    # Hero + featured products
├── shop/                             # Index, category, product
├── cart/index.blade.php
├── checkout/                         # Index + success
├── auth/                             # Login + register
├── admin/                            # Dashboard, categories, products, orders, payment-settings
└── invoices/payment-slip.blade.php   # PDF template
```

## 🎯 Payment Verification Flow

```
Customer places order
   → Submits bKash TrxID + screenshot
   → Order: status=pending, payment_status=pending

Admin opens Orders → Pending Payments
   → Sees order#, customer, TrxID, screenshot
   → Verifies TrxID in own bKash app
   → Clicks "Verify Payment" → status=confirmed, payment_status=verified
      OR
   → Clicks "Reject Payment" → status=cancelled, payment_status=rejected (stock restored)
```

## 🛠️ Customization

### Change bKash/Nagad/Rocket Numbers
Admin → Payment Settings → Edit. Changes reflect immediately on checkout page.

### Add New Product Category
Admin → Categories → Add. Both Bengali + English names required.

### Switch Language
Click `EN` / `বাংলা` in the top header. Preference saved in session.

### Edit PDF Invoice Layout
`resources/views/invoices/payment-slip.blade.php`

## 📝 Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Tailwind CSS 3 + Alpine.js + Blade
- **Database**: SQLite (default) / MySQL
- **PDF**: barryvdh/laravel-dompdf
- **Auth**: Laravel built-in (phone + password)
- **i18n**: Laravel localization (en + bn)

## 📄 License

MIT License. Free to use for personal and commercial projects.
