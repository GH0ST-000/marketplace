# MyOrder Marketplace - Instagram Seller Order Management

A simple SaaS web application for Instagram-based sellers to accept and manage customer orders through a public order page.

## Problem

Instagram sellers currently receive orders through DMs, which causes:
- Missed messages
- Lost orders
- No structured tracking

## Solution

Each seller gets a unique public order page link (to place in their Instagram bio) where customers can place orders. All orders appear in a single admin dashboard for the seller.

## Target Users

- Instagram shops
- Home-based food businesses
- Handmade and small local sellers
- Users with 10–200 orders per month

## Core Features

### Authentication
- ✅ Email-based magic link login (no passwords)

### Public Order Page (No Login Required)
- ✅ Accessible via `/public/{shop-slug}`
- ✅ Display seller's products (image, name, price)
- ✅ Shopping cart functionality
- ✅ Customer form (name, phone, address)
- ✅ Order submission

### Admin Dashboard (FilamentPHP)
- ✅ View all orders in a table
- ✅ Order details view
- ✅ Update order status (NEW, PROCESSING, SENT)

### Product Management
- ✅ Add, edit, delete products
- ✅ Set price and upload images
- ✅ Enable/disable products
- ✅ Sort order management

### Notifications
- ✅ Email notification when new order is placed

## Tech Stack

- **Backend:** Laravel 12
- **Admin Panel:** FilamentPHP 3
- **Frontend:** Livewire 3 + Tailwind CSS 4
- **Database:** SQLite (default) / MySQL / PostgreSQL
- **Testing:** Pest 4

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- SQLite (or MySQL/PostgreSQL)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd marketplace
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install NPM dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure Database**
   
   The default configuration uses SQLite. If you want to use MySQL or PostgreSQL, update your `.env` file:
   
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=marketplace
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run Migrations and Seeders**
   ```bash
   php artisan migrate --seed
   ```
   
   This will create the database structure and populate it with demo data:
   - Demo seller account: `seller@example.com`
   - Demo shop: `sweet-delights`
   - Sample products and orders

7. **Build Frontend Assets**
   ```bash
   npm run build
   ```

8. **Configure Mail**
   
   For development, you can use Laravel Log driver or Mailtrap:
   
   ```env
   MAIL_MAILER=log
   ```
   
   Or use Mailtrap for testing:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=your-username
   MAIL_PASSWORD=your-password
   ```

9. **Start the Development Server**
   ```bash
   composer run dev
   ```
   
   This will start:
   - Laravel server (http://localhost:8000)
   - Queue worker
   - Log viewer
   - Vite dev server

   Or start them individually:
   ```bash
   php artisan serve
   npm run dev
   ```

## Usage

### For Sellers

1. **Login**
   - Visit `/login`
   - Enter your email address
   - Check your email for the magic link
   - Click the link to access the admin dashboard

2. **Managing Products**
   - Go to `/admin/products`
   - Create, edit, or delete products
   - Upload product images
   - Toggle product availability
   - Set sort order for display

3. **Managing Orders**
   - Go to `/admin/orders`
   - View all orders with status
   - Click on an order to see details
   - Update order status (NEW → PROCESSING → SENT)
   - View customer information and order items

4. **Share Your Order Page**
   - Your public order page URL: `/public/{your-shop-slug}`
   - Add this link to your Instagram bio
   - Example: `https://yoursite.com/public/sweet-delights`

### For Customers

1. Visit the seller's public order page
2. Browse available products
3. Add items to cart
4. Fill in delivery information
5. Submit the order
6. Receive order confirmation with order number

## Testing

### Run All Tests
```bash
php artisan test --compact
```

### Run Specific Test File
```bash
php artisan test --compact tests/Feature/MagicLinkAuthenticationTest.php
```

### Run Tests with Filter
```bash
php artisan test --compact --filter="can submit an order"
```

### Test Coverage

The application includes comprehensive tests for:
- ✅ Magic link authentication
- ✅ Public order page functionality
- ✅ Product management
- ✅ Order management
- ✅ Model relationships
- ✅ Business logic

## Code Quality

### Run Pint (Code Formatter)
```bash
vendor/bin/pint
```

### Run Larastan (Static Analysis)
```bash
vendor/bin/phpstan analyse
```

## Demo Data

After running `php artisan migrate --seed`, you'll have:

**Demo Seller Account:**
- Email: `seller@example.com`
- Shop: Sweet Delights Bakery
- Slug: `sweet-delights`

**Products:** 6 bakery items (cookies, cakes, brownies, etc.)

**Orders:** 3 sample orders in different statuses (NEW, PROCESSING, SENT)

**Public Order Page:** Visit `/public/sweet-delights`

## Project Structure

```
app/
├── Filament/
│   └── Resources/          # Admin resources (Products, Orders)
├── Http/
│   └── Controllers/        # MagicLinkController
├── Livewire/              # PublicOrderPage component
├── Models/                # Eloquent models
└── Notifications/         # Email notifications

database/
├── factories/             # Model factories
├── migrations/            # Database migrations
└── seeders/              # Database seeders

resources/
├── views/
│   ├── auth/             # Magic link login view
│   ├── components/       # Blade components
│   └── livewire/         # Livewire views

tests/
├── Feature/              # Feature tests
└── Unit/                 # Unit tests
```

## API Endpoints

The application doesn't expose a REST API by default. All functionality is accessed through:

- `/login` - Magic link authentication
- `/admin/*` - FilamentPHP admin panel (requires authentication)
- `/public/{shop-slug}` - Public order page

## Environment Variables

Key environment variables:

```env
APP_NAME="MyOrder"
APP_URL=http://localhost

DB_CONNECTION=sqlite

MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"

QUEUE_CONNECTION=database
```

## Production Deployment

### Recommended Steps

1. Set up a production database
2. Configure a real mail service (Mailgun, SendGrid, etc.)
3. Set up queue workers (Supervisor or similar)
4. Use a proper web server (Nginx + PHP-FPM)
5. Enable HTTPS
6. Set `APP_ENV=production` and `APP_DEBUG=false`
7. Run `php artisan optimize`
8. Run `npm run build` for production assets

### Queue Workers

For production, set up a queue worker:

```bash
php artisan queue:work --tries=3
```

Use Supervisor or similar to keep the queue worker running.

## Security Considerations

- Magic link tokens expire after 15 minutes
- Tokens can only be used once
- Shop owners can only see their own products and orders
- CSRF protection enabled on all forms
- SQL injection protection via Eloquent ORM

## Future Enhancements

Potential features for v2:
- SMS notifications (Twilio integration)
- Payment gateway integration
- Order tracking for customers
- Multi-shop support per user
- Analytics dashboard
- Inventory management
- Discount codes
- Customer accounts

## Support

For issues or questions, please open an issue on GitHub.

## License

This project is open-sourced software licensed under the MIT license.
