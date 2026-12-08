<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CargoTrace') }} — Sign In</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS & Alpine.js CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="font-sans antialiased bg-slate-100 text-slate-800">
        <div class="min-h-screen flex flex-col lg:flex-row">

            <!-- Left Panel: Dark Navy Logistics Theme -->
            <div class="hidden lg:flex lg:w-1/2 bg-[#0f172a] text-white p-12 flex-col justify-between relative overflow-hidden">
                <!-- Ambient Glow Decorations -->
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl pointer-events-none"></div>

                <!-- Brand Logo -->
                <div class="relative z-10 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-600/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight">Cargo<span class="text-blue-400">Trace</span></span>
                </div>

                <!-- Center Hero Content -->
                <div class="relative z-10 max-w-md space-y-6">
                    <span class="inline-block px-3 py-1 text-xs font-semibold tracking-wider uppercase rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20">
                        Global Supply Chain Visibility
                    </span>
                    <h1 class="text-4xl font-bold leading-tight">
                        Track Every Cargo Movement in <span class="text-blue-400">Real-Time</span>.
                    </h1>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Unified shipment visibility management platform featuring automated delay detection, global port route tracking, and logistics exception management.
                    </p>

                    <!-- Feature Highlights -->
                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-800">
                        <div>
                            <div class="text-xl font-bold text-white">Live Map</div>
                            <div class="text-xs text-slate-400">Global Port Route Tracking</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-blue-400">Auto-Alert</div>
                            <div class="text-xs text-slate-400">Delay &amp; Exception Detection</div>
                        </div>
                    </div>
                </div>

                <!-- Left Footer -->
                <div class="relative z-10 text-xs text-slate-500">
                    &copy; {{ date('Y') }} CargoTrace Logistics Platform. All rights reserved.
                </div>
            </div>

            <!-- Right Panel: Login Form -->
            <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-12 bg-slate-100">
                <!-- Mobile Logo -->
                <div class="lg:hidden flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-slate-900">Cargo<span class="text-blue-600">Trace</span></span>
                </div>

                <!-- Form Card -->
                <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg border border-slate-200/80">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-slate-900">Welcome Back</h2>
                        <p class="text-sm text-slate-500 mt-1">Sign in to your CargoTrace account to access the dashboard.</p>
                    </div>

                    {{ $slot }}
                </div>
            </div>

        </div>
    </body>
</html>