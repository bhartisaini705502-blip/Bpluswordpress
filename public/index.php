<?php
/**
 * B-Plus POS System - Entry Point
 * Main application bootstrap file
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define root path
define('ROOT_PATH', dirname(__DIR__));

// Load configuration
$configFile = ROOT_PATH . '/config/config.php';
if (!file_exists($configFile)) {
    die("Configuration file not found. Please copy config.example.php to config.php and fill in your credentials.");
}

// Load helpers
require_once ROOT_PATH . '/app/helpers/functions.php';
require_once ROOT_PATH . '/app/helpers/Session.php';
require_once ROOT_PATH . '/app/helpers/Router.php';
require_once ROOT_PATH . '/app/helpers/WooCommerceAPI.php';
require_once ROOT_PATH . '/config/database.php';

// Set timezone
$config = require $configFile;
date_default_timezone_set($config['app']['timezone']);

// Start session
Session::start();

// Initialize router
$router = new Router();

// Define routes

// Auth routes
$router->get('/', 'AuthController@login');
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@processLogin');
$router->get('/logout', 'AuthController@logout');

// POS routes
$router->get('/pos', 'POSController@index');
$router->post('/pos/add-to-cart', 'POSController@addToCart');
$router->post('/pos/remove-from-cart', 'POSController@removeFromCart');
$router->post('/pos/update-cart', 'POSController@updateCart');
$router->post('/pos/checkout', 'POSController@checkout');
$router->get('/pos/receipt/{orderId}', 'POSController@receipt');

// Product routes
$router->get('/products', 'ProductController@index');
$router->get('/products/search', 'ProductController@search');
$router->get('/products/{id}', 'ProductController@show');

// Customer routes
$router->get('/customers', 'CustomerController@index');
$router->get('/customers/search', 'CustomerController@search');
$router->get('/customers/{id}', 'CustomerController@show');

// Dashboard routes
$router->get('/dashboard', 'DashboardController@index');
$router->get('/dashboard/sales', 'DashboardController@sales');
$router->get('/dashboard/reports', 'DashboardController@reports');

// API routes (for AJAX)
$router->get('/api/products', 'APIController@products');
$router->get('/api/customers', 'APIController@customers');
$router->post('/api/cart/add', 'APIController@addToCart');
$router->post('/api/cart/remove', 'APIController@removeFromCart');
$router->get('/api/cart', 'APIController@getCart');

// Dispatch the request
$router->dispatch();
