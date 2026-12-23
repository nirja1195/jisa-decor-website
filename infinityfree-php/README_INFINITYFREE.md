# JISA DECOR – InfinityFree PHP + MySQL Deployment Guide

This folder (`infinityfree-php/`) contains the complete, standalone **Core PHP 8.2 / 8.4 + MySQL (PDO)** conversion of the **JISA DECOR** website and Admin Panel, built for zero-cost **InfinityFree Shared Hosting** without Node.js, npm, Vite, Composer, Laravel, Redis, queues, cron jobs, or symlinks.

---

## 1. Included Package Structure

- `index.php` — Single clean-URL front controller (public site, JSON APIs, admin panel)
- `.htaccess` — Apache rewrite rules & security blocks for sensitive folders/files
- `router.php` — Local PHP built-in server helper (`php -S`) only
- `config/config.example.php` — Template configuration file
- `config/config.php` — Active runtime config (update with InfinityFree MySQL credentials before uploading!)
- `database.sql` — Complete MySQL/MariaDB schema & production data export
- `includes/` — Core PDO database helper, auth, CMS engine, festival engine, shared header/navbar/footer/partials
- `pages/` — All public pages (Home, About Us, Products, Category, Product Details, Dealers, Catalogue, Enquiry, Contact, 404)
- `api/` — Public & Admin AJAX endpoints (Search, Enquiries, Contact, Newsletter, Catalogue downloads, Festival Animation API)
- `admin/` — Complete Admin Panel (Dashboard, Products, Categories, Home Banners, Dealers, Enquiries, Subscribers, Catalogues, Festival Animation Manager, Signature Collection, Pages & Content, Media Library, Testimonials, Site Settings)
- `assets/` — All CSS, JS, fonts, images, festival SVGs, uploaded media, and downloadable PDF catalogues

---

## 2. Database Setup on InfinityFree

1. Log in to your **InfinityFree Control Panel (VistaPanel)** -> **MySQL Databases**.
2. Create a new MySQL database (InfinityFree will generate a database name like `if0_38XXXXXX_jisa_decor`).
3. Note the exact credentials shown in VistaPanel -> **MySQL Databases**:
   - **MySQL Hostname:** e.g. `sql312.infinityfree.com` *(NEVER use `localhost` on InfinityFree!)*
   - **MySQL Port:** `3306`
   - **Database Name:** `if0_38XXXXXX_jisa_decor`
   - **MySQL Username:** `if0_38XXXXXX`
   - **MySQL Password:** Your VistaPanel hosting account password
4. Open **phpMyAdmin** from VistaPanel for that database -> click **Import** -> choose `database.sql` -> click **Go**.

---

## 3. Configuration (`config/config.php`)

Before uploading, copy `config/config.example.php` to `config/config.php` (or edit `config/config.php`) and set your InfinityFree database details:

```php
'db' => [
    'host'    => 'sql312.infinityfree.com', // Your exact InfinityFree MySQL Hostname
    'port'    => 3306,
    'name'    => 'if0_38XXXXXX_jisa_decor',
    'user'    => 'if0_38XXXXXX',
    'pass'    => 'YOUR_VISTAPANEL_PASSWORD',
    'charset' => 'utf8mb4',
],
'app' => [
    'base_url' => '', // Leave empty if installed at domain root htdocs/ (or '/subfolder' if in a subdirectory)
    'timezone' => 'Asia/Kolkata',
    'debug'    => false, // MUST stay false in production
],
```

---

## 4. Upload Files to InfinityFree (`htdocs/`)

1. Connect via **FileZilla (FTP)** or InfinityFree **Online File Manager** using the FTP details from your InfinityFree client area.
2. Open your domain's `htdocs/` directory.
3. Upload the **contents** of `infinityfree-php/` directly into `htdocs/` (so `index.php` and `.htaccess` sit inside `htdocs/index.php` and `htdocs/.htaccess`).
4. Do **not** upload `router.php` (optional, only for local testing; blocked by `.htaccess` anyway) and do **not** upload Laravel's parent `vendor/` or `node_modules/`.
5. Ensure upload directories inside `htdocs/assets/` (such as `assets/images/products/`, `assets/images/banners/`, `assets/images/categories/`, `assets/images/catalogues/`, `assets/pdfs/`, `assets/uploads/`) are writable (`0755` / `0775` permissions).

---

## 5. Admin Login Details

- **Admin Panel URL:** `https://your-domain.com/admin/login` (or `http://your-domain.com/admin`)
- **Email:** `admin@jisadecor.com`
- **Password:** `JisaAdmin@2026`

> **Important Security Recommendation:** Immediately change this password after logging in to production (or generate a new bcrypt hash via PHP `password_hash('YourStrongPass', PASSWORD_BCRYPT)` and update `users.password` in phpMyAdmin).

---

## 6. InfinityFree Limitations & Alternatives

1. **Outbound Email / SMTP Blocked on Free Accounts:**
   - InfinityFree blocks `mail()` and most outbound SMTP ports (`25`, `465`, `587`) on free hosting plans.
   - **What works out of the box:** Every Enquiry, Contact submission, Newsletter subscription, and Catalogue download lead is safely validated and stored in MySQL (`enquiries`, `subscribers`, `catalogue_downloads`) and visible immediately in the Admin Panel with pending follow-up reminders.
   - **Alternative if email alerts are required later:** Either enable SMTP in `config/config.php` (`mail.enabled => true`) on a host that permits outbound port 587/465 (such as Brevo/Gmail/Zoho SMTP), or connect an HTTP webhook/API mailer (Brevo/Resend/Mailgun REST API over HTTPS port `443`) using PHP `curl_init()`.
2. **Maximum File Upload Size (~10 MB on InfinityFree):**
   - InfinityFree enforces ~10 MB max request/file upload size (`upload_max_filesize`) in PHP.
   - Keep uploaded images optimized (`<= 5 MB`) and large PDF catalogues uploaded via FTP into `htdocs/assets/pdfs/` if a PDF exceeds 10 MB.
3. **Directory Index & `.htaccess`:**
   - `.htaccess` sets `Options -Indexes`, blocks direct HTTP access to `config/`, `includes/`, `pages/`, `admin/includes/`, `database.sql`, and `README_INFINITYFREE.md`, and routes all extensionless URLs (including `/products`, `/category-slug`, `/product-slug`, `/admin`, `/api/...`) to `index.php`.

---

## 7. Local Testing Command (PHP 8.2+)

From `c:\Users\panar\OneDrive\Desktop\jisa web`:

```powershell
php -S 127.0.0.1:8080 -t infinityfree-php infinityfree-php/router.php
```
Then open `http://127.0.0.1:8080/` and `http://127.0.0.1:8080/admin`.
