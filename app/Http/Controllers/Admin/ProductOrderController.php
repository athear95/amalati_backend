<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use Illuminate\Http\Request;

class ProductOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $orders = ProductOrder::with(['user', 'product'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(30);

        return view('admin.product_orders.index', compact('orders', 'status'));
    }

    public function updateStatus(Request $request, ProductOrder $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,processing,delivered,rejected'],
        ]);

        $order->update(['status' => $data['status']]);
        return back()->with('success', 'تم تحديث حالة الطلب');
    }
}
