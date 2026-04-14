<?php
$router->get('/', 'ProductController@shop'); // frontend shop

$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@login');

$router->get('/register', 'AuthController@register');
$router->post('/register', 'AuthController@register');

$router->get('/logout', 'AuthController@logout');

$router->get('/admin/dashboard', 'AdminController@dashboard');

$router->get('/admin/products', 'ProductController@index');
$router->get('/admin/products/create', 'ProductController@create');
$router->post('/admin/products/store', 'ProductController@store');

$router->get('/admin/products/edit', 'ProductController@edit');
$router->post('/admin/products/update', 'ProductController@update');

$router->get('/admin/products/delete', 'ProductController@delete');

// Category routes
$router->get('/admin/categories', 'CategoryController@index');
$router->get('/admin/categories/create', 'CategoryController@create');
$router->post('/admin/categories/store', 'CategoryController@store');
$router->get('/admin/categories/edit', 'CategoryController@edit');
$router->post('/admin/categories/update', 'CategoryController@update');
$router->get('/admin/categories/delete', 'CategoryController@delete');

// Cart routes
$router->get('/cart', 'CartController@index');
$router->post('/cart/add', 'CartController@add');
$router->post('/cart/update', 'CartController@update');
$router->get('/cart/remove', 'CartController@remove');
$router->get('/cart/clear', 'CartController@clear');

// Frontend order routes
$router->get('/checkout', 'OrderController@checkout');
$router->post('/checkout/place', 'OrderController@place');
$router->get('/order/success', 'OrderController@success');
$router->get('/orders', 'OrderController@index');

// Admin order routes
$router->get('/admin/orders', 'AdminOrderController@index');
$router->get('/admin/orders/create', 'AdminOrderController@create');
$router->post('/admin/orders/store', 'AdminOrderController@store');
$router->get('/admin/orders/view', 'AdminOrderController@show');
$router->get('/admin/orders/delete', 'AdminOrderController@delete');
$router->post('/admin/orders/update-status', 'AdminOrderController@updateStatus');

// Admin users route
$router->get('/admin/users', 'AdminUserController@index');

// User dashboard and profile routes
$router->get('/dashboard', 'UserController@dashboard');
$router->get('/user/dashboard', 'UserController@dashboard');
$router->get('/user/wishlist', 'UserController@wishlist');
$router->post('/user/wishlist/add', 'UserController@addWishlist');
$router->post('/user/wishlist/remove', 'UserController@removeWishlist');
$router->post('/user/wishlist/move-to-cart', 'UserController@moveWishlistToCart');
$router->post('/user/wishlist/checkout', 'UserController@checkoutWishlist');
$router->get('/user/orders', 'UserController@orders');
$router->get('/user/profile', 'UserController@profile');