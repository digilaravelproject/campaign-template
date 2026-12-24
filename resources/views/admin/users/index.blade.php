@extends('layouts.admin')

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
        <div class="px-6 py-4 border-b border-border-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 flex-wrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gold-soft text-amber-900 border border-gold/30 tabular-nums">
                    Showing {{ $users->total() }} {{ $users->total() === 1 ? 'user' : 'users' }}
                </span>
                @if (!empty($activeTheme))
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-plum-soft text-plum border border-plum/20">
                        Theme: {{ $activeTheme }}
                    </span>
                @endif
            </div>

            <form method="GET" class="flex items-center gap-2 w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, phone..."
                       class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-xs text-ink placeholder:text-ink-muted focus:border-plum focus:outline-none">
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer shrink-0">
                    Search
                </button>
                @if (request('search'))
                    <a href="{{ route('admin.users.index') }}" class="text-xs text-ink-muted hover:text-ink shrink-0">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Joined</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Theme</th>
                        <th class="px-4 py-3 font-semibold">Orders</th>
                        <th class="px-4 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($users as $user)
                        <tr class="hover:bg-canvas/40 transition-colors">
                            <td class="px-4 py-3.5 text-xs text-ink-muted whitespace-nowrap">
                                {{ $user->created_at?->format('d M, Y') }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-plum whitespace-nowrap">
                                <a href="{{ route('admin.users.show', $user) }}" class="hover:underline">
                                    {{ $user->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-ink whitespace-nowrap">
                                {{ $user->email }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-ink-muted whitespace-nowrap">
                                {{ $user->phone ?: '—' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border bg-plum-soft text-plum border-plum/20">
                                    {{ $user->theme_slug }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-ink tabular-nums whitespace-nowrap">
                                {{ $user->orders_count }}
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                       title="View User" aria-label="View User"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-border-subtle bg-canvas text-ink hover:border-plum hover:text-plum transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       title="Edit User" aria-label="Edit User"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-plum-soft text-plum border border-plum/25 hover:bg-plum hover:text-white transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                          onsubmit="return confirm('Delete user {{ addslashes($user->name) }}? This action cannot be undone.');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete User" aria-label="Delete User"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-600 hover:text-white transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-ink-muted">
                                No users found for this theme.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-border-subtle">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
