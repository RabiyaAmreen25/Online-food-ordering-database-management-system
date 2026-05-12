# 🍔 FoodieExpress — Smart Online Food Ordering System

A fully functional, full-stack **PHP + MySQL** DBMS food ordering application.  
Built for academic DBMS evaluation — compatible with **XAMPP** and **000webhost**.

---

## 📁 Project Structure

```
FoodOrderingSystem/
├── db.php                    ← Database connection (edit credentials here)
├── index.php                 ← Landing redirect
│
├── auth/
│   ├── login.php             ← User login
│   ├── register.php          ← User registration
│   └── logout.php            ← Session destroy
│
├── user/
│   ├── menu.php              ← Browse food menu
│   ├── cart.php              ← Shopping cart
│   ├── checkout.php          ← Place order
│   ├── orders.php            ← Order history
│   └── order_confirm.php     ← Confirmation page
│
├── admin/
│   ├── login.php             ← Admin login
│   ├── logout.php
│   ├── dashboard.php         ← Stats, recent orders
│   ├── food_items.php        ← List all food items
│   ├── add_food.php          ← Add new food item
│   ├── edit_food.php         ← Edit food item
│   ├── delete_food.php       ← Delete food item
│   ├── orders.php            ← All orders with filter
│   ├── order_detail.php      ← Order detail + status update
│   └── update_order_status.php
│
├── includes/
│   ├── header.php            ← Common navbar / head
│   ├── footer.php            ← Common footer
│   ├── admin_header.php      ← Admin sidebar
│   ├── admin_footer.php
│   ├── session_check.php     ← User auth guard
│   └── admin_session_check.php
│
├── api/
│   ├── add_to_cart.php       ← AJAX: add item
│   ├── remove_from_cart.php  ← AJAX: remove item
│   ├── update_cart.php       ← AJAX: update quantity
│   └── get_cart_count.php    ← AJAX: badge count
│
├── css/
│   ├── style.css             ← Global styles (dark theme)
│   ├── admin.css             ← Admin panel styles
│   └── main.js               ← Global JS utilities
│
├── images/food/
│   └── default.jpg           ← Fallback food image
│
└── database/
    └── food_ordering.sql     ← Full SQL schema + sample data
```

---

## 🗄️ Database Schema

| Table          | Description                              |
|----------------|------------------------------------------|
| `users`        | Registered customers                     |
| `admins`       | Admin accounts                           |
| `categories`   | Food categories (Starters, Main, etc.)   |
| `food_items`   | Menu items (FK → categories)             |
| `orders`       | Customer orders (FK → users)             |
| `order_details`| Line items per order (FK → orders, food) |

---

## 🚀 Running Locally with XAMPP

### Step 1 — Install XAMPP
Download and install XAMPP from https://www.apachefriends.org/  
Start **Apache** and **MySQL** from the XAMPP Control Panel.

### Step 2 — Copy Project Files
```
Copy the entire FoodOrderingSystem/ folder to:
C:\xampp\htdocs\FoodOrderingSystem\
```

### Step 3 — Import the Database
1. Open browser → `http://localhost/phpmyadmin`
2. Click **New** → type database name `food_ordering_db` → click **Create**
3. Click **Import** tab → Choose file → select `database/food_ordering.sql` → click **Go**

