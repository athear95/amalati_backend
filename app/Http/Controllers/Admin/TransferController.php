<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PointTransfer;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $transfers = PointTransfer::with(['sender:id,name,phone', 'receiver:id,name,phone'])
            ->latest()
            ->paginate(30);

        return view('admin.transfers.index', compact('transfers'));
    }
}
