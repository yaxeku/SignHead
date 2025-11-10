# SignHead Graphics Advertising - Database Setup Guide

This guide will help you set up the database for the SignHead Graphics Advertising project.

## Prerequisites

- XAMPP installed with MySQL running
- PHP 7.4 or higher
- Composer installed

## Database Configuration

The database configuration is already set in `app/Config/Database.php`:
- **Database Name**: `signhead_db`
- **Username**: `root`
- **Password**: (empty)
- **Host**: `localhost`

## Setup Instructions

### Step 1: Start XAMPP Services

1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL** services

### Step 2: Create the Database

Open your browser and go to `http://localhost/phpmyadmin`, then run:

```sql
CREATE DATABASE signhead_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

Or create it via command line:

```bash
# Open MySQL command line from XAMPP
mysql -u root -p

# Create database (press Enter when prompted for password)
CREATE DATABASE signhead_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
EXIT;
```

### Step 3: Run Migrations

Open PowerShell or Command Prompt in your project directory and run:

```bash
# Navigate to project directory
cd c:\xampp\htdocs\signhead

# Run migrations to create tables
php spark migrate
```

This will create the following tables:
- `users` - Admin, staff, and customer accounts
- `products` - Products catalog
- `orders` - Customer orders
- `order_items` - Order line items
- `quotes` - Quote requests from customers
- `transactions` - Payment transactions

### Step 4: Seed the Database

Populate the database with sample data:

```bash
php spark db:seed DatabaseSeeder
```

This will insert:
- **5 Users** (admin, staff, customer, and 2 test customers)
- **10 Products** (trophies, medals, plaques, certificates, etc.)
- **3 Orders** with order items
- **4 Quote requests**
- **3 Payment transactions**

## Default User Accounts

After seeding, you can login with these accounts:

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Role**: Admin
- **Access**: Full system access

### Staff Account
- **Username**: `staff`
- **Password**: `staff123`
- **Role**: Staff
- **Access**: Staff dashboard

### Customer Account
- **Username**: `customer`
- **Password**: `customer123`
- **Role**: Customer
- **Access**: Customer dashboard

## Database Schema Overview

### Users Table
- Stores admin, staff, and customer accounts
- Fields: id, username, email, password, full_name, role, status

### Products Table
- Stores product catalog
- Fields: id, name, category, description, price, stock, image, status

### Orders Table
- Stores customer orders
- Fields: id, order_number, customer_name, customer_email, customer_phone, total_amount, status, order_date

### Order Items Table
- Links products to orders
- Fields: id, order_id, product_id, product_name, quantity, price, subtotal

### Quotes Table
- Stores quote requests from customers
- Fields: id, name, email, phone, product, quantity, message, status

### Transactions Table
- Stores payment transactions
- Fields: id, reference_id, order_id, customer_name, amount, paid_amount, balance, payment_method, payment_date, status

## Troubleshooting

### Migration Errors

If you encounter migration errors, you can rollback and retry:

```bash
# Rollback all migrations
php spark migrate:rollback

# Run migrations again
php spark migrate
```

### Reset Database

To completely reset the database:

```bash
# Drop all tables
php spark migrate:rollback

# Recreate tables
php spark migrate

# Reseed data
php spark db:seed DatabaseSeeder
```

### Connection Issues

If you can't connect to the database:
1. Verify MySQL is running in XAMPP
2. Check database credentials in `app/Config/Database.php`
3. Ensure the database `signhead_db` exists in phpMyAdmin

## Running the Application

After setup, start the development server:

```bash
php spark serve
```

Then open your browser to:
- **Homepage**: http://localhost:8080
- **Admin Login**: http://localhost:8080/login (use admin/admin123)

## Additional Commands

```bash
# Check migration status
php spark migrate:status

# Create a new migration
php spark make:migration MigrationName

# Create a new seeder
php spark make:seeder SeederName

# Run specific seeder
php spark db:seed SeederName
```

## Notes

- All passwords are hashed using PHP's `password_hash()` function
- The database uses UTF-8 encoding (utf8mb4)
- Foreign key constraints are enabled for data integrity
- Timestamps are automatically managed by CodeIgniter

## Support

For issues or questions, please check:
- CodeIgniter 4 Documentation: https://codeigniter.com/user_guide/
- Database Configuration: https://codeigniter.com/user_guide/database/index.html
- Migrations: https://codeigniter.com/user_guide/dbmgmt/migration.html
