# 🪟 Windows Setup Guide

This guide will help you run the Honey Nut Sell project on any Windows PC.

You have **3 options** — pick whichever fits your situation:

| Your situation | Recommended option |
|---|---|
| **"I already have PHP/Node/local server installed"** | **Option A** (smart-setup.bat) — won't touch your existing setup |
| **"My PC has nothing installed"** | **Option B** (Laragon) — all-in-one installer |
| **"I want to manually install PHP"** | **Option C** (manual PHP + Composer) |

---

## ✅ Option A — smart-setup.bat (RECOMMENDED if you already have PHP/Node)

This smart script **auto-detects** your existing PHP version and:
- If your PHP is **8.2+** → uses it (your setup is NOT touched)
- If your PHP is **too old or missing** → downloads portable PHP 8.3 to `.tools\php\` inside the project folder (your existing PHP is still NOT touched)
- Same for Composer — uses existing OR downloads portable

### Steps

1. Open **Command Prompt** (or PowerShell)
2. Run:

```bash
git clone https://github.com/khairulhub/honey-nut-sell.git
cd honey-nut-sell
smart-setup.bat
```

3. The script will:
   - ✅ Check your PHP version
   - ✅ If needed, download portable PHP 8.3 (one-time, ~30MB)
   - ✅ Check Composer
   - ✅ If needed, download portable Composer
   - ✅ Run `composer install`
   - ✅ Set up `.env` + generate app key
   - ✅ Create SQLite database
   - ✅ Run migrations + seed sample data
   - ✅ Generate SMS webhook token
   - ✅ Start the dev server

4. Open browser to: **http://localhost:8000**

### Why this is the best option

- ✅ **Your existing PHP/Node/Apache setup is 100% untouched**
- ✅ Works on any Windows PC (7, 8, 10, 11)
- ✅ Portable PHP lives inside `.tools\` folder (auto-deleted if you delete the project)
- ✅ If you re-run the script later, it reuses the downloaded tools (fast)
- ✅ Smart version checking (skips download if your system PHP is fine)

---

## ✅ Option B — Laragon (RECOMMENDED if your PC has nothing installed)

Laragon is a free, all-in-one package that installs PHP + Composer + MySQL + Nginx in one click.

### Step 1 — Download & Install Laragon

1. Go to: **https://laragon.org/download/**
2. Download **Laragon Full** (~200MB)
3. Run `laragon-full.exe`
4. Install to default location: `C:\laragon`
5. **Important**: During install, check the box **"Add Laragon to PATH"**

### Step 2 — Start Laragon

1. Open Laragon from Start Menu
2. Click **"Start All"** button

### Step 3 — Open Laragon Terminal & Setup

In Laragon, right-click → **Open Terminal** (or `Ctrl+Alt+T`), then:

```bash
cd C:\laragon\www
git clone https://github.com/khairulhub/honey-nut-sell.git
cd honey-nut-sell
run-windows.bat
```

The `run-windows.bat` does the full setup (composer install, migrate, seed, SMS token, server start).

### Step 4 — Open in Browser

Go to: **http://localhost:8000**

---

## ✅ Option C — Manual PHP + Composer Install

### Step 1 — Install PHP 8.2+

1. Go to: **https://windows.php.net/download/**
2. Download **PHP 8.3 VS16 x64 Thread Safe** (zip)
3. Extract to `C:\php`
4. Rename `php.ini-development` → `php.ini`
5. Edit `php.ini`, uncomment (remove `;`):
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
6. Add `C:\php` to System PATH (Win+R → `sysdm.cpl` → Advanced → Environment Variables → Path → New)
7. Verify: open new Command Prompt, run `php -v`

### Step 2 — Install Composer

1. Go to: **https://getcomposer.org/download/**
2. Run `Composer-Setup.exe`
3. Point to `C:\php\php.exe` when asked
4. Verify: `composer -V`

### Step 3 — Install Git

From: **https://git-scm.com/download/win** (default options)

### Step 4 — Clone & Run

```bash
cd C:\Users\YourUsername\Documents
git clone https://github.com/khairulhub/honey-nut-sell.git
cd honey-nut-sell
smart-setup.bat
```

(Smart-setup works here too — it'll detect your PHP/Composer and use them)

---

## 🛠️ What the setup scripts do

Both `smart-setup.bat` and `run-windows.bat` automate:

1. ✅ Install PHP dependencies (`composer install`)
2. ✅ Create `.env` from `.env.example`
3. ✅ Generate APP_KEY
4. ✅ Create SQLite database file
5. ✅ Run migrations (create tables)
6. ✅ Seed sample data (admin, customer, products, payment settings)
7. ✅ Link storage (for image uploads)
8. ✅ **Generate SMS webhook token** (for auto-payment-verify)
9. ✅ Clear cache
10. ✅ Start the dev server at `http://localhost:8000`

### Difference between the two scripts

| Feature | `smart-setup.bat` | `run-windows.bat` |
|---|---|---|
| Auto-download PHP if missing | ✅ Yes | ❌ No |
| Auto-download Composer if missing | ✅ Yes | ❌ No |
| Check PHP version (warn if too old) | ✅ Yes | ❌ No |
| Doesn't touch existing PHP | ✅ Yes | ✅ Yes |
| Best for | PCs with existing tools | Laragon users |

---

## 🎯 After Setup — Quick Commands

Open Command Prompt in project folder:

| Action | Command |
|---|---|
| Start server | `php artisan serve` |
| Stop server | `Ctrl + C` in terminal |
| Reset database | `php artisan migrate:fresh --seed` |
| Clear cache | `php artisan optimize:clear` |
| Generate SMS token | `php artisan sms:generate-token` |
| Open admin | go to `http://localhost:8000/admin` |

---

## ❓ Troubleshooting

### smart-setup.bat says "Failed to download PHP"
- Check your internet connection
- Antivirus might be blocking PowerShell downloads — temporarily disable
- Try Laragon (Option B) as alternative

### "php is not recognized" (after Option C)
- PHP not in PATH. Re-do Option C Step 1, point 6.
- Restart terminal after adding to PATH.

### "composer is not recognized"
- Composer installer didn't add to PATH.
- Restart terminal.

### Port 8000 already in use
- Run `php artisan serve --port=8001`

### Database error
- Run `php artisan migrate:fresh --seed`

### 500 Server Error
- Run `php artisan optimize:clear`
- Check `storage/logs/laravel.log`

### Can't access /admin (403 Forbidden)
- Login first at `/login` with phone `01000000000` and password `admin123`.

### Smart-setup says "PHP too old" but you don't want to download
- The script will automatically download portable PHP 8.3 to `.tools\php\`
- Your existing PHP is NOT modified
- You can delete `.tools\` folder anytime to clean up

---

## 📞 Need Help?

If anything goes wrong, copy the error message from the terminal and paste it in our chat.
