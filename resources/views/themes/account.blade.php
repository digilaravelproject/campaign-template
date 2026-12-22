@extends($storefront['layout'])
@section('title', 'My Account — '.$storefront['name'])
@push('head') @include('themes.partials.commerce-styles') @endpush
@section('content')
<section class="theme-result" data-theme="{{ $storefront['slug'] }}"><div class="tr-shell">
    <div class="tr-page-head"><div><h1>My account</h1><p class="tr-muted">Welcome back, {{ $customer->name }}.</p></div><form method="post" action="{{ route($storefront['logout_route']) }}">@csrf<button class="tr-button tr-button--outline" type="submit">Sign out</button></form></div>
    @if(session('status'))<div class="tr-card" style="padding:1rem;margin-bottom:1.2rem;color:#166534">{{ session('status') }}</div>@endif
    <div class="tr-account-grid"><aside class="tr-card tr-detail"><h2>Account details</h2><strong>{{ $customer->name }}</strong><br>{{ $customer->email }}<br>@if($customer->mobile ?? null){{ $customer->mobile }}<br>@endif<p class="tr-muted">Member since {{ $customer->created_at?->format('M Y') }}</p><a class="tr-button tr-button--outline" href="{{ route($storefront['collections_route']) }}">Continue shopping</a></aside>
    <section class="tr-card"><h2>Order history</h2>@if($orders->isEmpty())<p class="tr-muted">You have not placed an order in this store yet.</p>@else<div class="tr-table-wrap"><table class="tr-table"><thead><tr><th>Order</th><th>Date</th><th>Payment</th><th>Status</th><th>Items</th><th>Total</th><th></th></tr></thead><tbody>@foreach($orders as $order)<tr><td><strong>{{ $order->order_number }}</strong></td><td>{{ $order->created_at->format('d M Y') }}</td><td><span class="tr-status">{{ $order->payment_status }}</span></td><td><span class="tr-status">{{ $order->order_status }}</span></td><td>{{ $order->items_count }}</td><td>₹{{ number_format($order->total_amount,2) }}</td><td><a href="{{ route('checkout.invoice',$order->order_number) }}">Invoice</a></td></tr>@endforeach</tbody></table></div>@endif</section></div>
</div></section>
@endsection
