@extends('layouts.admin')

@section('content')
    @php
        $addr = is_array($user->default_shipping_address) ? $user->default_shipping_address : [];
    @endphp
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-muted hover:text-plum">
                &larr; Back to Users
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.users.edit', $user) }}"
                   class="px-4 py-2 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold">
                    Edit User
                </a>
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                      onsubmit="return confirm('Delete user {{ addslashes($user->name) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold hover:bg-rose-600 hover:text-white cursor-pointer">
                        Delete User
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-bold text-ink">Customer Info</h2>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-plum-soft text-plum border border-plum/20">
                        {{ $user->theme_slug }}
                    </span>
                </div>
                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="text-ink-muted">Name</dt>
                        <dd class="font-semibold text-ink mt-0.5">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-ink-muted">Email</dt>
                        <dd class="font-semibold text-ink mt-0.5">{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-ink-muted">Phone</dt>
                        <dd class="font-semibold text-ink mt-0.5">{{ $user->phone ?: 'Not provided' }}</dd>
                    </div>
                    <div>
                        <dt class="text-ink-muted">Default Shipping Address</dt>
                        <dd class="font-medium text-ink mt-0.5">
                            @if (!empty($addr))
                                {{ implode(', ', array_filter([
                                    $addr['address_line_1'] ?? null,
                                    $addr['city'] ?? null,
                                    $addr['state'] ?? null,
                                    $addr['postal_code'] ?? null,
                                    $addr['country'] ?? null,
                                ])) }}
                            @else
                                Not provided
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-ink-muted">Registered On</dt>
                        <dd class="font-semibold text-ink mt-0.5">{{ $user->created_at?->format('d M Y, h:i A') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
                    <h2 class="font-serif text-lg font-bold text-ink">Recent Orders ({{ $user->orders_count }})</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Order ID</th>
                                <th class="px-4 py-3 font-semibold">Date</th>
                                <th class="px-4 py-3 font-semibold">Items</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Total</th>
                                <th class="px-4 py-3 font-semibold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle">
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs font-semibold text-ink">{{ $order->order_number }}</td>
                                    <td class="px-4 py-3 text-xs text-ink-muted">{{ $order->created_at?->format('d M Y') }}</td>
                                    <td class="px-4 py-3 text-xs text-ink">{{ $order->items_count }}</td>
                                    <td class="px-4 py-3 text-xs capitalize">{{ $order->order_status }}</td>
                                    <td class="px-4 py-3 text-xs font-bold text-ink">&#8377;{{ number_format((float) $order->total_amount, 2) }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-plum hover:underline">View Order</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-xs text-ink-muted">No orders placed by this user yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
