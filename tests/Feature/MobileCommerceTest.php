<?php

use App\Models\Admin;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\User;
use App\Models\UserApiToken;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->customer = User::create(['theme_slug' => 'veena-new', 'name' => 'Buyer', 'email' => 'buyer@example.com', 'password' => 'example-password']);
    $this->withHeaders(['X-Theme-Name' => 'veena-new', 'Authorization' => 'Bearer '.UserApiToken::issueForUser($this->customer, 'veena-new', 'test')]);
    $this->product = Product::create(['theme_slug' => 'veena-new', 'name' => 'Coat', 'slug' => 'coat', 'regular_price' => 1000, 'track_inventory' => true, 'in_stock' => 4, 'is_published' => true, 'show_in_products_page' => true]);
    Cart::create(['session_id' => 'test', 'product_id' => $this->product->id, 'quantity' => 1, 'user_id' => $this->customer->id, 'theme_slug' => 'veena-new']);
    $method = ShippingMethod::create(['name' => 'Standard', 'charge' => 50, 'is_active' => true]);
    Coupon::create(['code' => 'SAVE', 'amount' => 10, 'discount_type' => 'percent', 'show_in_checkout' => true, 'is_active' => true]);
    Setting::setValue('razorpay_key_id', 'key');
    Setting::setValue('razorpay_enabled', '1');
    Setting::setValue('razorpay_key_secret', 'secret');
    Setting::setValue('razorpay_webhook_secret', 'hook');
    $this->address = ['lastname' => 'Buyer', 'address' => 'Flat 2', 'city' => 'Pune', 'state' => 'Maharashtra', 'country' => 'India', 'zip' => '411001', 'mobile' => '9876543210'];
    $this->checkout = ['delivery' => 'ship', 'contact' => 'buyer@example.com', 'shipping_address' => $this->address, 'shipping_method_id' => $method->id, 'idempotency_key' => 'checkout1', 'coupon_code' => 'SAVE', 'save_address' => true];
    $this->entity = ['id' => 'pay_123', 'order_id' => 'order_123', 'status' => 'captured', 'amount' => 95000, 'currency' => 'INR'];
    Http::preventStrayRequests();
});

function fakeMobileGateway(array $entity): void
{
    Http::fake(['*/v1/orders' => fn ($req) => Http::response(['id' => 'order_123', 'amount' => $req['amount'], 'currency' => 'INR']), '*/v1/payments/*' => Http::response($entity)]);
}

test('checkout uses configured store pickup and only the signed-in customer’s profile and saved addresses', function () {
    Setting::setValue('store_address', 'Store location');
    Setting::setValue('contact_email', 'support@example.com');
    $this->getJson('/api/checkout/options')->assertOk()
        ->assertJsonPath('data.pickup.address', 'Store location')
        ->assertJsonPath('data.pickup.charge', 0)
        ->assertJsonCount(0, 'data.addresses');
    $this->getJson('/api/support')->assertJsonPath('data.support_email', 'support@example.com');
    $this->postJson('/api/profile', ['phone' => '9876543210', 'default_shipping_address' => [
        'address_line_1' => 'Flat 2', 'postal_code' => '411001', 'city' => 'Pune', 'state' => 'Maharashtra',
    ]])->assertOk();
    $this->getJson('/api/checkout/options')->assertJsonPath('data.addresses.0.address', 'Flat 2');
    $address = $this->address + ['name' => 'Buyer', 'phone' => '9876543210', 'is_default' => true];
    $id = $this->postJson('/api/addresses', $address)->assertOk()->json('data.id');
    $this->postJson('/api/addresses', $address)->assertJsonPath('data.id', $id);
    $this->getJson('/api/checkout/options')->assertJsonCount(1, 'data.addresses')->assertJsonPath('data.addresses.0.id', $id);
    $other = User::create(['theme_slug' => 'veena-new', 'name' => 'Other', 'email' => 'other@example.com', 'password' => 'test-password']);
    $this->withToken(UserApiToken::issueForUser($other, 'veena-new'))->getJson('/api/checkout/options')->assertJsonCount(0, 'data.addresses');
    DB::table('mobile_settings')->insert(['theme' => 'veena-new', 'config' => '{"disable_pickup":true}']);
    $this->getJson('/api/checkout/options')->assertJsonPath('data.pickup', null);
});

