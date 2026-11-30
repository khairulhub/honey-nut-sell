# 🍯 Honey Nut Sell — Pure Natural Honey E-Commerce

A complete Laravel 11 + Tailwind CSS e-commerce platform for selling honey and natural products in Bangladesh. Built with bilingual support (English + Bengali), manual bKash/Nagad/Rocket payment flow with admin-verifiable TrxID system, SMS auto-verify (zero cost!), and a beautiful PDF invoice generator.

## ✨ Features

### 🛍️ Storefront
- Beautiful responsive design (Tailwind CSS, honey/cream theme)
- Shop by category, search, sort by price/name/latest
- Product detail page with related products
- Shopping cart (session-based)
- User authentication (phone + password)
- Featured products on home page
- Customer "My Orders" page with visual status timeline
- Public order tracking by order# + phone (no login needed)

### 💳 Payment System (Manual — NO SSLCommerz needed)
- Customers pay via **bKash / Nagad / Rocket** to admin-configured numbers
- Customer submits **Transaction ID (TrxID)** + optional screenshot
- Admin manually verifies TrxID in their bKash/Nagad/Rocket app
- Order statuses: pending → confirmed → processing → shipped → delivered
- Payment statuses: pending → verified / rejected
- **Stock auto-restored on rejection**

### 📲 SMS Auto-Verify (NEW — Zero Cost!)
**No bKash/Nagad merchant API needed.** The admin's own phone reads bKash SMS and auto-verifies payments!

- Admin installs a free SMS-forwarder app (Play Store)
- App forwards bKash/Nagad/Rocket "money received" SMS to Laravel webhook
- Server parses SMS → extracts TrxID, amount, sender phone
- Matches pending orders → **auto-verifies** instantly
- Customer gets email automatically
- 100% legal (admin reads own SMS), 0 TK cost, 5-minute setup
- See **SMS-AUTO-VERIFY.md** for full setup guide

### 🧾 PDF Invoice Generator
A beautiful PDF invoice (DomPDF) with:
- **Top**: Company info (name, address, phone, email)
- **Middle**: Customer info + Payment info (method, number, TrxID) + Product table
- **Below products**: Subtotal, shipping, grand total
- **Below subtotal**: Policy & terms (admin-editable)
- **Bottom**: Authorized signature + customer signature

### 📦 Customer Order Tracking
- "My Orders" page shows all customer orders with live status
- Order detail page with **visual status timeline**:
  - ✓ Order Placed → ⏳ Payment Pending → ✓ Verified → 📦 Processing → 🚚 Shipped → 🎉 Delivered
