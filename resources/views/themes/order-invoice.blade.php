@extends($storefront['layout'])
@section('title', $pageTitle)
@push('head') @include('themes.partials.commerce-styles') @endpush
@section('content')
<section class="theme-result" data-theme="{{ $storefront['slug'] }}"><div class="tr-shell"><div class="tr-print"><button class="tr-button" onclick="window.print()">Print invoice</button></div><div class="tr-card">
    <div class="tr-page-head"><div><h1>Invoice</h1><p class="tr-muted">{{ $storefront['name'] }} · {{ $order->order_number }}</p></div><div><strong>{{ $order->created_at->format('d M Y') }}</strong><br><span class="tr-status">{{ $order->payment_status }}</span></div></div>
    <div class="tr-account-grid" style="margin-bottom:2rem"><div class="tr-detail"><strong>Bill to</strong><br>{{ $order->customer_name }}<br>{{ $order->customer_email }}<br>{{ $order->customer_phone }}</div><div class="tr-detail"><strong>Ship to</strong><br>{{ data_get($order->shipping_address,'address') }}<br>{{ data_get($order->shipping_address,'city') }}, {{ data_get($order->shipping_address,'state') }} {{ data_get($order->shipping_address,'zip') }}</div></div>
    <div class="tr-table-wrap"><table class="tr-table"><thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead><tbody>@foreach($order->items as $item)<tr><td>{{ $item->product_name }} @if($item->sku)<small>({{ $item->sku }})</small>@endif</td><td>{{ $item->quantity }}</td><td>₹{{ number_format($item->unit_price,2) }}</td><td>₹{{ number_format($item->total_price,2) }}</td></tr>@endforeach</tbody></table></div>
    <div class="tr-summary" style="max-width:380px;margin-left:auto"><div class="tr-row"><span>Subtotal</span><strong>₹{{ number_format($order->subtotal,2) }}</strong></div>@if($order->discount_amount>0)<div class="tr-row"><span>Discount</span><strong>-₹{{ number_format($order->discount_amount,2) }}</strong></div>@endif<div class="tr-row"><span>Shipping</span><strong>₹{{ number_format($order->shipping_charge,2) }}</strong></div><div class="tr-row" style="font-size:1.2rem;border-top:1px solid var(--tr-border);padding-top:.7rem"><span>Total</span><strong>₹{{ number_format($order->total_amount,2) }}</strong></div></div>
    <div class="tr-actions"><a class="tr-button tr-button--outline" href="{{ route($storefront['home_route']) }}">Continue shopping</a></div>
</div></div></section>
@endsection