test('ship checkout verifies capture once and renders invoice', function () {
    fakeMobileGateway($this->entity);
    $this->getJson('/api/coupons')->assertOk();
    $this->getJson('/api/checkout/options')->assertOk();
    $this->postJson('/api/coupons/apply', ['coupon_code' => 'SAVE'])->assertOk()->assertJsonPath('data.total', 900);
    $number = $this->postJson('/api/checkout', $this->checkout)->assertOk()->assertJsonPath('data.amount', 95000)->json('data.order_number');
    $this->postJson('/api/checkout', $this->checkout)->assertOk()->assertJsonPath('data.order_number', $number);
    $verify = ['order_number' => $number, 'razorpay_order_id' => 'order_123', 'razorpay_payment_id' => 'pay_123', 'razorpay_signature' => str_repeat('a', 64)];
    $this->postJson('/api/payments/verify', $verify)->assertStatus(422);
    $verify['razorpay_signature'] = hash_hmac('sha256', 'order_123|pay_123', 'secret');
    for ($i = 0; $i < 2; $i++) {
        $this->postJson('/api/payments/verify', $verify)->assertOk()->assertJsonPath('data.payment_status', 'paid');
    }
    Http::assertSentCount(2);
    expect(Cart::count())->toBe(0);
    $this->getJson('/api/orders')->assertOk();
    $this->getJson("/api/orders/$number/tracking")->assertOk();
    $this->getJson("/api/orders/$number")->assertOk();
    $pdf = $this->getJson("/api/orders/$number/invoice")->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect($pdf->getContent())->toStartWith('%PDF');
    $this->postJson("/api/orders/$number/cancel", ['reason' => 'Changed mind'])->assertOk();
    $this->postJson("/api/orders/$number/cancel", ['reason' => 'Again'])->assertStatus(409);
    expect($this->product->fresh()->in_stock)->toBe(4);
    expect(Coupon::first()->used_count)->toBe(0);
});

test('pickup requires a location and accepts duplicate signed webhooks', function () {
    fakeMobileGateway($this->entity);
    $data = ['delivery' => 'pickup', 'contact' => '9876543210', 'billing_address' => $this->address, 'idempotency_key' => 'pickup-123'];
    $this->postJson('/api/checkout', $data)->assertStatus(422);
    DB::table('mobile_settings')->insert(['theme' => 'veena-new', 'config' => '{"pickup_address":"Main store"}']);
    $number = $this->postJson('/api/checkout', $data)->assertOk()->assertJsonPath('data.amount', 100000)->json('data.order_number');
    $this->entity['amount'] = 100000;
    $body = ['event' => 'payment.captured', 'payload' => ['payment' => ['entity' => $this->entity]]];
    for ($i = 0; $i < 2; $i++) {
        $this->postJson('/webhooks/razorpay', $body, ['X-Razorpay-Signature' => hash_hmac('sha256', json_encode($body), 'hook')])->assertOk();
    }
    $this->getJson('/api/notifications')->assertJsonPath('unread', 1);
    $this->postJson('/api/notifications/1/read')->assertOk();
    $order = Order::first();
    expect($order->payment_status)->toBe('paid');
    $service = app(OrderService::class);
    foreach (['ready', 'delivered'] as $status) {
        $service->updateStatus($order, ['order_status' => $status]);
    }
    $this->postJson("/api/orders/$number/requests", ['type' => 'exchange', 'reason' => 'Size'])->assertOk();
    $this->postJson("/api/orders/$number/requests", ['type' => 'return', 'reason' => 'Size'])->assertStatus(409);
    $this->getJson("/api/orders/$number")->assertJsonPath('data.request.type', 'exchange');
});

test('app settings, tickets, token and admin workflows', function () {
    $this->getJson('/api/app-config?platform=ios&version=0.9.0')->assertJsonPath('data.force_update', true);
    Page::create(['slug' => 'terms', 'title' => 'Terms', 'is_active' => true, 'content' => 'Terms']);
    $this->getJson('/api/pages')->assertOk();
    $this->getJson('/api/pages/terms')->assertOk();
    $this->getJson('/api/support')->assertOk();
    $this->postJson('/api/support/tickets', ['title' => 'Help', 'message' => 'Shipping'])->assertOk();
    $this->getJson('/api/support/tickets')->assertOk();
    $token = ['token' => str_repeat('x', 50), 'platform' => 'android'];
    $this->postJson('/api/fcm-token', $token)->assertOk();
    $this->deleteJson('/api/fcm-token', $token)->assertOk();
    $admin = Admin::create(['name' => 'Staff', 'username' => 'staff', 'password' => 'test-password', 'email' => 'staff@example.com']);
    $this->actingAs($admin, 'admin')->withSession(['admin_theme' => 'veena-new']);
    $this->get('/admin/mobile')->assertOk();
    $this->post('/admin/mobile/settings', ['ios_min' => '2.0.0', 'android_min' => '1.0.0', 'faqs' => [['question' => 'Where?', 'answer' => 'Pune']]])->assertSessionHasNoErrors();
    $this->getJson('/api/faqs')->assertJsonPath('data.0.answer', 'Pune');
    $this->post('/admin/mobile/tickets/1', ['reply' => 'On its way'])->assertSessionHas('success');
});

