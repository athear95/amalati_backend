<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ApiToken;
use App\Models\AppSetting;

class ApiTokenAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ((bool) AppSetting::value('maintenance_mode', false)) {
            return response()->json([
                'message' => AppSetting::value('maintenance_message', 'التطبيق تحت الصيانة حالياً'),
                'maintenance' => true,
            ], 503);
        }

        $plainToken = $request->bearerToken();

        if (!$plainToken) {
            return response()->json(['message' => 'Unauthorized: missing token'], 401);
        }

        $token = ApiToken::with('user')
            ->where('token_hash', hash('sha256', $plainToken))
            ->first();

        if (!$token || !$token->user || $token->user->account_status !== 'active') {
            return response()->json(['message' => 'Unauthorized: invalid token'], 401);
        }

        if ($token->expires_at && now()->greaterThan($token->expires_at)) {
            return response()->json(['message' => 'Unauthorized: token expired'], 401);
        }

        $token->forceFill(['last_used_at' => now()])->save();
        $request->attributes->set('auth_user', $token->user);
        $request->attributes->set('api_token', $token);

        return $next($request);
    }
}