### Step 4 — Configure Database Connection
Open `db.php` and verify/update:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'food_ordering_db');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP default is empty
```

### Step 5 — Run the Application
Open your browser and go to:
```
http://localhost/FoodOrderingSystem/
```

---

## 🌐 Deploying to 000webhost (Shared Hosting)

### Step 1 — Create Account & Database
1. Sign up at https://www.000webhost.com
2. Create a new website
3. Go to **Manage** → **MySQL Databases**
4. Create a new database, username, and password — note all three values

### Step 2 — Update db.php for Hosting
Open `db.php` and change to your hosting credentials:
```php
define('DB_HOST', 'localhost');            // usually 'localhost' on 000webhost
define('DB_NAME', 'your_db_name');        // from step above
define('DB_USER', 'your_db_user');        // from step above
define('DB_PASS', 'your_db_password');    // from step above
```

### Step 3 — Import SQL to Hosting
1. In 000webhost control panel → **MySQL Databases** → **phpMyAdmin**
2. Select your database → click **Import**
3. Upload `database/food_ordering.sql` → click **Go**

### Step 4 — Upload Files
1. In 000webhost → **File Manager** → open the `public_html` folder
2. Upload all project files/folders (everything inside `FoodOrderingSystem/`) directly into `public_html`
3. Ensure the `images/food/` folder has write permissions (755) for image uploads

### Step 5 — Set Directory Permissions
In File Manager, right-click `images/food/` → set permissions to **755**

### Step 6 — Access Your Site
```
https://your-site-name.000webhostapp.com/
```

---

## 🔑 Default Login Credentials

### User Accounts (Demo)
| Email                  | Password   |
|------------------------|------------|
| rahul@example.com      | password   |
| priya@example.com      | password   |

> **Note:** All sample accounts use the password `password`. Register a new account to set your own.

### Admin Account
| Username | Password  |
|----------|-----------|
| admin    | password  |

---

## ✨ Features Summary

### User Module
- ✅ Register with name, email, password (bcrypt hashed), phone, address
- ✅ Login / logout with PHP sessions
- ✅ Browse menu with category filter & search
- ✅ Add to cart (AJAX, no page reload)
- ✅ Cart management (quantity +/−, remove items)
- ✅ Checkout with delivery address & payment method
- ✅ Server-side price verification (prevents tampering)
- ✅ Order confirmation with itemized receipt
- ✅ Order history with status tracking

### Admin Module
- ✅ Admin login (separate session)
- ✅ Dashboard — revenue, total orders, users, pending count
- ✅ Add / Edit / Delete food items with image upload
- ✅ View all orders with status filter
- ✅ Order detail view with customer info
- ✅ Update order status (Pending → Processing → Delivered, etc.)

### Technical
- ✅ PDO prepared statements (SQL injection safe)
- ✅ CSRF-safe POST forms
- ✅ DB transactions for order placement
- ✅ Responsive Bootstrap 5 dark-themed UI
- ✅ AJAX cart operations
- ✅ FK constraints with cascade rules
- ✅ Normalized relational schema (3NF)

---

## 📸 Pages Overview

| Page              | URL                                    |
|-------------------|----------------------------------------|
| Landing           | `/`                                    |
| User Login        | `/auth/login.php`                      |
| User Register     | `/auth/register.php`                   |
| Food Menu         | `/user/menu.php`                       |
| Shopping Cart     | `/user/cart.php`                       |
| Checkout          | `/user/checkout.php`                   |
| Order History     | `/user/orders.php`                     |
| Admin Login       | `/admin/login.php`                     |
| Admin Dashboard   | `/admin/dashboard.php`                 |
| Admin Food Items  | `/admin/food_items.php`                |
| Admin All Orders  | `/admin/orders.php`                    |

---

## 🛠️ Tech Stack

| Layer    | Technology                     |
|----------|--------------------------------|
| Backend  | PHP 7.4+ (Pure PHP, no framework) |
| Database | MySQL 5.7+ / MariaDB           |
| Frontend | HTML5, CSS3, Bootstrap 5, Vanilla JS |
| Server   | Apache (XAMPP / any shared hosting) |
| Auth     | PHP Session + password_hash() / password_verify() |
| DB API   | PDO with prepared statements   |

---

## ⚠️ Troubleshooting

| Problem | Solution |
|---------|----------|
| Blank page | Enable error display: add `ini_set('display_errors',1);` in `db.php` |
| DB connection failed | Check credentials in `db.php`; verify MySQL is running |
| Image upload fails | Set `images/food/` folder permission to 755 |
| Session not working | Ensure `session_start()` is at top of each PHP file |
| 000webhost 403 error | Make sure files are in `public_html/`, not inside a subfolder |
