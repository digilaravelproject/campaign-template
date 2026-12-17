@extends('minimal.layout')

@section('title', 'My Account — Voltix - Minimal')

@section('content')
    <section class="minimal-auth-section color-scheme-1">
        <div class="container">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1.6rem;margin-bottom:3.6rem;">
                <div>
                    <h1 class="h1" style="margin:0 0 0.6rem;">MY ACCOUNT</h1>
                    <p class="small-text" style="color:#5c6066;margin:0;">Manage your Minimal profile, saved address, and orders.</p>
                </div>
                @if ($customer)
                    <form method="post" action="{{ route('minimal.logout') }}">
                        @csrf
                        <button type="submit" class="btn_a btn--secondary">LOG OUT</button>
                    </form>
                @else
                    <a href="{{ route('minimal.login') }}" class="btn_a">SIGN IN</a>
                @endif
            </div>

            @if (session('status'))
                <div style="padding:1.2rem 1.8rem;background:#e8f5eb;border:1px solid #28af3d;border-radius:6px;margin-bottom:2.8rem;font-size:1.4rem;color:#145a22;">{{ session('status') }}</div>
            @endif

            @if (!$customer)
                <div class="minimal-account-panel" style="text-align:center;padding:5rem 3rem;">
                    <h2 class="h3" style="margin-bottom:1rem;">You are not signed in</h2>
                    <p style="color:#5c6066;margin-bottom:2.4rem;">Sign in or register to view your customer profile and order history.</p>
                    <div style="display:flex;justify-content:center;gap:1.2rem;flex-wrap:wrap;">
                        <a href="{{ route('minimal.login') }}" class="btn_a">SIGN IN</a>
                        <a href="{{ route('minimal.register') }}" class="btn_a btn--secondary">CREATE ACCOUNT</a>
                    </div>
                </div>
            @else
                <div class="minimal-account-grid">
                    <div class="minimal-account-panel">
                        <h2 class="h4" style="margin-bottom:1.6rem;">Account Details</h2>
                        <p style="font-size:1.5rem;font-weight:700;margin-bottom:0.4rem;">{{ $customer['name'] }}</p>
                        <p style="font-size:1.35rem;color:#5c6066;margin-bottom:1.4rem;">{{ $customer['email'] }}</p>
                        <p style="font-size:1.3rem;color:#26292c;margin-bottom:0.4rem;"><strong>Default Address:</strong></p>
                        <p style="font-size:1.35rem;color:#5c6066;margin-bottom:1.4rem;">{{ $customer['address'] }}</p>
                        <p style="font-size:1.25rem;color:#61676d;">Member since {{ $customer['joined'] }}</p>
                    </div>

                    <div class="minimal-account-panel">
                        <h2 class="h4" style="margin-bottom:1.2rem;">Order History</h2>
                        <table class="minimal-orders-table" data-account-orders-table>
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody data-account-orders-body>
                                <tr>
                                    <td>#MN-1042</td>
                                    <td>Oct 12, 2026</td>
                                    <td>Fulfilled</td>
                                    <td>$245.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
