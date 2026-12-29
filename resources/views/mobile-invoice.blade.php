<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font:11px "DejaVu Sans";color:#273347}h1{color:#673952}table{width:100%;border-collapse:collapse;margin:22px 0}td,th{padding:9px;border-bottom:1px solid #ddd;text-align:right}th{background:#f4edf1}td:first-child,th:first-child{text-align:left}p{text-align:right}
</style></head><body>
<h1>{{ \App\Models\Setting::getValue('site_name',config('app.name')) }} / Invoice</h1>
<b>{{ $order->order_number }}</b> &nbsp; {{ $order->created_at->format('d M Y') }} &nbsp; {{ strtoupper($order->payment_status) }}
@php($billing=$order->checkout_data['billing_address']??$order->shipping_address)
<h3>Bill to</h3>
{{ trim(($billing['firstname']??'').' '.($billing['lastname']??'')) ?: $order->customer_name }}<br>
{{ implode(', ',array_filter([$billing['address']??null,$billing['apartment']??null,$billing['city']??null,$billing['state']??null,$billing['zip']??null,$billing['country']??null])) }}<br>
{{ $order->customer_email }} &nbsp; {{ $order->customer_phone }}
<table><thead><tr><th>Product</th><th>Qty</th><th>Unit (INR)</th><th>Total (INR)</th></tr></thead><tbody>
@foreach($order->items as $item)
<tr><td>{{ $item->product_name }} {{ $item->variant_details['name']??'' }}<br>{{ $item->sku }}</td><td>{{ $item->quantity }}</td><td>{{ $item->unit_price }}</td><td>{{ $item->total_price }}</td></tr>
@endforeach
</tbody></table>
<p>Subtotal &nbsp; {{ $order->subtotal }}<br>Discount &nbsp; −{{ $order->discount_amount }}<br>Shipping &nbsp; {{ $order->shipping_charge }}</p>
<p><b>Total INR {{ $order->total_amount }}</b></p></body></html>
