# 🗄️ SneakPeak Database Setup Guide

## Option 1: Using Laravel Migrations (Recommended)

This is the recommended approach as it ensures compatibility and proper setup.

```bash
# 1. Create database
mysql -u root -p -e "CREATE DATABASE sneakpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Run migrations and seeders
php artisan migrate:fresh --seed
```

This will create:
- All 28 database tables
- Sample data (users, brands, products, settings)
- Proper indexes and foreign keys

---

## Option 2: Export Current Database to SQL

If you want a SQL dump file:

### On Windows (XAMPP):

```bash
# Export database
mysqldump -u root sneakpeak > database/sneakpeak_export.sql

# Or use the provided batch file
export-database.bat
```

### On Linux/Mac:

```bash
# Export database
mysqldump -u root -p sneakpeak > database/sneakpeak_export.sql
```

### Import SQL file:

```bash
# Create database first
mysql -u root -p -e "CREATE DATABASE sneakpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import SQL dump
mysql -u root -p sneakpeak < database/sneakpeak_export.sql
```

---

## Option 3: Manual SQL Schema

Here's the complete database structure:

### Database Creation

```sql
CREATE DATABASE IF NOT EXISTS sneakpeak 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE sneakpeak;
```

### Core Tables

The database includes these main tables:

1. **Users & Authentication**
   - `users` - User accounts with roles
   - `password_reset_tokens` - Password reset tokens

2. **Products**
   - `brands` - Sneaker brands
   - `categories` - Product categories
   - `collections` - Product collections
   - `products` - Main products table
   - `product_variants` - Size/color variants
   - `product_images` - Product images
   - `collection_product` - Collection-product pivot

3. **E-commerce**
   - `carts` - Shopping carts
   - `cart_items` - Cart items
   - `orders` - Customer orders
   - `order_items` - Order line items
   - `coupons` - Discount coupons
   - `addresses` - Customer addresses

4. **Inventory**
   - `inventory_logs` - Stock movement tracking
   - `stock_alerts` - Back-in-stock alerts
   - `price_alerts` - Price drop alerts

5. **Customer Engagement**
   - `wishlists` - Customer wishlists
   - `reviews` - Product reviews
   - `recently_viewed` - Recently viewed products

6. **Support & Returns**
   - `return_requests` - Return/exchange requests
   - `support_tickets` - Customer support tickets
   - `ticket_replies` - Support ticket replies

7. **Special Features**
   - `raffles` - Limited release raffles
   - `raffle_entries` - Raffle entries
   - `notifications` - User notifications
   - `activity_logs` - Audit trail

8. **System**
   - `settings` - System configuration
   - `migrations` - Laravel migrations tracker

---

## Quick Setup Commands

### Create Database and Run Migrations

```bash
# Windows (XAMPP)
mysql -u root -e "CREATE DATABASE sneakpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate:fresh --seed

# Linux/Mac
mysql -u root -p -e "CREATE DATABASE sneakpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate:fresh --seed
```

### Export Database

```bash
# Windows (XAMPP)
cd C:\xampp\mysql\bin
mysqldump -u root sneakpeak > C:\xampp\htdocs\Sneakpeak\database\sneakpeak.sql

# Linux/Mac
mysqldump -u root -p sneakpeak > database/sneakpeak.sql
```

### Import Database

```bash
# Windows (XAMPP)
mysql -u root sneakpeak < database\sneakpeak.sql

# Linux/Mac
mysql -u root -p sneakpeak < database/sneakpeak.sql
```

---

## Default Data Included

When you run `php artisan db:seed`, you get:

### Users
- **Admin**: admin@sneakpeak.com / password
- **Catalogue Manager**: catalogue@sneakpeak.com / password
- **Operations**: ops@sneakpeak.com / password
- **Customer**: customer@example.com / password

### Brands (12)
Nike, Adidas, New Balance, Puma, Converse, Jordan, Reebok, Vans, Asics, Under Armour, Skechers, Fila

### Categories (8)
Basketball Shoes, Running Shoes, Lifestyle Sneakers, Training Shoes, Football Boots, Skateboarding Shoes, Tennis Shoes, Walking Shoes

### Collections (7)
New Arrivals, Limited Edition, Best Sellers, Sale, Basketball Collection, Running Collection, Lifestyle Collection

### Products (4 Sample Products)
- Air Jordan 1 Retro High OG
- Nike Air Max 90
- Adidas Ultraboost 22
- Nike Dunk Low

Each product includes multiple variants (sizes/colors) with stock quantities.

### Settings
- Payment gateway configuration
- Shipping settings
- Tax settings
- Loyalty program settings

---

## Database Credentials

Update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sneakpeak
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

## Troubleshooting

### Error: Database doesn't exist
```bash
mysql -u root -p -e "CREATE DATABASE sneakpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Error: Access denied
- Check username and password in `.env`
- Ensure MySQL is running

### Error: Foreign key constraint fails
- Run migrations in order: `php artisan migrate:fresh`
- Don't manually modify migration order

### Reset Database
```bash
# Drop all tables and recreate
php artisan migrate:fresh --seed
```

---

## Production Database Setup

For production deployment:

1. **Create Production Database**
```sql
CREATE DATABASE sneakpeak_production 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

2. **Update Production .env**
```env
DB_CONNECTION=mysql
DB_HOST=your_production_host
DB_DATABASE=sneakpeak_production
DB_USERNAME=your_production_user
DB_PASSWORD=strong_password
```

3. **Run Migrations Only (No Seeders)**
```bash
php artisan migrate --force
```

4. **Create Admin User Manually**
```bash
php artisan tinker
```
```php
User::create([
    'name' => 'Admin',
    'email' => 'admin@yourdomain.com',
    'password' => Hash::make('your-secure-password'),
    'role' => 'super_admin',
    'email_verified_at' => now(),
]);
```

---

## Backup Strategy

### Automated Daily Backup

Create a backup script:

**Windows (backup.bat):**
```batch
@echo off
set BACKUP_DIR=C:\backups\sneakpeak
set DATE=%date:~-4,4%%date:~-10,2%%date:~-7,2%
mysqldump -u root sneakpeak > %BACKUP_DIR%\sneakpeak_%DATE%.sql
```

**Linux/Mac (backup.sh):**
```bash
#!/bin/bash
BACKUP_DIR="/backups/sneakpeak"
DATE=$(date +%Y%m%d)
mysqldump -u root -p sneakpeak > $BACKUP_DIR/sneakpeak_$DATE.sql
```

### Schedule with Cron (Linux/Mac)
```bash
# Daily backup at 2 AM
0 2 * * * /path/to/backup.sh
```

### Schedule with Task Scheduler (Windows)
- Open Task Scheduler
- Create Basic Task
- Set trigger: Daily at 2:00 AM
- Action: Start a program -> backup.bat

---

## Need Help?

- Check `storage/logs/laravel.log` for errors
- Verify MySQL is running: `mysql -u root -p`
- Test connection: `php artisan tinker` then `DB::connection()->getPdo();`

---

**Recommended**: Use `php artisan migrate:fresh --seed` for the cleanest setup! ✅
