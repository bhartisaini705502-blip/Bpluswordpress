# B-Plus POS System

A comprehensive Point-of-Sale system built in PHP that integrates with WooCommerce via remote MySQL database connection and REST API.

## Features

### MVP (Current Version)
- ✅ **User Authentication** - Secure login with role-based access control
- ✅ **POS Interface** - Intuitive product search and cart management
- ✅ **Product Management** - Browse and search WooCommerce products
- ✅ **Order Creation** - Create orders via WooCommerce REST API
- ✅ **Customer Management** - Search and select customers from WooCommerce
- ✅ **Receipt Generation** - Printable HTML receipts
- ✅ **Dashboard** - Sales analytics and low stock alerts
- ✅ **Multi-payment Methods** - Cash, Card, UPI support
- ✅ **Discount Support** - Apply percentage discounts at checkout
- ✅ **Tax Calculation** - Automatic GST calculation

### Coming Soon
- 📋 Advanced reporting with Excel export
- 📦 Product returns and refunds
- 🎫 Automated coupon generation
- 📧 Email notifications
- 📱 WhatsApp integration
- 🏷️ Barcode label printing
- 🏪 Multi-store management
- 📊 Detailed analytics

## Installation

### Prerequisites
- PHP 8.4+
- Remote access to WooCommerce MySQL database
- WooCommerce REST API credentials

### Setup Steps

1. **Configure Database Connection**
   ```bash
   cp config/config.example.php config/config.php
   ```

2. **Edit config/config.php** with your credentials:
   ```php
   // Remote WooCommerce MySQL Database
   'database' => [
       'host' => 'your-mysql-host.com',
       'port' => 3306,
       'database' => 'your_woocommerce_db',
       'username' => 'your_db_username',
       'password' => 'your_db_password',
       'prefix' => 'wp_', // Your WordPress table prefix
   ],
   
   // WooCommerce REST API
   'woocommerce' => [
       'site_url' => 'https://your-site.com',
       'consumer_key' => 'ck_xxxxx',
       'consumer_secret' => 'cs_xxxxx',
   ],
   ```

3. **Set Up POS Users**
   
   You need to add a custom user meta field to your WordPress users:
   - Meta key: `pos_role`
   - Meta value: `admin`, `cashier`, or `stock_manager`
   
   You can do this via phpMyAdmin or a WordPress plugin like "Advanced Custom Fields".

4. **Start the Server**
   ```bash
   php -S 0.0.0.0:5000 -t public
   ```

5. **Access the POS**
   - Open your browser to `http://localhost:5000`
   - Login with your WordPress credentials

## User Roles

### Admin
- Full access to all features
- View all reports and analytics
- Manage products and inventory
- Create and process orders

### Stock Manager
- Manage products and inventory
- View inventory reports
- Monitor stock levels

### Cashier
- Create and process orders
- Search products
- Manage customers
- View sales receipts

## Architecture

The system follows MVC (Model-View-Controller) pattern:

```
├── app/
│   ├── controllers/     # Business logic
│   ├── models/          # Database operations
│   ├── views/           # HTML templates
│   └── helpers/         # Utility functions
├── config/              # Configuration files
├── public/              # Web root
│   └── index.php        # Entry point
└── storage/             # Logs and sessions
```

## Database Integration

### Hybrid Approach
- **READ operations**: Direct MySQL queries to WooCommerce database (faster)
- **WRITE operations**: WooCommerce REST API (safer, maintains integrity)

### Why This Approach?
- **Performance**: Reading from database is faster than API calls
- **Data Integrity**: Writing through API ensures WooCommerce hooks and validation
- **Reliability**: Best of both worlds

## Security

- ✅ PDO with prepared statements (SQL injection prevention)
- ✅ Password hashing (WordPress PHPass compatible)
- ✅ Session management with regeneration
- ✅ CSRF token protection
- ✅ Input sanitization and validation
- ✅ XSS prevention
- ✅ Secure session storage

## API Endpoints

### Authentication
- `POST /login` - User login
- `GET /logout` - User logout

### POS
- `GET /pos` - POS interface
- `POST /pos/add-to-cart` - Add product to cart
- `POST /pos/checkout` - Complete sale
- `GET /pos/receipt/{id}` - View receipt

### Products
- `GET /products` - List products
- `GET /api/products?search=query` - Search products

### Customers
- `GET /customers` - List customers
- `GET /api/customers?search=query` - Search customers

### Dashboard
- `GET /dashboard` - Analytics dashboard
- `GET /dashboard/sales` - Sales report
- `GET /dashboard/reports` - Reports overview

## Troubleshooting

### Database Connection Failed
- Verify your database credentials in `config/config.php`
- Ensure your server's IP is whitelisted in remote MySQL
- Check if MySQL port (3306) is accessible

### WooCommerce API Errors
- Verify Consumer Key and Secret are correct
- Ensure API is enabled in WooCommerce settings
- Check API permissions in WooCommerce

### Login Issues
- Ensure user has `pos_role` meta field set
- Verify WordPress password hash is compatible
- Check session storage permissions

## Development

### Adding New Features
1. Create model in `app/models/`
2. Create controller in `app/controllers/`
3. Create view in `app/views/`
4. Add route in `public/index.php`

### Database Queries
Always use prepared statements:
```php
$stmt = $this->db->prepare("SELECT * FROM table WHERE id = ?");
$stmt->execute([$id]);
```

### API Calls
Use the WooCommerceAPI helper:
```php
$wcApi = new WooCommerceAPI();
$order = $wcApi->createOrder($orderData);
```

## Support

For issues or questions:
1. Check the logs in `storage/logs/app.log`
2. Verify configuration in `config/config.php`
3. Review WooCommerce database structure

## License

Proprietary - B-Plus POS v1.0

## Credits

Built with:
- PHP 8.4
- Bootstrap 5
- Font Awesome
- jQuery
