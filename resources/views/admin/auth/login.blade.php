<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Sign In — Template Admin</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_icon/favicon.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('admin.partials.theme-styles')
</head>
<body class="admin-body min-h-screen bg-canvas text-ink">
    <div class="min-h-screen flex flex-col lg:flex-row relative overflow-hidden">
        {{-- Left 60% Modern Glassmorphic Command Center Visual --}}
        <div class="hidden lg:flex lg:w-[58%] relative items-center justify-center p-12 overflow-hidden">
            {{-- Atmospheric Glows --}}
            <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-sky-500/20 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-10 right-10 w-80 h-80 rounded-full bg-emerald-400/15 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 w-full max-w-xl space-y-6">
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-surface border border-border-subtle text-xs font-semibold text-sky-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Multi-Theme Commerce Control
                </div>

                <h2 class="text-4xl font-extrabold tracking-tight text-ink leading-tight">
                    Manage every storefront theme from one unified workspace.
                </h2>
                <p class="text-sm text-ink-muted leading-relaxed">
                    Control catalogs, orders, customer accounts, and live theme appearances across Veena New, Hyper, Minimal, and Precious.
                </p>

                {{-- Glassmorphic Preview Cards (Matching Dashboard Aesthetic) --}}
                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="bg-surface border border-border-subtle rounded-2xl p-5 shadow-xl space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-ink-muted uppercase tracking-wider">Storefront Themes</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">4 Active</span>
                        </div>
                        <div class="space-y-2.5 pt-1">
                            <div>
                                <div class="flex justify-between text-xs mb-1"><span class="text-ink font-medium">Veena New</span><span class="text-sky-400 font-semibold">Live</span></div>
                                <div class="h-1.5 rounded-full bg-canvas overflow-hidden"><div class="h-full w-11/12 rounded-full bg-gradient-to-r from-sky-400 to-emerald-400"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs mb-1"><span class="text-ink font-medium">Hyper &amp; Minimal</span><span class="text-emerald-400 font-semibold">Synced</span></div>
                                <div class="h-1.5 rounded-full bg-canvas overflow-hidden"><div class="h-full w-4/5 rounded-full bg-gradient-to-r from-emerald-400 to-sky-400"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs mb-1"><span class="text-ink font-medium">Precious</span><span class="text-amber-300 font-semibold">Ready</span></div>
                                <div class="h-1.5 rounded-full bg-canvas overflow-hidden"><div class="h-full w-3/4 rounded-full bg-gradient-to-r from-amber-300 to-sky-400"></div></div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-surface border border-border-subtle rounded-2xl p-5 shadow-xl flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-ink-muted uppercase tracking-wider">Unified API</span>
                            <span class="text-xs font-bold text-emerald-400">99.9%</span>
                        </div>
                        <div class="my-3 flex items-center justify-center">
                            <svg class="w-24 h-24" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="38" fill="none" stroke="#1e293b" stroke-width="9"/>
                                <circle cx="50" cy="50" r="38" fill="none" stroke="#0ea5e9" stroke-width="9" stroke-dasharray="165 240" stroke-linecap="round" transform="rotate(-90 50 50)"/>
                                <circle cx="50" cy="50" r="38" fill="none" stroke="#4ade80" stroke-width="9" stroke-dasharray="60 240" stroke-dashoffset="-170" stroke-linecap="round" transform="rotate(-90 50 50)"/>
                                <text x="50" y="54" text-anchor="middle" fill="#f1f5f9" font-size="16" font-weight="800">4x</text>
                            </svg>
                        </div>
                        <p class="text-[11px] text-ink-muted text-center">Theme-isolated orders, products &amp; users</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right 42% Admin Auth Panel --}}
        <div class="relative z-10 flex-1 lg:w-[42%] min-h-screen flex items-center justify-center p-5 sm:p-8 lg:bg-canvas/70 lg:backdrop-blur-xl lg:border-l lg:border-border-subtle">
            <div class="w-full max-w-md bg-surface border border-border-subtle rounded-2xl p-6 sm:p-8 shadow-2xl">
                <div class="text-center mb-7">
                    <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-3 mb-4">
                        @include('admin.partials.brand-logo', ['class' => 'w-11 h-11 shadow-md'])
                        <div class="text-left">
                            <p class="text-lg font-extrabold tracking-tight text-ink leading-none">Template Admin</p>
                            <p class="text-[10px] uppercase tracking-[0.2em] text-gold-ink font-semibold mt-1">Storefront Control</p>
                        </div>
                    </a>
                    <h1 class="text-2xl font-bold tracking-tight text-ink">Admin Sign In</h1>
                    <p class="text-sm text-ink-muted mt-1">Sign in with your username or email and password</p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-900">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-900">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-900">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                            Username or Email
                        </label>
                        <input id="username" type="text" name="username" value="{{ old('username') }}"
                               placeholder="admin@template.local" required autofocus
                               class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                            Password
                        </label>
                        <input id="password" type="password" name="password" placeholder="Enter your password" required
                               class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-ink-muted cursor-pointer">
                        <input type="checkbox" name="remember" class="tsb-raw-checkbox w-4 h-4 rounded-xs border-border-subtle text-plum focus:ring-plum">
                        <span>Keep me signed in</span>
                    </label>

                    <button type="submit"
                            class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-3 px-4 transition-colors cursor-pointer shadow-lg shadow-sky-500/20">
                        Sign In to Dashboard
                    </button>
                </form>

                <p class="text-center text-xs text-ink-muted mt-6">
                    <a href="{{ url('/') }}" class="hover:text-plum transition-colors">&larr; Return to Storefront</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
