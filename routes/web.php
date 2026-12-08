<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\WebsiteController;

// Public Flagship 3D Website Routes (Isolated from Admin Panel & POS Terminal)
Route::get('/', [WebsiteController::class, 'home'])->name('website.home');
Route::get('/menu', [WebsiteController::class, 'menu'])->name('website.menu');
Route::get('/meal-plans', [WebsiteController::class, 'mealPlans'])->name('website.meal-plans');
Route::get('/catering', [WebsiteController::class, 'catering'])->name('website.catering');
Route::get('/about', [WebsiteController::class, 'about'])->name('website.about');
Route::get('/contact', [WebsiteController::class, 'contact'])->name('website.contact');
Route::post('/contact', [WebsiteController::class, 'submitContact'])
    ->middleware('throttle:10,1')
    ->name('website.contact.submit');
Route::get('/faq', [WebsiteController::class, 'faq'])->name('website.faq');
Route::get('/media/dish/{food}', [WebsiteController::class, 'dishThumb'])->name('website.dish.thumb');

// Public Legal Pages (Google Play, Apple App Store & PDPA Compliance)
Route::get('/terms', [WebsiteController::class, 'terms'])->name('terms');
Route::get('/privacy', [WebsiteController::class, 'privacy'])->name('privacy');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated Point of Sale (POS) Routes (Accessible by POS staff and Admins; restricted from Chef)
Route::middleware(['auth', 'not_chef'])->group(function () {
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pos/receipt/{order}', [PosController::class, 'receipt'])->name('pos.receipt');
    Route::get('/pos/recent-orders', [PosController::class, 'recentOrders'])->name('pos.recentOrders');
    Route::get('/pos/customers/search', [PosController::class, 'searchCustomers'])->name('pos.customers.search');
});

// Authenticated Administrative Application Routes (Strictly restricted from POS accounts)
Route::middleware(['auth', 'not_pos'])->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    
    // Food & Menu Management (Full CRUD - Accessible by Kitchen/Chef)
    Route::get('/foods/export', [FoodController::class, 'exportItems'])->name('foods.export');
    Route::get('/foods/template', [FoodController::class, 'downloadTemplate'])->name('foods.template');
    Route::post('/foods/import', [FoodController::class, 'importItems'])->name('foods.import');
    Route::get('/foods', [FoodController::class, 'index'])->name('foods.index');
    Route::post('/foods', [FoodController::class, 'store'])->name('foods.store');
    Route::get('/foods/{food}', [FoodController::class, 'show'])->name('foods.show');
    Route::put('/foods/{food}', [FoodController::class, 'update'])->name('foods.update');
    Route::delete('/foods/{food}', [FoodController::class, 'destroy'])->name('foods.destroy');
    Route::get('/categories', [FoodController::class, 'index'])->name('categories');
    // Route::get('/beverages', [FoodController::class, 'beverages'])->name('beverages.index');
    
    // Orders (Accessible by Chef; financial columns & driver actions hidden)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::patch('/orders/{order}/update-address', [OrderController::class, 'updateAddress'])->name('orders.updateAddress');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    // Route::patch('/orders/{order}/beverage', [OrderController::class, 'updateBeverage'])->name('orders.updateBeverage');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    
    // Notifications & Messages
    Route::get('/notifications', [PageController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/mark-all-read', [PageController::class, 'markAllNotificationsRead'])->name('notifications.markAllRead');
    Route::post('/notifications/{id}/read', [PageController::class, 'markNotificationRead'])->name('notifications.markRead');
    Route::get('/category/{slug}', [PageController::class, 'category'])->name('category');
    Route::get('/messages', [PageController::class, 'messages'])->name('messages');

    // Administration, Drivers, Financial & Reports (Strictly restricted from Chef)
    Route::middleware('not_chef')->group(function () {
        Route::get('/dashboard/sales-export', [PageController::class, 'exportSalesSummary'])->name('dashboard.salesExport');
        Route::get('/orders/export', [OrderController::class, 'export'])->name('orders.export');
        Route::post('/orders/{order}/assign-driver', [OrderController::class, 'assignDriver'])->name('orders.assignDriver');
        Route::post('/orders/bulk-assign', [OrderController::class, 'bulkAssign'])->name('orders.bulkAssign');
        Route::post('/orders/{order}/verify-payment', [OrderController::class, 'verifyPayment'])->name('orders.verifyPayment');
        Route::post('/orders/{order}/reject-payment', [OrderController::class, 'rejectPayment'])->name('orders.rejectPayment');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
        
        Route::get('/events', [EventController::class, 'indexWeb'])->name('events');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
        Route::post('/events/{event}/assign-driver', [EventController::class, 'assignDriver'])->name('events.assignDriver');
        
        Route::get('/drivers', [DriverController::class, 'index'])->name('drivers');
        Route::post('/drivers', [DriverController::class, 'store'])->name('drivers.store');
        Route::put('/drivers/{driver}', [DriverController::class, 'update'])->name('drivers.update');
        Route::patch('/drivers/{driver}/status', [DriverController::class, 'updateStatus'])->name('drivers.updateStatus');
        Route::delete('/drivers/{driver}', [DriverController::class, 'destroy'])->name('drivers.destroy');
        
        Route::get('/bills', [PageController::class, 'bills'])->name('bills');
        
        // Financial & Transactions Management
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transactions/{order}/verify', [TransactionController::class, 'verifyPayment'])->name('transactions.verify');
        Route::post('/transactions/{order}/reject', [TransactionController::class, 'rejectPayment'])->name('transactions.reject');
        Route::delete('/transactions/{order}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
        
        // Customers Management
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/pos-export', [CustomerController::class, 'exportPosCustomers'])->name('customers.pos.export');
        Route::put('/customers/pos/{posCustomer}', [CustomerController::class, 'updatePosCustomer'])->name('customers.pos.update');
        Route::delete('/customers/pos/{posCustomer}', [CustomerController::class, 'destroyPosCustomer'])->name('customers.pos.destroy');
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
        
        // Reports & Analytics Management
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
        
        // History & Logs
        Route::get('/logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('logs.index');
        Route::get('/logs/export-order-history', [\App\Http\Controllers\ActivityLogController::class, 'exportOrderHistory'])->name('logs.export.orders');
        Route::get('/logs/export-system-activity', [\App\Http\Controllers\ActivityLogController::class, 'exportSystemActivity'])->name('logs.export.system');
        Route::get('/settings/checkout', [PageController::class, 'checkoutSettings'])->name('settings.checkout');
        Route::get('/settings/security', [PageController::class, 'securitySettings'])->name('settings.security');

        // Promotional Offers Management
        Route::get('/offers', [\App\Http\Controllers\OfferController::class, 'index'])->name('offers');
        Route::post('/offers', [\App\Http\Controllers\OfferController::class, 'store'])->name('offers.store');
        Route::put('/offers/{offer}', [\App\Http\Controllers\OfferController::class, 'update'])->name('offers.update');
        Route::delete('/offers/{offer}', [\App\Http\Controllers\OfferController::class, 'destroy'])->name('offers.destroy');
        Route::patch('/offers/{offer}/toggle', [\App\Http\Controllers\OfferController::class, 'toggle'])->name('offers.toggle');

        Route::resource('users', UserController::class)->except(['show']);
    });
});
