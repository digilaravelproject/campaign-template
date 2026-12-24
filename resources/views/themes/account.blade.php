@extends($storefront['layout'])
@section('title', 'My Account — '.$storefront['name'])
@push('head')
@include('themes.partials.commerce-styles')
<style>
    .tr-account-shell{display:grid;grid-template-columns:260px 1fr;gap:1.5rem;align-items:start}
    .tr-sidebar{background:#fff;border:1px solid var(--tr-border);border-radius:16px;padding:1.25rem;box-shadow:0 15px 45px rgba(0,0,0,.04);position:sticky;top:24px}
    .tr-sidebar-user{display:flex;align-items:center;gap:.85rem;padding-bottom:1.1rem;margin-bottom:1rem;border-bottom:1px solid var(--tr-border)}
    .tr-avatar{width:46px;height:46px;border-radius:50%;background:var(--tr-accent);color:#fff;display:grid;place-items:center;font-weight:700;font-size:1.1rem;flex-shrink:0}
    .tr-sidebar-nav{display:grid;gap:.35rem}
    .tr-nav-btn{display:flex;align-items:center;gap:.7rem;width:100%;text-align:left;padding:.8rem 1rem;border-radius:10px;border:0;background:transparent;color:#333;font:inherit;font-weight:600;cursor:pointer;transition:all .18s ease;text-decoration:none}
    .tr-nav-btn:hover{background:var(--tr-soft);color:var(--tr-accent)}
    .tr-nav-btn.is-active{background:var(--tr-accent);color:#fff}
    .tr-nav-btn--danger{color:#b91c1c;margin-top:.5rem;border-top:1px solid var(--tr-border);padding-top:.95rem;border-radius:0 0 10px 10px}
    .tr-nav-btn--danger:hover{background:#fef2f2;color:#991b1b}
    .tr-panel{display:none}
    .tr-panel.is-active{display:block}
    .tr-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem;margin:1.25rem 0 1.6rem}
    .tr-stat-box{background:var(--tr-soft);border:1px solid var(--tr-border);border-radius:12px;padding:1.1rem 1.2rem}
    .tr-stat-label{font-size:.75rem;text-transform:uppercase;letter-spacing:.06em;color:var(--tr-muted);margin-bottom:.35rem}
    .tr-stat-value{font-size:1.4rem;font-weight:700;color:#111}
    .tr-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem;margin-top:1rem}
    .tr-field{display:grid;gap:.4rem}
    .tr-field--full{grid-column:1/-1}
    .tr-field label{font-size:.82rem;font-weight:600;color:#374151}
    .tr-field input{width:100%;padding:.78rem .95rem;border:1px solid var(--tr-border);border-radius:8px;font:inherit;background:#fff;box-sizing:border-box}
    .tr-field input:focus{outline:none;border-color:var(--tr-accent)}
    .tr-alert{padding:1rem 1.2rem;border-radius:12px;margin-bottom:1.25rem;font-weight:500}
    .tr-alert--success{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534}
    .tr-alert--error{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
    @media(max-width:860px){
        .tr-account-shell{grid-template-columns:1fr}
        .tr-sidebar{position:static}
        .tr-stats,.tr-form-grid{grid-template-columns:1fr}
    }
</style>
@endpush
@section('content')
@php
    $initialTab = $errors->any() ? 'profile' : ($activeTab ?? 'dashboard');
    $addr = is_array($customer->default_shipping_address) ? $customer->default_shipping_address : [];
    $initials = collect(explode(' ', trim((string) $customer->name)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
        ->implode('') ?: 'U';
@endphp
<section class="theme-result" data-theme="{{ $storefront['slug'] }}">
    <div class="tr-shell">
        <div class="tr-page-head">
            <div>
                <h1>My Account</h1>
                <p class="tr-muted">{{ $storefront['name'] }} &middot; Welcome back, {{ $customer->name }}</p>
            </div>
            <a class="tr-button tr-button--outline" href="{{ route($storefront['collections_route']) }}">Continue Shopping</a>
        </div>

        @if(session('status'))
            <div class="tr-alert tr-alert--success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="tr-alert tr-alert--error">
                <strong>Please fix the following:</strong>
                <ul style="margin:.45rem 0 0 1.1rem;padding:0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="tr-account-shell">
            {{-- Sidebar --}}
            <aside class="tr-sidebar" aria-label="Account navigation">
                <div class="tr-sidebar-user">
                    <div class="tr-avatar">{{ $initials }}</div>
                    <div style="min-width:0">
                        <div style="font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $customer->name }}</div>
                        <div class="tr-muted" style="font-size:.82rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $customer->email }}</div>
                    </div>
                </div>

                <nav class="tr-sidebar-nav">
                    <button type="button" class="tr-nav-btn {{ $initialTab === 'dashboard' ? 'is-active' : '' }}" data-tab-trigger="dashboard">
                        <span>Dashboard</span>
                    </button>
                    <button type="button" class="tr-nav-btn {{ $initialTab === 'orders' ? 'is-active' : '' }}" data-tab-trigger="orders">
                        <span>Orders ({{ $orders->count() }})</span>
                    </button>
                    <button type="button" class="tr-nav-btn {{ $initialTab === 'profile' ? 'is-active' : '' }}" data-tab-trigger="profile">
                        <span>My Profile</span>
                    </button>
                    <form method="post" action="{{ route($storefront['logout_route']) }}" style="margin:0">
                        @csrf
                        <button class="tr-nav-btn tr-nav-btn--danger" type="submit">Sign out</button>
                    </form>
                </nav>
            </aside>

            {{-- Main Content Panels --}}
            <div>
                {{-- Dashboard Panel --}}
                <section class="tr-card tr-panel {{ $initialTab === 'dashboard' ? 'is-active' : '' }}" data-tab-panel="dashboard">
                    <h2 style="margin-top:0">Account Dashboard</h2>
                    <p class="tr-muted">Hello <strong>{{ $customer->name }}</strong>, from your {{ $storefront['name'] }} dashboard you can view your recent orders and manage your profile details.</p>

                    <div class="tr-stats">
                        <div class="tr-stat-box">
                            <div class="tr-stat-label">Total Orders</div>
                            <div class="tr-stat-value">{{ $orders->count() }}</div>
                        </div>
                        <div class="tr-stat-box">
                            <div class="tr-stat-label">Member Since</div>
                            <div class="tr-stat-value">{{ $customer->created_at?->format('M Y') ?? '—' }}</div>
                        </div>
                        <div class="tr-stat-box">
                            <div class="tr-stat-label">Store Theme</div>
                            <div class="tr-stat-value" style="font-size:1.1rem">{{ $storefront['name'] }}</div>
                        </div>
                    </div>

                    <div class="tr-summary" style="margin:0">
                        <div class="tr-row"><span class="tr-muted">Full Name</span><strong>{{ $customer->name }}</strong></div>
                        <div class="tr-row"><span class="tr-muted">Email</span><strong>{{ $customer->email }}</strong></div>
                        <div class="tr-row"><span class="tr-muted">Phone</span><strong>{{ $customer->phone ?: 'Not added' }}</strong></div>
                        <div class="tr-row"><span class="tr-muted">Shipping City</span><strong>{{ $addr['city'] ?? 'Not added' }}</strong></div>
                    </div>

                    <div style="margin-top:1.4rem;display:flex;gap:.75rem;flex-wrap:wrap">
                        <button type="button" class="tr-button" data-tab-trigger="profile">Edit My Profile</button>
                        <button type="button" class="tr-button tr-button--outline" data-tab-trigger="orders">View Orders</button>
                    </div>
                </section>

                {{-- Orders Panel --}}
                <section class="tr-card tr-panel {{ $initialTab === 'orders' ? 'is-active' : '' }}" data-tab-panel="orders">
                    <h2 style="margin-top:0">Order History</h2>
                    @if($orders->isEmpty())
                        <p class="tr-muted">You have not placed an order in this store yet.</p>
                        <a class="tr-button" href="{{ route($storefront['collections_route']) }}">Browse Products</a>
                    @else
                        <div class="tr-table-wrap">
                            <table class="tr-table">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Date</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td><strong>{{ $order->order_number }}</strong></td>
                                            <td>{{ $order->created_at->format('d M Y') }}</td>
                                            <td><span class="tr-status">{{ $order->payment_status }}</span></td>
                                            <td><span class="tr-status">{{ $order->order_status }}</span></td>
                                            <td>{{ $order->items_count }}</td>
                                            <td>&#8377;{{ number_format($order->total_amount, 2) }}</td>
                                            <td><a href="{{ route('checkout.invoice', $order->order_number) }}">Invoice</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                {{-- My Profile Panel --}}
                <section class="tr-card tr-panel {{ $initialTab === 'profile' ? 'is-active' : '' }}" data-tab-panel="profile">
                    <h2 style="margin-top:0">My Profile</h2>
                    <p class="tr-muted">Update your personal information, shipping address, or password.</p>

                    <form method="post" action="{{ route($storefront['profile_update_route']) }}">
                        @csrf
                        <div class="tr-form-grid">
                            <div class="tr-field">
                                <label for="acc_name">Full Name *</label>
                                <input id="acc_name" type="text" name="name" value="{{ old('name', $customer->name) }}" required>
                            </div>
                            <div class="tr-field">
                                <label for="acc_email">Email Address *</label>
                                <input id="acc_email" type="email" name="email" value="{{ old('email', $customer->email) }}" required>
                            </div>
                            <div class="tr-field">
                                <label for="acc_phone">Phone Number</label>
                                <input id="acc_phone" type="text" name="phone" value="{{ old('phone', $customer->phone) }}" placeholder="e.g. 9876543210">
                            </div>
                            <div class="tr-field">
                                <label for="acc_address">Street Address</label>
                                <input id="acc_address" type="text" name="address_line_1" value="{{ old('address_line_1', $addr['address_line_1'] ?? '') }}" placeholder="House / Street / Area">
                            </div>
                            <div class="tr-field">
                                <label for="acc_city">City</label>
                                <input id="acc_city" type="text" name="city" value="{{ old('city', $addr['city'] ?? '') }}">
                            </div>
                            <div class="tr-field">
                                <label for="acc_state">State</label>
                                <input id="acc_state" type="text" name="state" value="{{ old('state', $addr['state'] ?? '') }}">
                            </div>
                            <div class="tr-field">
                                <label for="acc_postal">Postal Code</label>
                                <input id="acc_postal" type="text" name="postal_code" value="{{ old('postal_code', $addr['postal_code'] ?? '') }}">
                            </div>
                            <div class="tr-field">
                                <label for="acc_password">New Password (leave blank to keep current)</label>
                                <input id="acc_password" type="password" name="password" minlength="6" autocomplete="new-password">
                            </div>
                            <div class="tr-field">
                                <label for="acc_password_confirm">Confirm New Password</label>
                                <input id="acc_password_confirm" type="password" name="password_confirmation" minlength="6" autocomplete="new-password">
                            </div>
                        </div>

                        <div style="margin-top:1.5rem">
                            <button type="submit" class="tr-button" style="cursor:pointer">Save Profile Changes</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const triggers = document.querySelectorAll('[data-tab-trigger]');
    const panels = document.querySelectorAll('[data-tab-panel]');
    function activateTab(tab) {
        triggers.forEach(function (el) {
            if (el.closest('.tr-sidebar-nav')) {
                el.classList.toggle('is-active', el.getAttribute('data-tab-trigger') === tab);
            }
        });
        panels.forEach(function (panel) {
            panel.classList.toggle('is-active', panel.getAttribute('data-tab-panel') === tab);
        });
        const url = new URL(window.location.href);
        url.searchParams.set('tab', tab);
        window.history.replaceState({}, '', url);
    }
    triggers.forEach(function (el) {
        el.addEventListener('click', function () {
            activateTab(el.getAttribute('data-tab-trigger'));
        });
    });
});
</script>
@endsection
