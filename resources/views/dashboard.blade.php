<x-app-layout>

    <x-slot name="header">
        Dashboard
    </x-slot>

        <div class="mt-6 bg-white rounded-xl shadow p-6">

            <h3 class="font-bold text-xl mb-2">
                Dashboard Overview
            </h3>

            <p class="text-gray-500">
                Ringkasan aktivitas inventaris MotoStock.
            </p>

        </div>

    @if($lowStockItems->count() > 0)

        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">

            <h3 class="font-bold text-red-700 mb-2">
                ⚠️ Peringatan Stok Menipis
            </h3>

            <ul class="list-disc ml-5 text-red-600">

                @foreach($lowStockItems as $item)

                    <li class="flex justify-between items-center py-2">

                        <div>

                            {{ $item->name }}
                            tersisa
                            {{ $item->stock }}
                            unit

                            (Minimum:
                            {{ $item->minimum_stock }})

                        </div>

                        <a
                            href="{{ route('stock-ins.create') }}?product={{ $item->id }}"
                            class="bg-green-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-green-700">

                            Restock

                        </a>

                    </li>

                @endforeach

            </ul>

        </div>

        @endif

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-6">

       <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-gray-500">Total Barang</h3>
            <p class="text-3xl font-bold text-blue-600">
                {{ $totalProducts }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-gray-500">Kategori</h3>
            <p class="text-3xl font-bold text-indigo-600">
                {{ $totalCategories }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-gray-500">Stok Masuk</h3>
            <p class="text-3xl font-bold text-green-600">
                {{ $totalStockIn }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-gray-500">Stok Keluar</h3>
            <p class="text-3xl font-bold text-red-600">
                {{ $totalStockOut }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-gray-500">Transaksi</h3>
            <p class="text-3xl font-bold text-orange-500">
                {{ $totalTransactions }}
            </p>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">

        <div class="lg:col-span-2">

            <div class="bg-white rounded-xl shadow p-6">

                <h3 class="text-xl font-bold mb-4">
                    Arus Stok Bulanan
                </h3>

                <canvas id="stockChart"></canvas>

            </div>

        </div>

        <div>

            <div class="bg-white rounded-xl shadow p-6">

                <h3 class="font-bold text-xl mb-4">
                    Ringkasan
                </h3>

                <div class="space-y-5">

    <div>
        <p class="text-gray-500">
            Total Barang
        </p>

        <p class="font-bold text-xl">
            {{ $totalProducts }}
        </p>
    </div>

    <div>
        <p class="text-gray-500">
            Total Kategori
        </p>

        <p class="font-bold text-xl">
            {{ $totalCategories }}
        </p>
    </div>

    <div>
        <p class="text-gray-500">
            Barang Stok Rendah
        </p>

        <p class="font-bold text-xl text-red-500">
            {{ $lowStockItems->count() }}
                        </p>
                    </div>

                    <hr>

                    <div>
                        <p class="text-gray-500">
                            Total User
                        </p>

                        <p class="font-bold text-xl text-blue-600">
                            {{ $totalUsers }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">
                            Admin
                        </p>

                        <p class="font-bold text-xl text-green-600">
                            {{ \App\Models\User::where('role', 'admin')->count() }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">
                            User
                        </p>

                        <p class="font-bold text-xl text-orange-500">
                            {{ \App\Models\User::where('role', 'user')->count() }}
                        </p>
                    </div>

                </div>
                
            </div>

        </div>

    </div>


    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 mt-6">

        {{-- TRANSAKSI TERAKHIR --}}
        <div class="lg:col-span-2">

            <div class="bg-white rounded-xl shadow p-6">

                <h3 class="text-xl font-bold mb-4">
                    Transaksi Terakhir
                </h3>

                <table class="w-full">

                    <thead>

                        <tr class="bg-slate-100">

                            <th class="p-3 text-left">
                                Kode
                            </th>

                            <th class="p-3 text-left">
                                Tipe
                            </th>

                            <th class="p-3 text-left">
                                Barang
                            </th>

                            <th class="p-3 text-left">
                                Jumlah
                            </th>

                            <th class="p-3 text-left">
                                Tanggal
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentTransactions as $item)

                            <tr class="border-b">

                                <td class="p-3">
                                    {{ $item['code'] }}
                                </td>

                                <td class="p-3">

                                    @if($item['type'] == 'Masuk')

                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            Masuk
                                        </span>

                                    @else

                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                            Keluar
                                        </span>

                                    @endif

                                </td>

                                <td class="p-3">
                                    {{ $item['product'] }}
                                </td>

                                <td class="p-3">
                                    {{ $item['quantity'] }}
                                </td>

                                <td class="p-3">
                                    {{ $item['date'] }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="p-6 text-center">

                                    Belum ada transaksi.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- TOP 5 PRODUK --}}
        <div>

            <div class="bg-white rounded-xl shadow p-6">

                <h3 class="font-bold text-xl mb-4">
                    Top 5 Stok Terbanyak
                </h3>

                <div class="space-y-4">

                    @forelse($topProducts as $product)

                        <div class="flex justify-between items-center border-b pb-3">

                            <div>

                                <p class="font-semibold">
                                    {{ $product->name }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ $product->category->name }}
                                </p>

                            </div>

                            <div
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold">

                                {{ $product->stock }}

                            </div>

                        </div>

                    @empty

                        <p class="text-gray-500">
                            Belum ada data barang.
                        </p>

                    @endforelse

                </div>

            </div>

        </div>

        <div>

            <div class="bg-white rounded-xl shadow p-6">

                <h3 class="font-bold text-xl mb-4">
                    Top 5 Stok Terendah
                </h3>

                <div class="space-y-4">

                    @forelse($lowStockProducts as $product)

                        <div class="flex justify-between items-center border-b pb-3">

                            <div>

                                <p class="font-semibold">
                                    {{ $product->name }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ $product->category->name }}
                                </p>

                            </div>

                            <div
                                class="bg-red-100 text-red-700 px-3 py-1 rounded-full font-semibold">

                                {{ $product->stock }}

                            </div>

                        </div>

                    @empty

                        <p class="text-gray-500">
                            Belum ada data barang.
                        </p>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6 mt-6">

        <h3 class="font-bold text-xl mb-4">
            Aktivitas Sistem
        </h3>

        <div class="space-y-3">

            @forelse($activities as $activity)

                <div class="border-l-4
                    @if($activity->activity == 'Barang Masuk')
                        border-green-500
                    @elseif($activity->activity == 'Barang Keluar')
                        border-red-500
                    @else
                        border-blue-500
                    @endif
                    pl-3">

                    <p class="font-medium text-sm">
                        {{ $activity->activity }}
                    </p>

                    <p class="text-sm text-gray-600">
                        {{ $activity->description }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        {{ $activity->created_at->diffForHumans() }}
                    </p>

                </div>

            @empty

                <p class="text-gray-500">
                    Belum ada aktivitas.
                </p>

            @endforelse

        </div>

    </div>

    <script>

    document.addEventListener('DOMContentLoaded', function () {

        const ctx =
            document.getElementById('stockChart');

        new Chart(ctx, {

            type: 'bar',

            data: {

                labels: @json($months),

                datasets: [

                    {
                        label: 'Barang Masuk',
                        data: @json($monthlyStockIn),
                        backgroundColor:
                            'rgba(34,197,94,0.7)'
                    },

                    {
                        label: 'Barang Keluar',
                        data: @json($monthlyStockOut),
                        backgroundColor:
                            'rgba(239,68,68,0.7)'
                    }

                ]

            },

            options: {

                responsive: true,

                plugins: {

                    legend: {
                        position: 'top'
                    }

                }

            }

        });

    });

    </script>
</x-app-layout>