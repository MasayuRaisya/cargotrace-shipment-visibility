@php
    $unreadCount = \App\Models\Notification::where('user_id', Auth::id())->where('is_read', false)->count();
    $openExceptions = \App\Models\ShipmentException::where('status', 'OPEN')->count();
@endphp

<!-- Overlay Mobile -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden" style="display: none;"></div>

<!-- Sidebar Utama -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-30 w-64 bg-[#0f172a] text-slate-300 transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col border-r border-slate-800 shrink-0">

    <!-- Brand Logo CargoTrace -->
    <div class="h-16 px-6 flex items-center gap-3 border-b border-slate-800">
        <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white shadow-md shadow-blue-600/30">
            <!-- Ikon Kubus Kargo -->
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
        <a href="{{ route('dashboard') }}" class="text-xl font-bold tracking-tight text-white">
            Cargo<span class="text-blue-400">Trace</span>
        </a>
    </div>

    <!-- Daftar Menu Sidebar -->
    <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto text-sm font-medium">

        <!-- 1. Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-600/20 text-white border-l-4 border-blue-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-blue-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- 2. Shipments -->
        <a href="{{ route('shipments.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('shipments.index') || request()->routeIs('shipments.create') ? 'bg-blue-600/20 text-white border-l-4 border-blue-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('shipments.*') ? 'text-blue-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span>Shipments</span>
        </a>

        <!-- 3. Tracking -->
        <a href="{{ route('shipments.index', ['status' => 'IN_TRANSIT']) }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('shipments.show') || request('status') === 'IN_TRANSIT' ? 'bg-blue-600/20 text-white border-l-4 border-blue-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Tracking</span>
        </a>

        <!-- 4. Exceptions -->
        <a href="{{ route('shipments.index', ['delayed' => 1]) }}"
           class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition {{ request('delayed') ? 'bg-blue-600/20 text-white border-l-4 border-blue-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>Exceptions</span>
            </div>
            @if($openExceptions > 0)
                <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-red-500/20 text-red-400 border border-red-500/30">
                    {{ $openExceptions }}
                </span>
            @endif
        </a>

        <!-- 5. Notifications -->
        <a href="{{ route('notifications.index') }}"
           class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('notifications.*') ? 'bg-blue-600/20 text-white border-l-4 border-blue-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 {{ request()->routeIs('notifications.*') ? 'text-blue-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span>Notifications</span>
            </div>
            @if($unreadCount > 0)
                <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-red-600 text-white">
                    {{ $unreadCount }}
                </span>
            @endif
        </a>

        <!-- 6. Audit Logs / Reports (Khusus Admin) -->
        @if(Auth::user()->role === 'admin')
            <div class="pt-4 pb-1 px-3.5 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Administration
            </div>

            <a href="{{ route('audit-logs.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('audit-logs.*') ? 'bg-blue-600/20 text-white border-l-4 border-blue-500 font-semibold' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('audit-logs.*') ? 'text-blue-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Audit &amp; Reports</span>
            </a>
        @endif
    </nav>

    <!-- Footer Sidebar: Info Akun & Tombol Logout -->
    <div class="p-4 border-t border-slate-800 bg-slate-900/50">
        <div class="flex items-center justify-between">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Log Out" class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>