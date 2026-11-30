# 🪟 Windows Setup Guide (No PHP Installed)

This guide will help you run the Honey Nut Sell project on a Windows PC that has **no PHP, Composer, or any other software installed**.

You have **2 options** — pick whichever you prefer:

---

## ✅ Option A — Laragon (RECOMMENDED, easiest)

Laragon is a free, all-in-one package that installs PHP + Composer + MySQL + Nginx in one click. Best for Laravel on Windows.

### Step 1 — Download & Install Laragon

1. Go to: **https://laragon.org/download/**
2. Download **Laragon Full** (the bigger one, ~200MB)
3. Run the installer (`laragon-full.exe`)
4. Install to default location: `C:\laragon`
5. **Important**: During install, check the box that says **"Add Laragon to PATH"**
6. Finish installation

### Step 2 — Start Laragon

1. Open Laragon from Start Menu
2. Click **"Start All"** button (top right)
3. You should see Apache/Nginx and MySQL turn green

### Step 3 — Open Laragon Terminal

1. In Laragon, right-click anywhere in the window
2. Select **"Open Terminal"** (or press `Ctrl + Alt + T`)
3. A command prompt opens with PHP and Composer ready to use

### Step 4 — Clone & Setup Project

In the Laragon terminal, run:

```bash
cd C:\laragon\www
git clone https://github.com/khairulhub/honey-nut-sell.git
cd honey-nut-sell
run-windows.bat
```

That's it! The `run-windows.bat` script will:
- Install PHP dependencies (`composer install`)
- Create the `.env` file and generate app key
- Create the SQLite database
- Run migrations
- Seed sample data (admin user, products, payment settings)
- Link storage
- Start the server at **http://localhost:8000**

### Step 5 — Open in Browser

Open your browser and go to: **http://localhost:8000**

**Admin login:**
- Phone: `01000000000`
- Password: `admin123`

---

## ✅ Option B — Manual PHP + Composer Install

If you don't want Laragon, install PHP and Composer separately.

### Step 1 — Install PHP 8.2+

1. Go to: **https://windows.php.net/download/**
2. Download **PHP 8.3 VS16 x64 Thread Safe** (zip file)
3. Create folder: `C:\php`
4. Extract the zip contents into `C:\php`
5. Rename `C:\php\php.ini-development` to `C:\php\php.ini`
6. Open `C:\php\php.ini` in Notepad and uncomment these lines (remove `;` at start):
   ```ini
   extension_dir = "ext"
   extension=mbstring
   extension=openssl
   extension=pdo_sqlite
   extension=fileinfo
   extension=curl
   extension=gd
   extension=zip
   ```
7. Add PHP to PATH:
   - Press `Win + R`, type `sysdm.cpl`, hit Enter
   - Go to **Advanced** tab → **Environment Variables**
   - Under **System variables**, find **Path**, click Edit
   - Click New, add `C:\php`
   - OK, OK, OK
8. Verify: Open new Command Prompt, run `php -v` — should show PHP 8.3.x

### Step 2 — Install Composer

1. Go to: **https://getcomposer.org/download/**
2. Download **Composer-Setup.exe**
3. Run it, click Next through wizard
4. When asked for PHP path, point to `C:\php\php.exe`
5. Finish installation
6. Verify: Open new Command Prompt, run `composer -V`

### Step 3 — Install Git (if not installed)

1. Go to: **https://git-scm.com/download/win**
2. Download and install with default options

### Step 4 — Clone & Run

Open **Command Prompt** (or PowerShell) and run:

```bash
cd C:\Users\YourUsername\Documents
git clone https://github.com/khairulhub/honey-nut-sell.git
cd honey-nut-sell
run-windows.bat
```

---

## 🛠️ What `run-windows.bat` does

The batch script automates these steps:
1. ✅ Checks PHP & Composer are installed
2. ✅ Runs `composer install` (downloads Laravel + DomPDF)
3. ✅ Creates `.env` from `.env.example`
4. ✅ Generates APP_KEY
5. ✅ Creates empty SQLite database file
6. ✅ Runs `php artisan migrate` (creates tables)
7. ✅ Runs `php artisan db:seed` (inserts admin, customer, products, payment settings)
8. ✅ Runs `php artisan storage:link` (for image uploads)
9. ✅ Starts the dev server at `http://localhost:8000`

---

## 🎯 After Setup — Quick Commands

Open Command Prompt in project folder (`C:\laragon\www\honey-nut-sell`):

| Action | Command |
|---|---|
| Start server | `php artisan serve` |
| Stop server | `Ctrl + C` in terminal |
| Reset database | `php artisan migrate:fresh --seed` |
| Clear cache | `php artisan optimize:clear` |
| Open admin | go to `http://localhost:8000/admin` |

---

## ❓ Troubleshooting

### "php is not recognized"
- PHP is not in PATH. Re-do Option B Step 1, point 7.
- Or use Laragon terminal (Option A) which has PHP pre-configured.

### "composer is not recognized"
- Composer installer didn't add to PATH.
- Restart your terminal after install.

### Port 8000 already in use
- Run `php artisan serve --port=8001` to use port 8001 instead.

### Database error
- Run `php artisan migrate:fresh --seed` to rebuild everything.

### 500 Server Error after first run
- Run `php artisan optimize:clear` to clear cache.
- Check `storage/logs/laravel.log` for details.

### Can't access /admin (403 Forbidden)
- Login first at `/login` with admin phone `01000000000` and password `admin123`.

---

## 📞 Need Help?

If anything goes wrong, copy the error message from the terminal and paste it in our chat — I'll help you fix it.
