<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function transactions(Request $request)
    {
        $user = $request->attributes->get('auth_user');
        $transactions = $user->transactions()
            ->latest()
            ->paginate(30);

        return response()->json($transactions);
    }
}
