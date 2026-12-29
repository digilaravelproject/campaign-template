<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\AddressService;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\RazorpayService;
use App\Support\MobileStore;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MobileCheckoutController
{
    public function __construct(private CartService $cart, private OrderService $orders, private RazorpayService $gateway) {}

    public function options(AddressService $addresses)
    {
        $config = MobileStore::config();

        return ['success' => true, 'data' => [
            'shipping_methods' => ShippingMethod::active()->orderBy('id')->get(),
            'pickup' => $config['pickup_address'] ? ['address' => $config['pickup_address'], 'eta' => $config['pickup_eta'], 'charge' => 0] : null,
            'addresses' => $addresses->checkoutAddresses(auth()->user()),
        ]];
    }

    public function saveAddress(Request $request, AddressService $addresses)
    {
        $data = $request->validate([
            'label' => 'nullable|string|max:50',
            'name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'regex:/^(?:\+?91)?[6-9]\d{9}$/'],
            'email' => 'nullable|email|max:150',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip' => 'required|digits:6',
            'country' => 'sometimes|in:India',
            'is_default' => 'sometimes|boolean',
        ]);
        $address = DB::transaction(function () use ($data, $addresses) {
            $user = User::lockForUpdate()->findOrFail(auth()->id());
            $existing = $user->addresses()->where('address', $data['address'])
                ->where('zip', $data['zip'])->where('phone', AddressService::normalizePhone($data['phone']))->first();

            return $addresses->saveAddress($user, $data + [
                'label' => $existing?->label ?? 'Home', 'country' => 'India',
                'is_default' => $existing?->is_default ?? false,
            ], $existing?->id);
        });

        return ['success' => true, 'data' => $address];
    }

    public function coupons()
    {
        return ['success' => true, 'data' => Coupon::active()->where('show_in_checkout', true)->whereIn('payment_mode', ['all', 'prepaid'])
            ->where(fn ($q) => $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit'))
            ->get(['code', 'name', 'description', 'discount_type', 'amount', 'max_discount_amount', 'minimum_spend', 'maximum_spend', 'first_order_only', 'expires_at'])];
    }

    private function summary(?string $code): array
    {
        $rows = Cart::where('user_id', auth()->id())->orderBy('product_id')->lockForUpdate()->get();
        if ($rows->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
        }
        foreach ($rows as $row) {
            $product = Product::visibleInCatalog()->lockForUpdate()->find($row->product_id);
            $variant = $row->product_variant_id ? ProductVariant::where('product_id', $row->product_id)->where('is_published', true)->lockForUpdate()->find($row->product_variant_id) : null;
            if (! $product || (! $variant && ($row->product_variant_id || $product->product_type === 'variable')) || $row->quantity < 1 || $product->availableStock($variant) < $row->quantity) {
                throw ValidationException::withMessages(['cart' => 'Check product availability and quantities.']);
            }
            $row->setRelation('product', $product)->setRelation('productVariant', $variant);
        }
        if ($code !== null) {
            $code = strtoupper($code);
            if (! Coupon::active()->where('code', $code)->whereIn('payment_mode', ['all', 'prepaid'])->lockForUpdate()->first()) {
                throw ValidationException::withMessages(['coupon_code' => 'Invalid or expired prepaid coupon.']);
            }
        }
        $summary = $this->cart->getSummary($code, $rows);
        if ($code !== null && ! $summary['coupon_code']) {
            throw ValidationException::withMessages(['coupon_code' => 'Coupon does not apply to this cart.']);
        }

        return $summary;
    }

    public function apply(Request $request)
    {
        $input = $request->validate(['coupon_code' => 'required|string|max:100']);
        $summary = DB::transaction(fn () => $this->summary($input['coupon_code']));

        return ['success' => true, 'data' => array_intersect_key($summary, array_flip(['coupon_code', 'subtotal', 'discount', 'bogo_discount', 'total']))];
    }

    private function validateCheckout(Request $request): array
    {
        $ship = $request->input('delivery') === 'ship';
        $rules = [
            'delivery' => 'required|in:ship,pickup',
            'contact' => ['required', 'string', 'max:150', function ($key, $value, $fail) {
                if (! filter_var($value, FILTER_VALIDATE_EMAIL) && ! preg_match('/^(?:\+?91)?[6-9]\d{9}$/', $value)) {
                    $fail('Enter an email or Indian mobile number.');
                }
            }],
            'coupon_code' => 'nullable|string|max:100', 'marketing_opt_in' => 'sometimes|boolean', 'save_address' => 'sometimes|boolean',
            'shipping_method_id' => $ship ? 'required|integer' : 'prohibited',
            'idempotency_key' => 'required|string|min:8|max:80',
            'shipping_address' => $ship ? 'required|array' : 'prohibited',
            'billing_address' => $ship ? 'sometimes|array' : 'required|array',
        ];
        foreach (['shipping_address', 'billing_address'] as $field) {
            if (($field === 'shipping_address' && ! $ship) || ($field === 'billing_address' && $ship && ! $request->has($field))) {
                continue;
            }
            foreach (['firstname' => 'nullable|string|max:50', 'lastname' => 'required|string|max:65', 'address' => 'required|string|max:300', 'apartment' => 'nullable|string|max:120', 'city' => 'required|string|max:100', 'state' => 'required|string|max:100', 'country' => 'required|in:India', 'zip' => 'required|digits:6', 'mobile' => ['nullable', 'string', 'regex:/^(?:\+?91)?[6-9]\d{9}$/']] as $key => $rule) {
                $rules[$field.'.'.$key] = $rule;
            }
        }

        return $request->validate($rules);
    }

    public function create(Request $request)
    {
        $data = $this->validateCheckout($request);
        if (! filter_var(Setting::getValue('razorpay_enabled', false), FILTER_VALIDATE_BOOLEAN)) {
            abort(503, 'Razorpay is disabled in Store Settings.');
        }

        return DB::transaction(function () use ($data) {
            $user = User::lockForUpdate()->findOrFail(auth()->id());
            $key = hash('sha256', MobileStore::theme().'|'.$user->id.'|'.$data['idempotency_key']);
            $hash = hash('sha256', json_encode(Arr::sortRecursive($data)));
            $existing = Order::where('user_id', $user->id)->where('idempotency_key', $key)->first();
            if ($existing) {
                if (($existing->checkout_data['hash'] ?? null) !== $hash || $existing->order_status !== 'pending') {
                    abort(409, 'Use a new checkout key or check your orders.');
                }

                return $this->paymentResponse($existing);
            }
            $summary = $this->summary($data['coupon_code'] ?? null);
            $ship = $data['delivery'] === 'ship';
            $method = $ship ? ShippingMethod::active()->find($data['shipping_method_id']) : null;
            $config = MobileStore::config();
            if ($ship && ! $method) {
                throw ValidationException::withMessages(['shipping_method_id' => 'Select an active shipping method.']);
            }
            if (! $ship && ! $config['pickup_address']) {
                throw ValidationException::withMessages(['delivery' => 'Pickup unavailable.']);
            }
            $charge = $method?->calculateCharge($summary['subtotal']) ?? 0;
            $total = round($summary['total'] + $charge, 2);
            if ($total < 1) {
                throw ValidationException::withMessages(['cart' => 'Razorpay requires a positive payable amount of at least INR 1.']);
            }
            $billing = $data['billing_address'] ?? $data['shipping_address'];
            $addr = $data['shipping_address'] ?? $billing;
            $addr['name'] = trim(($addr['firstname'] ?? '').' '.$addr['lastname']);
            $email = filter_var($data['contact'], FILTER_VALIDATE_EMAIL);
            $addr['email'] = $email ?: $user->email;
            $addr['mobile'] = $addr['mobile'] ?? ($email ? $user->phone : $data['contact']);
            if (! preg_match('/^(?:\+?91)?[6-9]\d{9}$/', (string) $addr['mobile'])) {
                throw ValidationException::withMessages(['mobile' => 'Include an Indian mobile number in the address.']);
            }
            if (! empty($addr['apartment'])) {
                $addr['address'] .= ', '.$addr['apartment'];
            }
            $order = $this->orders->placeCheckoutOrder($summary, $addr, 'razorpay', $method, $charge, $total, $key);
            if (! empty($data['save_address'])) {
                UserAddress::firstOrCreate(['user_id' => $user->id, 'phone' => $order->customer_phone, 'address' => $addr['address'], 'zip' => $addr['zip']], array_intersect_key($addr, array_flip(['name', 'city', 'state', 'country', 'email'])));
            }
            try {
                $payment = $this->gateway->createOrder($order);
            } catch (ConnectionException|\RuntimeException $e) {
                abort(502, 'Unable to create Razorpay order. Check gateway configuration or retry.');
            }
            $order->update(['checkout_data' => [
                'hash' => $hash, 'delivery' => $data['delivery'], 'billing_address' => $billing, 'contact' => $data['contact'],
                'marketing_opt_in' => (bool) ($data['marketing_opt_in'] ?? false),
                'pickup_address' => $ship ? null : $config['pickup_address'], 'pickup_eta' => $ship ? null : $config['pickup_eta'],
                'shipping_method' => $method?->name, 'payment' => $payment, 'separate_billing' => $ship && isset($data['billing_address']),
                'cart' => $summary['items']->map->only(['id', 'quantity'])->all(),
            ]]);

            return $this->paymentResponse($order);
        });
    }

    private function paymentResponse(Order $order)
    {
        return ['success' => true, 'data' => $order->checkout_data['payment'] + $order->only(['order_number', 'subtotal', 'discount_amount', 'shipping_charge', 'total_amount', 'payment_status', 'order_status']) + ['delivery' => $order->checkout_data['delivery']]];
    }

    public function verify(Request $request)
    {
        $input = $request->validate(['order_number' => 'required|string', 'razorpay_order_id' => 'required|string', 'razorpay_payment_id' => ['required', 'regex:/^pay_[a-zA-Z0-9]+$/'], 'razorpay_signature' => 'required|string|size:64']);
        $order = Order::where('user_id', auth()->id())->whereNotNull('checkout_data')->where('order_number', $input['order_number'])->firstOrFail();
        try {
            $verified = $this->gateway->verifyMobile($order, $input);
        } catch (ConnectionException $e) {
            abort(502,'Payment lookup unavailable. Retry verification.');
        }

        return ['success' => true, 'data' => $verified->only(['order_number', 'payment_status', 'order_status', 'total_amount'])];
    }
}
