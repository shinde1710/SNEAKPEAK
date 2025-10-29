# 👟 SneakPeak - Premium Sneaker E-commerce Platform

A modern, full-featured sneaker e-commerce platform built with Laravel and MDBootstrap.

## ✨ Features

### User Features
- 🔐 Complete authentication system (Login, Signup, Password Reset)
- 🏠 Responsive landing page with featured collections
- 🛍️ Advanced product listing with filters and search
- 📱 Mobile-first design with bottom navigation
- 🛒 Full cart and checkout flow
- 💳 Multiple payment gateways (Razorpay, Stripe, PayPal)
- 📦 Order tracking and management
- ❤️ Wishlist and recently viewed
- 🔔 Stock alerts and price drop notifications
- 🎟️ Coupon and loyalty system

### Admin Features
- 👥 Role-based access control
- 📊 Product and inventory management
- 📈 Sales reports and analytics
- 🎫 Coupon management
- ⚙️ Configurable payment gateways
- 📧 Email template customization
- 🚚 Shipping and fulfillment tracking
- 💰 Transaction reconciliation

## 🚀 Tech Stack

- **Backend**: Laravel 10 (PHP 8.1+)
- **Frontend**: MDBootstrap 6, Alpine.js, SCSS
- **Database**: MySQL
- **Cache/Queue**: Redis
- **Search**: Meilisearch
- **Payments**: Razorpay, Stripe, PayPal
- **Build Tool**: Vite

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- Node.js & npm
- MySQL 5.7+
- Redis
- Meilisearch (optional, for advanced search)

## 🛠️ Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd Sneakpeak
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   - Create a MySQL database named `sneakpeak`
   - Update `.env` with your database credentials

6. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start development server**
   ```bash
   php artisan serve
   ```

9. **Start Vite (in another terminal)**
   ```bash
   npm run dev
   ```

## 🔑 Default Admin Credentials

After seeding:
- **Email**: admin@sneakpeak.com
- **Password**: password

## 📁 Project Structure

```
├── app/
│   ├── Http/Controllers/      # Controllers
│   ├── Models/                # Eloquent models
│   ├── Services/              # Business logic
│   └── Policies/              # Authorization policies
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── resources/
│   ├── views/                 # Blade templates
│   ├── js/                    # JavaScript files
│   └── scss/                  # SCSS stylesheets
├── routes/
│   ├── web.php               # Web routes
│   └── api.php               # API routes
└── public/                    # Public assets
```

## 🎨 Design System

- **Mobile**: Bottom navigation, full-width cards, touch-friendly buttons
- **Desktop**: Top navbar, grid layouts, hover states
- **Theme**: Dark/Light mode support
- **Components**: MDBootstrap Material Design components

## 🔒 Security Features

- CSRF protection
- Rate limiting
- reCAPTCHA on auth and checkout
- Prepared statements
- Content Security Policy
- Secure password hashing

## 📧 Email Configuration

Update `.env` with your SMTP settings or use a transactional email service.

## 💳 Payment Gateway Setup

Configure your preferred payment gateway in `.env`:
- **Razorpay**: Add `RAZORPAY_KEY` and `RAZORPAY_SECRET`
- **Stripe**: Add `STRIPE_KEY` and `STRIPE_SECRET`
- **PayPal**: Add `PAYPAL_CLIENT_ID` and `PAYPAL_SECRET`

## 🧪 Testing

```bash
php artisan test
```

## 📝 License

MIT License

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📞 Support

For support, email support@sneakpeak.com or create an issue in the repository.
