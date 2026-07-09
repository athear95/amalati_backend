<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referral;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $referrals = Referral::with(['referrer:id,name,phone,invite_code', 'referredUser:id,name,phone,created_at'])
            ->when($q, function ($query) use ($q) {
                $query->whereHas('referrer', fn($u) => $u->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%"))
                      ->orWhereHas('referredUser', fn($u) => $u->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%"));
            })
            ->latest()
            ->paginate(30);

        return view('admin.referrals.index', compact('referrals', 'q'));
    }
}
