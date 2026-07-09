<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CounterLevelController;
use App\Http\Controllers\Admin\WithdrawalController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductOrderController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\StatusController;
use App\Http\Controllers\Admin\WheelPrizeController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\TransferController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Admin\MultiplierController;
use App\Http\Controllers\Admin\ReferralController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\ApiDocController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\ReportController;

Route::redirect('/', '/admin/dashboard');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
        Route::get('/reports/export/{type}', [ReportController::class, 'export'])->name('admin.reports.export');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('admin.audit_logs.index');
        Route::get('/api-docs', [ApiDocController::class, 'index'])->name('admin.api_docs.index');

        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
        Route::post('/users/{user}/credit', [UserController::class, 'credit'])->name('admin.users.credit');
        Route::post('/users/{user}/debit', [UserController::class, 'debit'])->name('admin.users.debit');
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggleStatus');

        Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');

        Route::get('/counter-levels', [CounterLevelController::class, 'index'])->name('admin.counter_levels.index');
        Route::post('/counter-levels/{level}', [CounterLevelController::class, 'update'])->name('admin.counter_levels.update');

        Route::get('/withdrawals', [WithdrawalController::class, 'index'])->name('admin.withdrawals.index');
        Route::post('/withdrawals/{withdrawal}/approve', [WithdrawalController::class, 'approve'])->name('admin.withdrawals.approve');
        Route::post('/withdrawals/{withdrawal}/reject', [WithdrawalController::class, 'reject'])->name('admin.withdrawals.reject');
        Route::post('/withdrawals/{withdrawal}/paid', [WithdrawalController::class, 'paid'])->name('admin.withdrawals.paid');

        Route::get('/transfers', [TransferController::class, 'index'])->name('admin.transfers.index');
        Route::get('/referrals', [ReferralController::class, 'index'])->name('admin.referrals.index');
        Route::get('/devices', [DeviceController::class, 'index'])->name('admin.devices.index');
        Route::post('/devices/{device}/toggle', [DeviceController::class, 'toggle'])->name('admin.devices.toggle');

        Route::get('/multipliers', [MultiplierController::class, 'index'])->name('admin.multipliers.index');
        Route::post('/multipliers', [MultiplierController::class, 'store'])->name('admin.multipliers.store');
        Route::post('/multipliers/{multiplier}', [MultiplierController::class, 'update'])->name('admin.multipliers.update');
        Route::post('/multipliers/{multiplier}/toggle', [MultiplierController::class, 'toggle'])->name('admin.multipliers.toggle');
        Route::delete('/multipliers/{multiplier}', [MultiplierController::class, 'destroy'])->name('admin.multipliers.destroy');

        Route::get('/sliders', [SliderController::class, 'index'])->name('admin.sliders.index');
        Route::post('/sliders', [SliderController::class, 'store'])->name('admin.sliders.store');
        Route::post('/sliders/{slider}/toggle', [SliderController::class, 'toggle'])->name('admin.sliders.toggle');
        Route::delete('/sliders/{slider}', [SliderController::class, 'destroy'])->name('admin.sliders.destroy');

        Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
        Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::post('/products/{product}/toggle', [ProductController::class, 'toggle'])->name('admin.products.toggle');
        Route::get('/product-orders', [ProductOrderController::class, 'index'])->name('admin.product_orders.index');
        Route::post('/product-orders/{order}/status', [ProductOrderController::class, 'updateStatus'])->name('admin.product_orders.status');

        Route::get('/agents', [AgentController::class, 'index'])->name('admin.agents.index');
        Route::post('/agents', [AgentController::class, 'store'])->name('admin.agents.store');
        Route::post('/agents/{agent}', [AgentController::class, 'update'])->name('admin.agents.update');
        Route::post('/agents/{agent}/toggle', [AgentController::class, 'toggle'])->name('admin.agents.toggle');
        Route::delete('/agents/{agent}', [AgentController::class, 'destroy'])->name('admin.agents.destroy');

        Route::get('/statuses', [StatusController::class, 'index'])->name('admin.statuses.index');
        Route::post('/statuses', [StatusController::class, 'store'])->name('admin.statuses.store');
        Route::post('/statuses/{status}/toggle', [StatusController::class, 'toggle'])->name('admin.statuses.toggle');
        Route::delete('/statuses/{status}', [StatusController::class, 'destroy'])->name('admin.statuses.destroy');

        Route::get('/wheel', [WheelPrizeController::class, 'index'])->name('admin.wheel.index');
        Route::post('/wheel', [WheelPrizeController::class, 'store'])->name('admin.wheel.store');
        Route::post('/wheel/{prize}', [WheelPrizeController::class, 'update'])->name('admin.wheel.update');
        Route::post('/wheel/{prize}/toggle', [WheelPrizeController::class, 'toggle'])->name('admin.wheel.toggle');
        Route::delete('/wheel/{prize}', [WheelPrizeController::class, 'destroy'])->name('admin.wheel.destroy');

        Route::get('/notifications', [NotificationController::class, 'index'])->name('admin.notifications.index');
        Route::post('/notifications/send', [NotificationController::class, 'send'])->name('admin.notifications.send');

        Route::get('/support', [SupportController::class, 'index'])->name('admin.support.index');
        Route::get('/support/{ticket}', [SupportController::class, 'show'])->name('admin.support.show');
        Route::post('/support/{ticket}/reply', [SupportController::class, 'reply'])->name('admin.support.reply');
        Route::post('/support/{ticket}/close', [SupportController::class, 'close'])->name('admin.support.close');
    });
});
