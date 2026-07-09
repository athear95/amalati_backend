<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PointTransaction;
use App\Models\PointTransfer;
use App\Models\ProductOrder;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $transactions = PointTransaction::query();
        $withdrawals = Withdrawal::query();
        $orders = ProductOrder::query();
        $users = User::where('role', 'user');

        foreach ([$transactions, $withdrawals, $orders, $users] as $query) {
            if ($from) {
                $query->whereDate('created_at', '>=', $from);
            }
            if ($to) {
                $query->whereDate('created_at', '<=', $to);
            }
        }

        $stats = [
            'new_users' => (clone $users)->count(),
            'credited_points' => (clone $transactions)->where('type', 'credit')->sum('points'),
            'debited_points' => (clone $transactions)->where('type', 'debit')->sum('points'),
            'pending_withdrawals_points' => (clone $withdrawals)->where('status', 'pending')->sum('amount_points'),
            'paid_withdrawals_money' => (clone $withdrawals)->where('status', 'paid')->sum('amount_money'),
            'store_orders' => (clone $orders)->count(),
            'store_orders_points' => (clone $orders)->sum('total_points'),
        ];

        return view('admin.reports.index', compact('stats', 'from', 'to'));
    }

    public function export(Request $request, string $type): StreamedResponse
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $filename = 'amalati_'.$type.'_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($type, $from, $to) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

            if ($type === 'users') {
                fputcsv($out, ['ID', 'الاسم', 'الهاتف', 'الرصيد', 'الحالة', 'كود الدعوة', 'تاريخ التسجيل']);
                $this->dateFilter(User::where('role', 'user')->orderBy('id'), $from, $to)
                    ->chunk(200, function ($rows) use ($out) {
                        foreach ($rows as $u) {
                            fputcsv($out, [$u->id, $u->name, $u->phone, $u->points_balance, $u->account_status, $u->invite_code, $u->created_at]);
                        }
                    });
            } elseif ($type === 'transactions') {
                fputcsv($out, ['ID', 'المستخدم', 'النوع', 'المصدر', 'النقاط', 'قبل', 'بعد', 'الوصف', 'التاريخ']);
                $this->dateFilter(PointTransaction::with('user')->orderBy('id'), $from, $to)
                    ->chunk(200, function ($rows) use ($out) {
                        foreach ($rows as $t) {
                            fputcsv($out, [$t->id, $t->user?->name, $t->type, $t->source, $t->points, $t->balance_before, $t->balance_after, $t->description, $t->created_at]);
                        }
                    });
            } elseif ($type === 'withdrawals') {
                fputcsv($out, ['ID', 'المستخدم', 'النقاط', 'المبلغ', 'طريقة الدفع', 'الحساب', 'الحالة', 'التاريخ']);
                $this->dateFilter(Withdrawal::with('user')->orderBy('id'), $from, $to)
                    ->chunk(200, function ($rows) use ($out) {
                        foreach ($rows as $w) {
                            fputcsv($out, [$w->id, $w->user?->name, $w->amount_points, $w->amount_money, $w->payout_method, $w->payout_account, $w->status, $w->created_at]);
                        }
                    });
            } elseif ($type === 'transfers') {
                fputcsv($out, ['ID', 'من', 'إلى', 'النقاط', 'الرسوم', 'الحالة', 'التاريخ']);
                $this->dateFilter(PointTransfer::with(['sender', 'receiver'])->orderBy('id'), $from, $to)
                    ->chunk(200, function ($rows) use ($out) {
                        foreach ($rows as $tr) {
                            fputcsv($out, [$tr->id, $tr->sender?->name, $tr->receiver?->name, $tr->points, $tr->fee_points, $tr->status, $tr->created_at]);
                        }
                    });
            } elseif ($type === 'orders') {
                fputcsv($out, ['ID', 'المستخدم', 'المنتج', 'الكمية', 'النقاط', 'الحالة', 'الملاحظات', 'التاريخ']);
                $this->dateFilter(ProductOrder::with(['user', 'product'])->orderBy('id'), $from, $to)
                    ->chunk(200, function ($rows) use ($out) {
                        foreach ($rows as $o) {
                            fputcsv($out, [$o->id, $o->user?->name, $o->product?->name, $o->quantity, $o->total_points, $o->status, $o->notes, $o->created_at]);
                        }
                    });
            } else {
                fputcsv($out, ['خطأ']);
                fputcsv($out, ['نوع التقرير غير معروف']);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function dateFilter($query, ?string $from, ?string $to)
    {
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }
        return $query;
    }
}
