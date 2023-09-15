# 🌿 Green Groove – Nourish & Nurture

A full-stack organic food e-commerce platform built with **HTML, CSS, JavaScript, PHP & MySQL**.

---

## 📁 Project Structure

```
green-groove/
├── index.php          # Homepage with featured products
├── products.php       # Product browsing & search
├── cart.php           # Shopping cart
├── payment.php        # Payment page (card/UPI/COD)
├── login.php          # User login
├── register.php       # User registration
├── logout.php         # Session logout
├── cart_action.php    # Cart add/update/remove handler
├── config.php         # DB connection (reads Railway env vars)
├── database.sql       # Full schema + seed data
├── railway.json       # Railway deployment config
├── nixpacks.toml      # Build config for Railway
├── css/
│   └── style.css      # Complete stylesheet
└── admin/
    ├── index.php      # Dashboard (stats + recent orders)
    ├── products.php   # Add/delete products
    ├── orders.php     # View all orders
    ├── users.php      # View all users
    ├── login.php      # Admin login
    └── logout.php     # Admin logout
```

---

## ✅ Features

- **User Auth** – Register, login, logout with password hashing
- **Product Browsing** – Grid layout with category filters
- **Search** – Search by product name or description
- **Shopping Cart** – Add, update quantity, remove items
- **Payment Page** – Card, UPI, and Cash on Delivery (UI)
- **Order Placement** – Orders saved to DB, cart cleared
- **Admin Panel** – Dashboard, manage products, view orders & users

---

## 🚀 Deploy on Railway (Step by Step)

### Step 1 – Push to GitHub
```bash
git init
git add .
git commit -m "Initial commit – Green Groove"
git remote add origin https://github.com/YOUR_USERNAME/green-groove.git
git push -u origin main
```

### Step 2 – Create Railway Project
1. Go to [railway.app](https://railway.app) → Login with GitHub
2. Click **New Project** → **Deploy from GitHub repo**
3. Select your `green-groove` repository
4. Railway auto-detects PHP and deploys ✅

### Step 3 – Add MySQL Database
1. In your Railway project → Click **+ New**
2. Select **Database** → **MySQL**
3. Railway creates DB and auto-sets environment variables:
   - `MYSQLHOST`, `MYSQLUSER`, `MYSQLPASSWORD`, `MYSQLDATABASE`, `MYSQLPORT`
4. Your `config.php` already reads these — no changes needed!

### Step 4 – Import Database Schema
1. In Railway → Click on your MySQL service
2. Go to **Data** tab → **Query**
3. Paste the entire contents of `database.sql`
4. Click **Run** → Tables and seed data will be created ✅

### Step 5 – Get Your Live URL
1. Click on your PHP service in Railway
2. Go to **Settings** → **Networking** → **Generate Domain**
3. Your site is live at: `https://green-groove-xxx.railway.app` 🎉

---

## 🔐 Admin Panel

Access at: `yoursite.railway.app/admin/login.php`

```
Username: admin
Password: greengroove@admin
```

> ⚠️ Change these credentials in `admin/login.php` before deploying!

---

## 💻 Run Locally

### Requirements
- PHP 8.0+
- MySQL 5.7+

### Setup
```bash
# 1. Import database
mysql -u root -p < database.sql

# 2. Update config.php with your local DB credentials
# (edit the fallback values after '?:')

# 3. Start PHP server
php -S localhost:8000

# 4. Open browser
# http://localhost:8000
```

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|------------|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP 8 |
| Database | MySQL |
| Deployment | Railway |
| Version Control | Git & GitHub |

---

## 📊 Database Tables

| Table | Purpose |
|-------|---------|
| `users` | Registered customers |
| `categories` | Product categories |
| `products` | Product listings |
| `cart` | User cart items |
| `orders` | Placed orders |
| `order_items` | Items per order |

---

Built with 💚 by Himabindu | Malla Reddy University 2026
