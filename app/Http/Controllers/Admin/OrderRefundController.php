<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CashfreeService;
use App\Http\Controllers\CashfreePaymentController;

class OrderRefundController extends Controller
{
    public function refund(
        Order $order,
        CashfreeService $cashfree
    ) {
        if ($order->status !== 'PAID') {
            abort(400, 'Only paid orders can be refunded');
        }

        app(CashfreePaymentController::class)
            ->refundOrder($order->order_id, $order->amount, $cashfree);

        $order->update(['status' => 'REFUNDED']);

        return back()->with('success', 'Refund initiated');
    }
}