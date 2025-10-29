# ⚡ SneakPeak - Quick Start Guide

Get up and running in 5 minutes!

## 🚀 Fast Installation

```bash
# 1. Install dependencies
composer install && npm install

# 2. Setup environment
copy .env.example .env
php artisan key:generate

# 3. Configure database in .env
# DB_DATABASE=sneakpeak
# DB_USERNAME=root
# DB_PASSWORD=your_password

# 4. Create database and run migrations
php artisan migrate --seed

# 5. Create storage link
php artisan storage:link

# 6. Build assets
npm run build

# 7. Start server
php artisan serve
```

Visit: **http://localhost:8000**

## 🔑 Login Credentials

**Admin Panel**: http://localhost:8000/admin/dashboard
- Email: `admin@sneakpeak.com`
- Password: `password`

**Customer Account**:
- Email: `customer@example.com`
- Password: `password`

## 📁 Project Structure

```
Sneakpeak/
├── app/
│   ├── Http/Controllers/     # All controllers
│   ├── Models/                # Eloquent models
│   ├── Http/Middleware/       # Custom middleware
│   └── Providers/             # Service providers
├── database/
│   ├── migrations/            # 28 database migrations
│   └── seeders/               # Sample data seeders
├── resources/
│   ├── views/                 # Blade templates
│   ├── scss/                  # SCSS stylesheets
│   └── js/                    # JavaScript files
├── routes/
│   └── web.php               # All web routes
└── config/
    └── sneakpeak.php         # Custom configuration
```

## 🎯 Key Features

✅ Complete authentication system
✅ Product catalog with variants
✅ Shopping cart & checkout
✅ Order management
✅ Admin dashboard
✅ Inventory tracking
✅ Coupon system
✅ Wishlist
✅ Reviews & ratings
✅ Mobile responsive
✅ Dark/Light mode

## 🛠️ Common Tasks

### Add a New Product (Admin)
1. Login to admin panel
2. Go to Products → Create New
3. Fill in details and upload images
4. Add variants (sizes/colors)
5. Publish

### Configure Payment Gateway
Edit `.env`:
```env
PAYMENT_GATEWAY=razorpay
RAZORPAY_KEY=your_key
RAZORPAY_SECRET=your_secret
```

### Enable Search
```bash
# Install Meilisearch, then:
php artisan scout:import "App\Models\Product"
```

## 📚 Documentation

- **Full Installation**: See `INSTALLATION_GUIDE.md`
- **Features List**: See `FEATURES_COMPLETED.md`
- **Implementation Status**: See `IMPLEMENTATION_STATUS.md`

## 🆘 Troubleshooting

**Issue**: Database connection failed
```bash
# Check MySQL is running and credentials in .env
```

**Issue**: Assets not loading
```bash
npm run build
```

**Issue**: Permission errors
```bash
chmod -R 775 storage bootstrap/cache
```

## 🎨 Customization

**Change Brand Color**:
Edit `resources/scss/app.scss`:
```scss
:root {
    --primary-color: #your-color;
}
```
Then: `npm run build`

**Change Site Name**:
Edit `.env`:
```env
APP_NAME="Your Store Name"
```

## 📞 Support

Check `storage/logs/laravel.log` for errors

---

**That's it!** You're ready to start selling sneakers! 🎉
