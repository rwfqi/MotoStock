<x-app-layout>

    <x-slot name="header">
        Barang Keluar
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">
      
        @if(session('success'))

            <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-4">

                {{ session('success') }}

            </div>

        @endif

        <div class="flex justify-between mb-6">

            <h2 class="text-xl font-bold">
                Riwayat Barang Keluar
            </h2>

            <a href="{{ route('stock-outs.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">

                Tambah Barang Keluar

            </a>

        </div>

        <table class="w-full">

            <thead>

                <tr class="bg-slate-100">

                    <th class="p-3">Kode</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Barang</th>
                    <th class="p-3">Jumlah</th>
                    <th class="p-3">Petugas</th>

                </tr>

            </thead>

            <tbody>

                @forelse($stockOuts as $item)

                    <tr>

                        <td class="p-3">
                            {{ $item->transaction_code }}
                        </td>

                        <td class="p-3">
                            {{ $item->transaction_date }}
                        </td>

                        <td class="p-3">
                            {{ $item->product->name }}
                        </td>

                        <td class="p-3">
                            {{ $item->quantity }}
                        </td>

                        <td class="p-3">
                            {{ $item->user->name }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="text-center p-6">

                            Belum ada transaksi.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</x-app-layout>