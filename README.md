# Marlboro Inventory Management System

A comprehensive web-based inventory management system for Marlboro tobacco products with admin authentication, CRUD operations, and stock tracking.

## 📋 Table of Contents
- [Features](#features)
- [System Requirements](#system-requirements)
- [Installation Guide](#installation-guide)
- [Database Setup](#database-setup)
- [Folder Structure](#folder-structure)
- [Login Credentials](#login-credentials)
- [Usage Guide](#usage-guide)
- [Screenshots](#screenshots)
- [Troubleshooting](#troubleshooting)
- [Technologies Used](#technologies-used)
- [License](#license)

## ✨ Features

### Public Features
- **Responsive Homepage** - Marlboro brand landing page with red/white theme
- **Product Showcase** - Display all Marlboro products with images
- **Global Destinations** - Showcase of Marlboro global presence
- **Admin Login** - Secure login for inventory management

### Admin Features (After Login)
- **Dashboard** - Overview of inventory statistics
  - Total products count
  - Total inventory value
  - Low stock alerts
  - Out of stock items
- **Product Management (CRUD)**
  - Create new products
  - Read/View all products
  - Update product details
  - Delete products
- **Stock Management**
  - Add stock (increase quantity)
  - Remove stock (decrease quantity)
  - Automatic status updates (In Stock/Low Stock/Out of Stock)
- **Stock Transaction Logs**
  - Track all inventory changes
  - View history with timestamps
  - See previous and new quantities
- **Secure Authentication**
  - Password hashing (bcrypt)
  - Session management
  - Logout functionality

## 💻 System Requirements

- **XAMPP** (Apache + MySQL) or any PHP server
- **PHP Version** 7.4 or higher
- **MySQL** 5.7 or higher
- **Web Browser** (Chrome, Firefox, Edge, Safari)
- **Minimum RAM**: 2GB
- **Disk Space**: 50MB

## 🚀 Installation Guide

### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install XAMPP on your computer
3. Open XAMPP Control Panel
4. Start **Apache** and **MySQL** services

### Step 2: Download the Project
1. Create a folder named `marlboro` in `C:\xampp\htdocs\` (Windows) or `/opt/lampp/htdocs/` (Linux)
2. Copy all project files to this folder

### Step 3: Set Up Database
1. Open browser and go to `http://localhost/phpmyadmin`
2. Click on "SQL" tab
3. Copy and paste the complete database SQL script (provided above)
4. Click "Go" to execute

### Step 4: Configure Database Connection
Edit `config/database.php` if needed:
```php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'marlboro_inventory';

Step 5: Access the Application
Homepage: http://localhost/marlboro/

Admin Login: http://localhost/marlboro/login.php

Admin Dashboard: http://localhost/marlboro/admin/dashboard.php (after login)

📁 Folder Structure
text
marlboro/
│
├── config/
│   └── database.php          # Database configuration
│
├── includes/
│   ├── header.php            # Header template
│   ├── footer.php            # Footer template
│   ├── sidebar.php           # Admin sidebar navigation
│   └── auth.php              # Authentication check
│
├── admin/
│   ├── dashboard.php         # Admin dashboard
│   ├── products.php          # Product list & stock management
│   ├── add_product.php       # Add new product
│   ├── edit_product.php      # Edit product
│   ├── delete_product.php    # Delete product
│   └── stock_logs.php        # View stock transaction history
│
├── index.php                 # Homepage
├── explore.php               # Explore page
├── login.php                 # Admin login page
├── logout.php                # Logout handler
├── create_admin.php          # Create admin user (run once)
└── README.md                 # This file
🔐 Login Credentials
Username	Password	Role
admin	admin123	Administrator
How to Change Password
Go to http://localhost/marlboro/create_admin.php

Create a new admin user with your desired password

Or update directly in database using phpMyAdmin:

sql
UPDATE admin SET password = '$2y$10$new_hashed_password' WHERE username = 'admin';
📖 Usage Guide
For Visitors (Not Logged In)
Homepage - View Marlboro brand introduction

Explore - Browse all products and destinations

Admin Login - Click to access admin panel

For Administrators (After Login)
Dashboard Overview
View key statistics at a glance

Monitor low stock items

See inventory value

Managing Products
Add Product

Go to "Add Product" in sidebar

Fill in product details (type, pack size, quantity, price, expiry date)

Click "Add Product"

View All Products

Go to "Products" in sidebar

See all products in table format

Use search/filter (if implemented)

Edit Product

Click "Edit" button next to any product

Update product information

Click "Update Product"

Delete Product

Click "Delete" button next to any product

Confirm deletion

Stock Management
Add Stock

Click the green "+" button next to quantity

Enter quantity to add

Add notes (optional)

Click "Add Stock"

Remove Stock

Click the yellow "-" button next to quantity

Enter quantity to remove

Add reason (e.g., Sold, Damaged)

Click "Remove Stock"

View Stock Logs
Go to "Stock Logs" in sidebar

View all stock transactions

See who made changes and when

Logging Out
Click "Logout" in the sidebar or navigation bar

🎨 Screenshots
Homepage
Hero section with Marlboro branding

Product showcase with pack images

Global destinations section

Admin Dashboard
Statistics cards

Recent products table

Quick action buttons

Products Management
Sortable product table

Stock adjustment buttons

Edit/Delete options

Stock Logs
Transaction history

Timestamp tracking

Quantity change details

🔧 Troubleshooting
Common Issues and Solutions
1. "Table doesn't exist" error
Solution: Run the complete SQL script again in phpMyAdmin

2. Login redirect loop
Solution:

Clear browser cookies

Check if session is started properly

Verify includes/auth.php has correct redirect logic

3. Images not showing
Solution:

Check internet connection (external images)

Or use local images in images/ folder

Update image paths in the code

4. Cannot connect to database
Solution:

Check if MySQL is running in XAMPP

Verify database credentials in config/database.php

Check if database marlboro_inventory exists

5. White screen after login
Solution:

Enable PHP error reporting

Check error logs in C:\xampp\php\logs\

Verify all file paths are correct

6. Password doesn't work
Solution:

Run create_admin.php to reset admin user

Or manually update password in database using:

sql
UPDATE admin SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'admin';
Debug Mode
Add this to config/database.php for debugging:

php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
🛠️ Technologies Used
Frontend: HTML5, CSS3, Bootstrap 5, JavaScript

Backend: PHP 7.4+

Database: MySQL

Server: Apache (XAMPP)

Icons: Font Awesome 6

Security: bcrypt password hashing, Session management

📝 Database Schema
admin Table
Column	Type	Description
id	INT	Primary key
username	VARCHAR(50)	Admin username
password	VARCHAR(255)	Hashed password
created_at	TIMESTAMP	Account creation date
products Table
Column	Type	Description
id	INT	Primary key
product_name	VARCHAR(100)	Product name (default: Marlboro)
type	ENUM	Product type (Red, Gold, etc.)
pack_size	ENUM	Pack size (20, 50, 100)
quantity	INT	Current stock quantity
price	DECIMAL(10,2)	Product price
expiry_date	DATE	Expiration date
status	ENUM	Stock status
created_at	TIMESTAMP	Entry creation date
stock_logs Table
Column	Type	Description
id	INT	Primary key
product_id	INT	Foreign key to products
action	ENUM	Type of transaction
quantity	INT	Quantity changed
previous_quantity	INT	Quantity before change
new_quantity	INT	Quantity after change
notes	TEXT	Additional details
created_at	TIMESTAMP	Transaction timestamp
🔒 Security Features
Password hashing using bcrypt

Session-based authentication

SQL injection prevention (prepared statements)

XSS protection

Secure logout

🚀 Future Enhancements
Multi-user roles (Admin, Manager, Staff)

Sales/Invoice system

Barcode scanning

Email alerts for low stock

Export reports to PDF/Excel

Product categories and brands

Supplier management

Purchase orders

Customer management

Dashboard charts and graphs

📞 Support
For issues or questions:

Check the Troubleshooting section above

Verify XAMPP services are running

Check PHP error logs

Ensure all file permissions are correct

📄 License
This project is for educational purposes only. Marlboro® is a registered trademark of Philip Morris Products S.A.

⚠️ Disclaimer
This is a demonstration inventory management system. All product names, logos, brands, and images are property of their respective owners. This system is not affiliated with or endorsed by Marlboro or Philip Morris International.

🎯 Credits
Developed with PHP and MySQL

Bootstrap 5 for responsive design

Font Awesome for icons

XAMPP for local development environment