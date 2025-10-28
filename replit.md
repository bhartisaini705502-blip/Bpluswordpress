# B-Plus POS System

## Project Overview
B-Plus POS is a comprehensive Point-of-Sale system built in PHP that integrates with WooCommerce via remote MySQL database connection and REST API.

**Created:** October 28, 2025
**Stack:** PHP 8.4, MySQL (Remote), WooCommerce REST API
**Architecture:** MVC Pattern

## Purpose
Provide a robust, web-based POS solution for WooCommerce-powered stores with support for:
- Multi-store management
- Role-based access (Admin, Stock Manager, Cashier)
- Real-time inventory tracking
- Order management and processing
- Customer management
- Sales reporting and analytics

## Project Structure

```
├── app/
│   ├── controllers/     # Business logic controllers
│   ├── models/          # Data models (Product, Order, Customer, User)
│   ├── views/           # HTML templates
│   │   ├── pos/         # POS interface
│   │   ├── auth/        # Login/logout
│   │   ├── dashboard/   # Analytics dashboard
│   │   ├── customers/   # Customer management
│   │   ├── products/    # Product/inventory management
│   │   └── reports/     # Reporting interface
│   └── helpers/         # Utility functions
├── config/              # Configuration files
│   ├── config.php       # Main configuration
│   └── database.php     # Database connection
├── public/              # Web root
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   └── images/          # Images and logos
└── storage/             # Application storage
    ├── logs/            # Error and access logs
    ├── cache/           # Cache files
    └── sessions/        # Session data
```

## Database Integration

### Remote WooCommerce MySQL (Read Operations)
- Products and variations
- Inventory levels
- Customer data
- Order history
- Categories and attributes

### WooCommerce REST API (Write Operations)
- Create orders
- Update stock
- Process refunds
- Manage customers
- Apply coupons

## User Roles

1. **Admin**: Full access to all features
2. **Stock Manager**: Inventory and product management
3. **Cashier**: POS operations only

## Setup Requirements

### Database Connection Details Needed:
- Remote MySQL Host
- Database Name
- Username
- Password
- Port (default: 3306)

### WooCommerce REST API:
- Site URL
- Consumer Key
- Consumer Secret

## Recent Changes
- October 28, 2025: Initial project setup with MVC structure
- October 28, 2025: PHP 8.4 installed with Composer support

## Security Features
- PDO with prepared statements
- Password hashing (bcrypt)
- CSRF protection
- Session management
- Input validation and sanitization
- SQL injection prevention

## User Preferences
- Stack: PHP (as requested)
- Architecture: MVC pattern
- Database: Remote MySQL + WooCommerce API hybrid approach