test('gateway failures roll back stock and coupon', function () {
    Http::fake(['*' => Http::response([], 500)]);
    $this->postJson('/api/checkout', $this->checkout)->assertStatus(502);
    expect(Order::count())->toBe(0);
    expect($this->product->fresh()->in_stock)->toBe(4);
    expect(Coupon::first()->used_count)->toBe(0);
});

test('late capture is flagged for refund and never reopens cancelled fulfillment', function () {
    fakeMobileGateway($this->entity);
    $number = $this->postJson('/api/checkout', $this->checkout)->assertOk()->json('data.order_number');
    $this->postJson("/api/orders/$number/cancel", ['reason' => 'Cancel'])->assertOk();
    $capture = ['event' => 'payment.captured', 'payload' => ['payment' => ['entity' => $this->entity]]];
    $refund = ['event' => 'refund.processed', 'payload' => ['refund' => ['entity' => ['id' => 'rfnd_123', 'payment_id' => 'pay_123', 'amount' => 95000, 'currency' => 'INR', 'status' => 'processed']]]];
    foreach ([$capture, $refund, $capture] as $body) {
        $this->postJson('/webhooks/razorpay', $body, ['X-Razorpay-Signature' => hash_hmac('sha256', json_encode($body), 'hook')])->assertOk();
        expect(Order::first()->order_status)->toBe('cancelled');
    }
    expect(Order::first()->payment_status)->toBe('refunded');
    expect($this->product->fresh()->in_stock)->toBe(4);
    expect(Cart::count())->toBe(1);
});

test('other customers cannot read or change an order', function () {
    fakeMobileGateway($this->entity);
    $number = $this->postJson('/api/checkout', $this->checkout)->assertOk()->json('data.order_number');
    $other = User::create(['theme_slug' => 'veena-new', 'name' => 'Other', 'email' => 'other@example.com', 'password' => 'password']);
    $this->withToken(UserApiToken::issueForUser($other, 'veena-new', 'test'));
    foreach (['', '/tracking', '/invoice'] as $path) {
        $this->getJson("/api/orders/$number".$path)->assertNotFound();
    }
    $this->postJson("/api/orders/$number/cancel", ['reason' => 'test'])->assertNotFound();
    $this->getJson('/api/orders')->assertJsonCount(0, 'data.data');
});

test('wrong amount is rejected and a stale order releases stock once', function () {
    $this->entity['amount'] = 100;
    fakeMobileGateway($this->entity);
    $number = $this->postJson('/api/checkout', $this->checkout)->assertOk()->json('data.order_number');
    $this->postJson('/api/payments/verify', ['order_number' => $number, 'razorpay_order_id' => 'order_123', 'razorpay_payment_id' => 'pay_123', 'razorpay_signature' => hash_hmac('sha256', 'order_123|pay_123', 'secret')])->assertStatus(422);
    expect($this->product->fresh()->in_stock)->toBe(3);
    $this->travel(61)->minutes();
    $this->artisan('mobile:expire-orders')->assertSuccessful();
    $this->artisan('mobile:expire-orders')->assertSuccessful();
    expect($this->product->fresh()->in_stock)->toBe(4);
    expect(Order::first()->order_status)->toBe('cancelled');
});

test('admin order screens render and staff can approve and finish a return', function () {
    fakeMobileGateway($this->entity);
    $number = $this->postJson('/api/checkout', $this->checkout)->assertOk()->json('data.order_number');
    $order = Order::first();
    $order->update(['order_status' => 'delivered', 'payment_status' => 'paid']);
    $this->postJson("/api/orders/$number/requests", ['type' => 'return', 'reason' => 'Wrong size'])->assertOk();
    $admin = Admin::create(['name' => 'Staff', 'username' => 'staff', 'password' => 'test-password', 'email' => 'staff@example.com']);
    $this->actingAs($admin, 'admin')->withSession(['admin_theme' => 'veena-new']);
    $this->get('/admin/orders')->assertOk()->assertSee($number);
    $this->get('/admin/orders/'.$order->id)->assertOk()->assertSee('Billing');
    $this->get('/admin/mobile')->assertOk()->assertSee('Wrong size');
    foreach (['approved', 'completed'] as $status) {
        $this->post('/admin/mobile/requests/1',['status' => $status, 'response' => 'OK'])->assertSessionHas('success');
    }
    expect($order->fresh()->order_status)->toBe('returned');
    expect($this->product->fresh()->in_stock)->toBe(4);
});
