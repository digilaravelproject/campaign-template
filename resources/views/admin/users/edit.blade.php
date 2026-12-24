@extends('layouts.admin')

@section('content')
    @php
        $addr = is_array($user->default_shipping_address) ? $user->default_shipping_address : [];
    @endphp
    <div class="max-w-3xl space-y-6">
        <a href="{{ route('admin.users.show', $user) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-muted hover:text-plum">
            &larr; Back to User Details
        </a>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-border-subtle">
                <div>
                    <h2 class="font-serif text-xl font-bold text-ink">Edit User</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Theme: <strong>{{ $user->theme_slug }}</strong></p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">New Password (optional)</label>
                        <input type="password" name="password" minlength="6" autocomplete="new-password" placeholder="Leave blank to keep current"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-ink mb-1">Street Address</label>
                        <input type="text" name="address_line_1" value="{{ old('address_line_1', $addr['address_line_1'] ?? '') }}"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">City</label>
                        <input type="text" name="city" value="{{ old('city', $addr['city'] ?? '') }}"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">State</label>
                        <input type="text" name="state" value="{{ old('state', $addr['state'] ?? '') }}"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Postal Code</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code', $addr['postal_code'] ?? '') }}"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer">
                        Save Changes
                    </button>
                    <a href="{{ route('admin.users.show', $user) }}" class="px-4 py-2.5 rounded-xl border border-border-subtle text-xs font-semibold text-ink-muted hover:text-ink">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