- Public tracking page at `/track` (anyone can track with order# + phone)
- Auto email notifications when status changes (verified/shipped/delivered)

### 🔐 Admin Panel (`/admin`)
- Dashboard with stats (orders, revenue, products, pending payments)
- **Categories CRUD** (Bengali + English fields, image upload)
- **Products CRUD** (price, discount, stock, weight, image, featured flag)
- **Orders management** with payment verification (verify/reject + admin note)
- **Payment Settings CRUD** — admin can edit bKash/Nagad/Rocket numbers + payment procedures
- Status filters (pending/verified/rejected) + search by order#/phone/TrxID
- Auto email sent to customer on verify/reject/status change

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

### Installation (One-Click)

**Windows:**
```bash
git clone https://github.com/khairulhub/honey-nut-sell.git
cd honey-nut-sell
run-windows.bat
```
(See WINDOWS-SETUP.md if you don't have PHP installed yet)

**Linux/Mac:**
```bash
git clone https://github.com/khairulhub/honey-nut-sell.git
cd honey-nut-sell
bash setup.sh
```

The setup scripts automatically:
1. ✅ Install PHP dependencies (composer install)
2. ✅ Set up .env file + generate app key
3. ✅ Create SQLite database + run migrations
4. ✅ Seed sample data (admin, customer, products, payment settings)
5. ✅ Link storage for image uploads
6. ✅ **Generate SMS webhook token** (for auto-payment-verify)
7. ✅ Clear cache + start the dev server

Visit: **http://localhost:8000**

### Manual Installation (if you prefer)

```bash
git clone https://github.com/khairulhub/honey-nut-sell.git
cd honey-nut-sell
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan sms:generate-token
php artisan serve
```

## 🔑 Default Logins

**Admin:**
```
Phone:    01000000000
Password: admin123
```

**Demo customer:**
```
Phone:    01700000000
Password: customer123
```

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   ├── Auth/AuthController.php          # Login/register/logout
│   ├── HomeController.php               # Home, about, contact, language switch
│   ├── ShopController.php               # Shop listing + product detail
│   ├── CartController.php               # Session cart
│   ├── CheckoutController.php           # Checkout + PDF invoice
│   ├── AccountController.php            # Customer's "My Orders"
│   ├── TrackController.php              # Public order tracking
│   ├── Api/SmsWebhookController.php     # SMS auto-verify webhook endpoint
│   └── Admin/                           # Admin panel
│       ├── DashboardController.php
│       ├── CategoryController.php
│       ├── ProductController.php
│       ├── OrderController.php          # Verify/reject payment + send emails
│       └── PaymentSettingController.php
├── Http/Middleware/
│   ├── AdminMiddleware.php              # Admin-only access
│   └── SetLocale.php                    # Auto language detection
├── Mail/
│   ├── PaymentVerifiedMail.php          # Auto email when payment verified
│   ├── PaymentRejectedMail.php          # Auto email when payment rejected
│   └── OrderStatusUpdatedMail.php       # Auto email when order status changes
├── Services/
│   └── SmsParserService.php             # Parses bKash/Nagad/Rocket SMS
├── Console/Commands/
│   └── GenerateSmsToken.php             # php artisan sms:generate-token
└── Models/                              # User, Category, Product, Order, OrderItem, PaymentSetting

database/migrations/                     # Users, categories, products, orders, items, payment_settings
database/seeders/DatabaseSeeder.php      # Sample admin, customer, products, payment settings

lang/
├── en/messages.php                      # English translations
└── bn/messages.php                      # Bengali translations

resources/views/
├── layouts/                             # app.blade.php + admin.blade.php
├── partials/                            # header, footer, product-card, order-timeline
├── home.blade.php                       # Hero + featured products
├── shop/                                # Index, category, product
├── cart/index.blade.php
├── checkout/                            # Index + success
├── auth/                                # Login + register
├── account/                             # Customer orders list + detail with timeline
├── track/                               # Public tracking form + result
├── admin/                               # Dashboard, categories, products, orders, payment-settings
├── invoices/payment-slip.blade.php      # PDF template
└── emails/                              # 3 email notification templates

routes/
├── web.php                              # All web routes (storefront + admin)
└── api.php                              # SMS webhook endpoint
```

## 🎯 Payment Verification Flow (3 ways)

### Option 1: Manual (always works)
```
Customer places order → submits TrxID + screenshot
   ↓
Admin opens Orders → Pending Payments → sees TrxID + screenshot
   ↓
Admin clicks "Verify Payment" → order auto-confirmed + email sent to customer
   OR
Admin clicks "Reject Payment" → order cancelled + stock restored + email sent
```

### Option 2: SMS Auto-Verify (NEW — zero cost!)
```
Customer places order → pays via bKash to admin's number
   ↓
Admin's phone receives bKash SMS (TrxID + amount + sender phone)
   ↓
SMS-forwarder app on admin's phone forwards SMS to /api/sms-webhook
   ↓
Laravel parses SMS → finds matching pending order → AUTO-VERIFIES
   ↓
Customer gets auto email + sees status update in "My Orders"
```
See **SMS-AUTO-VERIFY.md** for 5-minute setup guide.

### Option 3: Customer self-track
```
Customer visits /track → enters order# + phone
   ↓
Sees visual status timeline (Placed → Pending → Verified → Shipped → Delivered)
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

### Generate/Rotate SMS Webhook Token
```bash
php artisan sms:generate-token          # Generate new token
php artisan sms:generate-token --rotate # Force generate new one
```

### Email Setup (for auto-notifications)
By default, emails are logged to `storage/logs/laravel.log` (MAIL_MAILER=log).
To send real emails, edit `.env`:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=your-email@gmail.com
```

## 📋 Documentation Files

| File | Purpose |
|---|---|
| `README.md` | This file — project overview |
| `WINDOWS-SETUP.md` | Step-by-step Windows setup (for PCs with no PHP) |
| `SMS-AUTO-VERIFY.md` | SMS auto-payment-verify setup guide (zero cost) |

## 📝 Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Tailwind CSS 3 + Alpine.js + Blade
- **Database**: SQLite (default) / MySQL
- **PDF**: barryvdh/laravel-dompdf
- **Auth**: Laravel built-in (phone + password)
- **i18n**: Laravel localization (en + bn)
- **SMS**: Webhook-based auto-parsing (no third-party SMS gateway)

## 💰 Cost Breakdown

| Component | Cost |
|---|---|
| Software | Free (open source) |
| Database (SQLite) | Free |
| bKash/Nagad/Rocket merchant API | **NOT NEEDED** (use SMS auto-verify) |
| SSLCommerz | **NOT NEEDED** |
| SMS gateway | **NOT NEEDED** (admin phone reads own SMS) |
| Hosting | Free for local dev (Laravel serve) |
| **Total monthly cost** | **0 TK** |

## 📄 License

MIT License. Free to use for personal and commercial projects.
