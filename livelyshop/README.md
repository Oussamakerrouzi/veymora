# LivelyShop — Mini E‑Commerce (PHP + MySQL)

A small, colorful, and fully functional e‑commerce example using only HTML, CSS, JavaScript, PHP, and MySQL.

## Features
- 6 dynamic products loaded from MySQL
- Add to Cart, update quantities, remove, clear
- Checkout saves orders to the `orders` table
- Wishlist (client-side) with slide-in panel
- Smooth hover/click/page transition animations

## Requirements
- XAMPP (Apache + MySQL) for Windows/macOS/Linux
- PHP 7.4+ (bundled with XAMPP)

## 1) Install and Start XAMPP
1. Download XAMPP from the official site: https://www.apachefriends.org
2. Install and open the XAMPP Control Panel.
3. Start these services:
   - Apache
   - MySQL

## 2) Create the MySQL Database and Tables
1. Open phpMyAdmin at `http://localhost/phpmyadmin`.
2. Click the SQL tab.
3. Paste and run the contents of `seed.sql` from this project. It will:
   - Create database `livelyshop_db`
   - Create tables `products` and `orders`
   - Insert 6 demo products

If your MySQL credentials differ from XAMPP defaults (`root` with empty password), update them in `db.php`.

## 3) Place Project Files
1. Copy the whole `livelyshop` folder into your XAMPP `htdocs` directory.
   - Windows: `C:\xampp\htdocs\livelyshop`
   - macOS: `/Applications/XAMPP/htdocs/livelyshop`
   - Linux: `/opt/lampp/htdocs/livelyshop` (or your XAMPP path)

## 4) Run the Project
Open in your browser:
- `http://localhost/livelyshop/index.php`

## File Overview
- `index.php` — Home page, shows products
- `cart.php` — Cart page with update/remove/clear
- `checkout.php` — Shows cart and places order
- `cart_action.php` — POST actions for cart
- `checkout_action.php` — Saves orders to DB
- `db.php` — DB connection and product helpers
- `header.php`, `footer.php` — Shared layout
- `styles.css` — Colorful, modern styles + animations
- `app.js` — Wishlist, add-to-cart AJAX, toasts, transitions
- `seed.sql` — Database schema + demo data

## Notes
- Wishlist is stored in `localStorage` for simplicity.
- Session stores cart items per visitor; `user_id` is a guest token stored in session and reused on checkout.
- Product images use Unsplash placeholders; you can replace with your own URLs or local images.

## Troubleshooting
- If you see “Database connection failed”, check your MySQL service and credentials in `db.php`.
- If products do not appear, ensure `seed.sql` ran successfully and the `products` table has data.
- To reset, clear the `orders` table in phpMyAdmin and empty your cart via the Cart page.