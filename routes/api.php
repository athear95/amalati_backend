<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\CounterController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\WithdrawalController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransferController;
use App\Http\Controllers\Api\AgentController;
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\WheelController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\SupportController;
use App\Http\Controllers\Api\MultiplierController;
use App\Http\Controllers\Api\ReferralController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\LegalController;
use App\Http\Controllers\Api\ProfileController;

Route::prefix('v1')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::get('/legal/pages', [LegalController::class, 'pages']);

    Route::middleware('api.token')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);

        Route::get('/profile', [ProfileController::class, 'show']);
        Route::post('/profile/update', [ProfileController::class, 'update']);
        Route::post('/profile/change-password', [ProfileController::class, 'changePassword']);
        Route::post('/profile/delete-account', [ProfileController::class, 'deleteAccount']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/fcm-token', [AuthController::class, 'updateFcmToken']);

        Route::get('/home', [HomeController::class, 'index']);

        Route::get('/counter/levels', [CounterController::class, 'levels']);
        Route::get('/multipliers', [MultiplierController::class, 'index']);
        Route::post('/multipliers/buy', [MultiplierController::class, 'buy']);
        Route::post('/counter/upgrade', [CounterController::class, 'upgrade']);
        Route::post('/counter/start', [CounterController::class, 'start']);
        Route::post('/counter/claim', [CounterController::class, 'claim']);

        Route::get('/wallet/transactions', [WalletController::class, 'transactions']);

        Route::get('/withdrawals', [WithdrawalController::class, 'index']);
        Route::post('/withdrawals', [WithdrawalController::class, 'store']);

        Route::get('/referrals', [ReferralController::class, 'summary']);

        Route::get('/transfers', [TransferController::class, 'index']);
        Route::post('/transfers', [TransferController::class, 'store']);

        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/product-orders', [ProductController::class, 'orders']);
        Route::post('/products/{product}/order', [ProductController::class, 'order']);

        Route::get('/agents', [AgentController::class, 'index']);
        Route::get('/statuses', [StatusController::class, 'index']);

        Route::get('/wheel/prizes', [WheelController::class, 'prizes']);
        Route::post('/wheel/spin', [WheelController::class, 'spin']);

        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead']);

        Route::get('/devices', [DeviceController::class, 'index']);

        Route::get('/support/tickets', [SupportController::class, 'index']);
        Route::post('/support/tickets', [SupportController::class, 'store']);
        Route::get('/support/tickets/{ticket}', [SupportController::class, 'show']);
        Route::post('/support/tickets/{ticket}/reply', [SupportController::class, 'reply']);
    });
});
