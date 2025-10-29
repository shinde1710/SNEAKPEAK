# 🚀 SneakPeak Installation Guide

Complete step-by-step guide to get your SneakPeak e-commerce platform up and running.

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP 8.1 or higher**
- **Composer** (latest version)
- **Node.js** (v16 or higher) and **npm**
- **MySQL 5.7+** or **MariaDB 10.3+**
- **Redis** (optional, for caching and queues)
- **Meilisearch** (optional, for advanced search)

## 🛠️ Installation Steps

### 1. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 2. Environment Configuration

```bash
# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Configure Database

Open `.env` file and update database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sneakpeak
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Create Database

Create a new MySQL database:

```sql
CREATE DATABASE sneakpeak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run Migrations and Seeders

```bash
# Run all migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

This will create:
- Admin user (admin@sneakpeak.com / password)
- Sample brands (Nike, Adidas, Jordan, etc.)
- Sample categories and collections
- Sample products with variants
- Default settings

### 6. Create Storage Link

```bash
php artisan storage:link
```

### 7. Build Frontend Assets

```bash
# Development build
npm run dev

# Production build
npm run build

# Watch for changes (development)
npm run watch
```

### 8. Configure Redis (Optional but Recommended)

Update `.env`:

```env
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

### 9. Configure Meilisearch (Optional)

```env
SCOUT_DRIVER=meilisearch
MEILISEARCH_HOST=http://127.0.0.1:7700
MEILISEARCH_KEY=
```

Then import products to search index:

```bash
php artisan scout:import "App\Models\Product"
```

### 10. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 🔐 Default Credentials

### Admin Panel
- **URL**: http://localhost:8000/admin/dashboard
- **Email**: admin@sneakpeak.com
- **Password**: password

### Test Customer
- **Email**: customer@example.com
- **Password**: password

### Other Admin Roles
- **Catalogue Manager**: catalogue@sneakpeak.com / password
- **Operations**: ops@sneakpeak.com / password

## ⚙️ Additional Configuration

### Payment Gateways

#### Razorpay
```env
PAYMENT_GATEWAY=razorpay
RAZORPAY_KEY=your_key_id
RAZORPAY_SECRET=your_key_secret
```

#### Stripe
```env
PAYMENT_GATEWAY=stripe
STRIPE_KEY=your_publishable_key
STRIPE_SECRET=your_secret_key
```

#### PayPal
```env
PAYMENT_GATEWAY=paypal
PAYPAL_CLIENT_ID=your_client_id
PAYPAL_SECRET=your_secret
PAYPAL_MODE=sandbox  # or 'live' for production
```

### Email Configuration

For development, use Mailtrap or similar:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=hello@sneakpeak.com
MAIL_FROM_NAME="SneakPeak"
```

### Tax & Shipping

```env
TAX_ENABLED=true
GST_PERCENTAGE=18

COD_ENABLED=true
COD_MAX_AMOUNT=5000
```

## 🎨 Customization

### Logo & Branding

1. Replace logo in `public/images/logo.png`
2. Update site name in `.env`:
   ```env
   APP_NAME="Your Store Name"
   ```

### Theme Colors

Edit `resources/scss/app.scss`:

```scss
:root {
    --primary-color: #2563eb;  // Your brand color
    --secondary-color: #64748b;
}
```

Then rebuild assets:
```bash
npm run build
```

## 🚀 Production Deployment

### 1. Optimize Application

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### 2. Build Production Assets

```bash
npm run build
```

### 3. Set Permissions

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 4. Environment Variables

Update `.env` for production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Use strong random key
APP_KEY=base64:...

# Production database
DB_HOST=your_production_host
DB_DATABASE=your_production_db
DB_USERNAME=your_production_user
DB_PASSWORD=strong_password

# Enable HTTPS
SESSION_SECURE_COOKIE=true
```

### 5. Setup Queue Worker

```bash
# Using supervisor or systemd
php artisan queue:work --tries=3
```

### 6. Setup Cron Job

Add to crontab:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## 🔧 Troubleshooting

### Issue: "Class not found" errors
```bash
composer dump-autoload
php artisan clear-compiled
```

### Issue: Permission denied on storage
```bash
chmod -R 775 storage bootstrap/cache
```

### Issue: Mix manifest not found
```bash
npm run build
```

### Issue: Database connection failed
- Check MySQL is running
- Verify credentials in `.env`
- Ensure database exists

### Issue: 500 Error
- Check `storage/logs/laravel.log`
- Enable debug mode temporarily: `APP_DEBUG=true`

## 📚 Next Steps

1. **Add Products**: Login to admin panel and add your products
2. **Configure Payment**: Set up your payment gateway credentials
3. **Customize Design**: Modify views and styles to match your brand
4. **Setup Email**: Configure SMTP for transactional emails
5. **Enable Search**: Install and configure Meilisearch for better search
6. **Add SSL**: Enable HTTPS for production

## 🆘 Support

For issues and questions:
- Check `storage/logs/laravel.log` for errors
- Review this documentation
- Check Laravel documentation: https://laravel.com/docs

## 📝 Important Notes

- **Never commit `.env` file** to version control
- **Change all default passwords** before going live
- **Enable HTTPS** in production
- **Regular backups** of database and uploaded files
- **Keep dependencies updated** for security

## ✅ Verification Checklist

- [ ] Database migrations completed
- [ ] Seeders run successfully
- [ ] Storage link created
- [ ] Assets compiled
- [ ] Admin login works
- [ ] Products display on homepage
- [ ] Cart functionality works
- [ ] Payment gateway configured
- [ ] Email sending works
- [ ] All permissions set correctly

---

**Congratulations!** 🎉 Your SneakPeak e-commerce platform is now ready to use!
