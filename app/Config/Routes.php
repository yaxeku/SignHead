<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route: Customer landing page (guest view)
$routes->get('/', 'Customer::landing');

// Customer routes
$routes->get('customer', 'Customer::landing'); // Always show landing for guests
$routes->get('customer/dashboard', 'Customer::dashboard'); // Dashboard for logged-in customers
$routes->get('customer/profile', 'Customer::profile'); // Customer profile page
$routes->get('customer/settings', 'Customer::settings'); // Customer settings page
$routes->post('customer/login', 'Customer::login'); // Login POST handler
$routes->get('customer/logout', 'Customer::logout');
$routes->post('customer/placeOrder', 'Customer::placeOrder'); // Place order via AJAX

// Staff routes
$routes->get('staff', 'Staff::dashboard');
$routes->get('staff/dashboard', 'Staff::dashboard');
$routes->get('staff/orders', 'Staff::orders');
$routes->get('staff/products', 'Staff::products');
$routes->get('staff/notifications', 'Staff::notifications');
$routes->get('staff/profile', 'Staff::profile');
$routes->get('staff/logout', 'Staff::logout');
$routes->get('staff/order/(:num)', 'Staff::getOrder/$1');
$routes->post('staff/order/update-status', 'Staff::updateOrderStatus');
$routes->post('staff/order/delete', 'Staff::deleteOrder');

// Admin routes
$routes->get('admin/dashboard', 'Home::dashboard');
$routes->get('admin/manage-users', 'Home::manageUsers');
$routes->get('admin/manage-products', 'Home::manageProducts');
$routes->get('admin/manage-orders', 'Home::manageOrders');
$routes->get('admin/report', 'Home::report');
$routes->get('admin/profile', 'Home::profile');
$routes->get('admin/logout', 'Home::logout');
$routes->get('admin/user/(:num)', 'Home::getUser/$1'); // Get user data by ID
$routes->post('admin/user/update', 'Home::updateUser'); // Update user
$routes->get('admin/order/(:num)', 'Home::getOrder/$1'); // Get order data by ID
$routes->post('admin/order/update-status', 'Home::updateOrderStatus'); // Update order status
$routes->get('admin/transaction/(:num)', 'Home::getTransaction/$1'); // Get transaction data by ID
$routes->post('admin/transaction/add', 'Home::addTransaction'); // Add new transaction
$routes->post('admin/transaction/update', 'Home::updateTransaction'); // Update transaction
$routes->post('admin/transaction/delete', 'Home::deleteTransaction'); // Delete transaction

// Legacy admin routes (redirect to new ones)
$routes->get('dashboard', 'Home::dashboard');
$routes->get('manage-users', 'Home::manageUsers');
$routes->get('manage-products', 'Home::manageProducts');
$routes->get('manage-orders', 'Home::manageOrders');
$routes->get('report', 'Home::report');

// Auth routes (if needed)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::loginPost');
$routes->get('logout', 'Auth::logout');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registerPost');

// Forgot Password routes
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password/verify', 'Auth::verifyIdentity');
$routes->get('forgot-password/reset', 'Auth::resetPassword');
$routes->post('forgot-password/reset', 'Auth::resetPasswordPost');

// Profile route (placeholder)
$routes->get('profile', function() {
    $session = session();
    if (!$session->get('isLoggedIn')) {
        return redirect()->to('/login');
    }
    return view('profile');
});

// Service page
$routes->get('service', function() {
	return view('service_new');
});

// Request a Quote page
$routes->get('request-quote', function() {
	return view('request_quote_new');
});

// Contact page
$routes->get('contact', function() {
	return view('contact_new');
});

// Register routes
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registerPost');
