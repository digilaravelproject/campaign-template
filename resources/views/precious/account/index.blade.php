@extends('precious.layout')

@section('title', 'My Account — Adorn Precious')

@section('content')
    <section class="pr-section pr-account-sec">
        <div class="pr-container">
            <div class="pr-account-header">
                <div>
                    <h1 class="pr-page-title">Account</h1>
                    <p class="pr-page-subtitle">Welcome back, {{ $user['name'] }} ({{ $user['email'] }})</p>
                </div>
                <form method="post" action="{{ route('precious.logout') }}">
                    @csrf
                    <button type="submit" class="pr-btn pr-btn-outline-dark pr-btn-sm">Log Out</button>
                </form>
            </div>

            @if(session('status'))
                <div class="pr-auth-alert is-success" style="max-width: 600px; margin-bottom: 2.5rem;">{{ session('status') }}</div>
            @endif

            <div class="pr-account-grid">
                <div class="pr-account-orders">
                    <h2>Order History</h2>
                    @if(empty($orders))
                        <p>You haven’t placed any orders yet.</p>
                    @else
                        <div class="pr-orders-table-wrap">
                            <table class="pr-orders-table">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Date</th>
                                        <th>Payment</th>
                                        <th>Fulfillment</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td><strong>{{ $order['number'] }}</strong></td>
                                            <td>{{ $order['date'] }}</td>
                                            <td>{{ $order['payment_status'] }}</td>
                                            <td>{{ $order['fulfillment_status'] }}</td>
                                            <td data-price-usd="{{ $order['total'] }}">${{ number_format($order['total'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="pr-account-details">
                    <h2>Account Details</h2>
                    <p><strong>{{ $user['name'] }}</strong></p>
                    <p>{{ $user['email'] }}</p>
                    <p>{{ $user['address'] }}</p>
                    <a href="{{ route('precious.collection', 'all') }}" class="pr-btn pr-btn-primary pr-btn-sm" style="margin-top: 1.5rem;">Continue Shopping</a>
                </div>
            </div>
        </div>
    </section>
@endsection
