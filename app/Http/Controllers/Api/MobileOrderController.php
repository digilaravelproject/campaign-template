<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use App\Services\OrderService;
use App\Support\MobileStore;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobileOrderController
{
    private function owned(string $number, bool $lock = false): Order
    {
        return Order::where('user_id', auth()->id())->where('order_number', $number)->when($lock, fn ($q) => $q->lockForUpdate())->firstOrFail();
    }

    private function overview(Order $order): array
    {
        return $order->only(['order_number', 'created_at', 'total_amount', 'order_status', 'payment_status', 'payment_method', 'courier_name', 'tracking_number', 'updated_at']) +
        ['delivery' => $order->checkout_data['delivery'] ?? 'ship', 'pickup_address' => $order->checkout_data['pickup_address'] ?? null, 'pickup_eta' => $order->checkout_data['pickup_eta'] ?? null];
    }

    public function index()
    {
        return ['success' => true, 'data' => Order::where('user_id', auth()->id())->latest('id')->paginate(20)->through(fn ($o) => $this->overview($o))];
    }

    public function show(string $number)
    {
        $order = $this->owned($number);

        return ['success' => true, 'data' => $this->overview($order) + $order->only(['subtotal', 'shipping_charge', 'discount_amount', 'coupon_code', 'cancel_reason', 'customer_name', 'customer_email', 'customer_phone']) + [
            'items' => $order->items,
            'shipping_address' => ($order->checkout_data['delivery'] ?? null) === 'pickup' ? null : $order->shipping_address,
            'shipping_method' => $order->checkout_data['shipping_method'] ?? $order->shippingMethod?->name,
            'billing_address' => $order->checkout_data['billing_address'] ?? $order->shipping_address,
            'request' => DB::table('order_requests')->where('order_id', $order->id)->first(),
        ]];
    }

    public function tracking(string $number)
    {
        return ['success' => true, 'data' => $this->overview($this->owned($number))];
    }

    public function cancel(Request $request, string $number, OrderService $service)
    {
        $data = $request->validate(['reason' => 'required|string|max:500']);

        return DB::transaction(function () use ($number, $service, $data) {
            $order = $this->owned($number, true);
            if (! in_array($order->order_status, ['pending', 'processing', 'ready'], true) || $order->tracking_number || $order->courier_order_id) {
                abort(409, 'Order cannot be cancelled here. Contact support.');
            }
            $order = $service->updateStatus($order, ['order_status' => 'cancelled', 'cancel_reason' => $data['reason']]);

            return ['success' => true, 'data' => $this->overview($order), 'message' => $order->payment_status === 'paid' ? 'Cancelled. Refund requires store processing.' : 'Cancelled.'];
        });
    }

    public function requestReturn(Request $request, string $number)
    {
        $data = $request->validate(['type' => 'required|in:return,exchange', 'reason' => 'required|string|max:500']);

        return DB::transaction(function () use ($number, $data) {
            $order = $this->owned($number, true);
            if ($order->order_status !== 'delivered' || DB::table('order_requests')->where('order_id', $order->id)->exists()) {
                abort(409, 'Requires a delivered order with no previous request.');
            }
            $id = DB::table('order_requests')->insertGetId($data + ['order_id' => $order->id, 'created_at' => now(), 'updated_at' => now()]);
            MobileStore::notify($order->user_id, $number, ucfirst($data['type']).' request received.', $order->theme_slug);

            return ['success' => true, 'data' => ['id' => $id, 'status' => 'requested']];
        });
    }

    public function invoice(string $number)
    {
        $order = $this->owned($number);
        if (! in_array($order->payment_status, ['paid', 'refunded']) || $order->order_status === 'cancelled') {
            abort(409, 'Invoice unavailable.');
        }
        $pdf = new Dompdf;
        $pdf->loadHtml(view('mobile-invoice', compact('order'))->render(), 'UTF-8');
        $pdf->render();

        return response($pdf->output(), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="invoice-'.$order->id.'.pdf"', 'Cache-Control' => 'private, no-store']);
    }
}
