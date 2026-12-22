@extends($storefront['layout'])
@section('title', $pageTitle)
@push('head') @include('themes.partials.commerce-styles') @endpush
@section('content')
<section class="theme-result" data-theme="{{ $storefront['slug'] }}"><div class="tr-shell"><div class="tr-card tr-card--center">
    <div class="tr-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="m5 13 4 4L19 7"/></svg></div>
    <h1 class="tr-title">Order confirmed</h1><p class="tr-muted">Thank you for shopping with {{ $storefront['name'] }}. Your order <strong>{{ $order->order_number }}</strong> has been placed.</p>
    <div class="tr-summary"><div class="tr-row"><span>Payment</span><strong style="text-transform:capitalize">{{ $order->payment_status }}</strong></div><div class="tr-row"><span>Method</span><strong>{{ $order->is_cod ? 'Cash on Delivery' : 'Razorpay' }}</strong></div><div class="tr-row"><span>Total</span><strong>₹{{ number_format($order->total_amount,2) }}</strong></div></div>
    <div class="tr-actions"><a class="tr-button" href="{{ route('checkout.invoice', $order->order_number) }}">View invoice</a>@auth<a class="tr-button tr-button--outline" href="{{ route($storefront['account_route']) }}">My account</a>@endauth<a class="tr-button tr-button--outline" href="{{ route($storefront['home_route']) }}">Continue shopping</a></div>
</div></div></section>
@endsection
