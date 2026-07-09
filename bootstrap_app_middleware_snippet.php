<?php

// ضع هذا داخل bootstrap/app.php ضمن withMiddleware

use Illuminate\Foundation\Configuration\Middleware;

->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin.auth' => \App\Http\Middleware\AdminAuthMiddleware::class,
        'api.token' => \App\Http\Middleware\ApiTokenAuthMiddleware::class,
    ]);
})
