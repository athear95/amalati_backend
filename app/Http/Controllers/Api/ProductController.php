<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Services\PointService;
use Illuminate\Http\Request;
use RuntimeException;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->paginate(20);

        return response()->json($products);
    }

    public function orders(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        return response()->json(ProductOrder::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(20));
    }

    public function order(Request $request, Product $product, PointService $points)
    {
        $user = $request->attributes->get('auth_user');
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'payment_type' => ['required', 'in:points,money'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (!$product->is_active) {
            return response()->json(['message' => 'المنتج غير متاح'], 422);
        }

        if ($product->stock !== null && $product->stock < $data['quantity']) {
            return response()->json(['message' => 'الكمية غير متوفرة'], 422);
        }

        $totalPoints = $product->price_points ? $product->price_points * $data['quantity'] : 0;
        $totalMoney = $product->price_money ? $product->price_money * $data['quantity'] : 0;

        if ($data['payment_type'] === 'points') {
            try {
                $points->debit($user, $totalPoints, 'store_order', 'شراء منتج من المتجر', null, ['product_id' => $product->id]);
            } catch (RuntimeException $e) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
        }

        $order = ProductOrder::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => $data['quantity'],
            'total_points' => $data['payment_type'] === 'points' ? $totalPoints : 0,
            'total_money' => $data['payment_type'] === 'money' ? $totalMoney : 0,
            'payment_type' => $data['payment_type'],
            'status' => 'new',
            'notes' => $data['notes'] ?? null,
        ]);

        return response()->json(['message' => 'تم إنشاء طلب المنتج', 'order' => $order], 201);
    }
}
