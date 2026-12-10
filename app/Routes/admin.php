<?php

use App\Core\App;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\ProductController;
use App\Controllers\Admin\CategoryController;
use App\Controllers\Admin\OrderController;
use App\Controllers\Admin\UserController;
use App\Controllers\Admin\AuthController;
use App\Middleware\AdminMiddleware;
use App\Middleware\CsrfMiddleware;

$router = App::router();

// Admin Auth
$router->get('/admin/login', [AuthController::class, 'showLogin']);
$router->post('/admin/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
$router->get('/admin/logout', [AuthController::class, 'logout']);
$router->post('/admin/logout', [AuthController::class, 'logout'], [CsrfMiddleware::class]);

// Admin Protected Routes
$router->group(['prefix' => 'admin', 'middleware' => AdminMiddleware::class], function ($r) {
    // Dashboard
    $r->get('/dashboard', [DashboardController::class, 'index']);

    // Quản lý Sản phẩm
    $r->get('/products', [ProductController::class, 'index']);
    $r->get('/products/create', [ProductController::class, 'create']);
    $r->post('/products/store', [ProductController::class, 'store'], [CsrfMiddleware::class]);
    $r->get('/products/{id}/edit', [ProductController::class, 'edit']);
    $r->post('/products/{id}/update', [ProductController::class, 'update'], [CsrfMiddleware::class]);
    $r->post('/products/{id}/delete', [ProductController::class, 'delete'], [CsrfMiddleware::class]);

    // Quản lý Danh mục
    $r->get('/categories', [CategoryController::class, 'index']);
    $r->get('/categories/create', [CategoryController::class, 'create']);
    $r->post('/categories/store', [CategoryController::class, 'store'], [CsrfMiddleware::class]);
    $r->get('/categories/{id}/edit', [CategoryController::class, 'edit']);
    $r->post('/categories/{id}/update', [CategoryController::class, 'update'], [CsrfMiddleware::class]);
    $r->post('/categories/{id}/delete', [CategoryController::class, 'delete'], [CsrfMiddleware::class]);

    // Quản lý Đơn hàng
    $r->get('/orders', [OrderController::class, 'index']);
    $r->get('/orders/{id}', [OrderController::class, 'detail']);
    $r->post('/orders/{id}/status', [OrderController::class, 'updateStatus'], [CsrfMiddleware::class]);

    // Quản lý Người dùng
    $r->get('/users', [UserController::class, 'index']);
    $r->post('/users/{id}/toggle', [UserController::class, 'toggleStatus'], [CsrfMiddleware::class]);
});

