<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MotoStock</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-blue-900 text-white min-h-screen">

        <div class="p-6 border-b border-white-700">

            <h1 class="text-2xl font-bold">
                MotoStock
            </h1>

            <p class="text-slate-200 text-sm">
                Sistem Persediaan Sparepart
            </p>

        </div>

        <nav class="mt-4">

            {{-- DASHBOARD --}}
            <a href="{{ route('dashboard') }}"
            class="block px-6 py-3 hover:bg-blue-700 transition">
                Dashboard
            </a>

            {{-- PENGELOLAAN BARANG --}}
            <div class="mt-6 px-6">
                <p class="text-xs uppercase tracking-wider text-blue-200 font-semibold">
                    Pengelolaan Barang
                </p>
            </div>

            <a href="{{ route('products.index') }}"
            class="block px-10 py-3 hover:bg-blue-700 transition">
                Daftar Barang
            </a>

            <a href="{{ route('stock-ins.index') }}"
            class="block px-10 py-3 hover:bg-blue-700 transition">
                Barang Masuk
            </a>

            <a href="{{ route('stock-outs.index') }}"
            class="block px-10 py-3 hover:bg-blue-700 transition">
                Barang Keluar
            </a>


            {{-- MASTER DATA (ADMIN ONLY) --}}
            @if(Auth::user()->role == 'admin')

                <div class="mt-6 px-6">
                    <p class="text-xs uppercase tracking-wider text-blue-200 font-semibold">
                        Master Data
                    </p>
                </div>

                <a href="{{ route('categories.index') }}"
                class="block px-10 py-3 hover:bg-blue-700 transition">
                    Kategori Barang
                </a>

                <a href="{{ route('users.index') }}"
                class="block px-10 py-3 hover:bg-blue-700 transition">
                    Manajemen User
                </a>

            @endif


            {{-- LAPORAN --}}
            <div class="mt-6 px-6">
                <p class="text-xs uppercase tracking-wider text-blue-200 font-semibold">
                    Laporan
                </p>
            </div>

            <a href="{{ route('reports.stock-in') }}"
            class="block px-10 py-3 hover:bg-blue-700 transition">
                Laporan Barang Masuk
            </a>

            <a href="{{ route('reports.stock-out') }}"
            class="block px-10 py-3 hover:bg-blue-700 transition">
                Laporan Barang Keluar
            </a>


            {{-- SISTEM (ADMIN ONLY) --}}
            @if(Auth::user()->role == 'admin')

                <div class="mt-6 px-6">
                    <p class="text-xs uppercase tracking-wider text-blue-200 font-semibold">
                        Sistem
                    </p>
                </div>

                <a href="{{ route('activity-logs.index') }}"
                class="block px-10 py-3 hover:bg-blue-700 transition">
                    Activity Log
                </a>

            @endif


            {{-- AKUN --}}
            <div class="mt-6 px-6">
                <p class="text-xs uppercase tracking-wider text-blue-200 font-semibold">
                    Akun
                </p>
            </div>

            <a href="{{ route('profile.edit') }}"
            class="block px-10 py-3 hover:bg-blue-700 transition">
                Edit Profil
            </a>

        </nav>
    </aside>

    <!-- CONTENT -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <header class="bg-white shadow">

            <div class="px-6 py-4 flex justify-between items-center">

                <div>

                    <h2 class="text-xl font-bold">
                        {{ $header ?? 'Dashboard' }}
                    </h2>

                </div>

                <div class="flex items-center gap-4">

                    <span>
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST"
                          action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <main class="p-6 overflow-y-auto">

            {{ $slot }}

        </main>

    </div>

</div>

</body>
</html>