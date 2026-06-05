<x-app-layout>

    <x-slot name="header">
        Laporan Barang Keluar
    </x-slot>

    <div class="mb-4">

        <a href="{{ route('reports.stock-out.export'), request()->query()) }}"
        class="bg-green-600 text-white px-4 py-2 rounded-lg">

            Export Excel

        </a>

        <a href="{{ route('reports.stock-out.pdf'), request()->query()) }}"
        class="bg-red-600 text-white px-4 py-2 rounded-lg">

             Export PDF

        </a>

        <a href="{{ route('reports.stock-out.print'), request()->query()) }}"
        target="_blank"
        class="bg-slate-700 text-white px-4 py-2 rounded-lg">

             Print

        </a>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <form
            method="GET"
            class="flex gap-4 mb-6">

            <input
                type="date"
                name="start_date"
                value="{{ request('start_date') }}"
                class="border rounded-lg p-2">

            <input
                type="date"
                name="end_date"
                value="{{ request('end_date') }}"
                class="border rounded-lg p-2">

            <button
                class="bg-blue-600 text-white px-4 py-2 rounded-lg">

                Filter

            </button>

        </form>

        <table class="w-full">

            <thead>

                <tr class="bg-slate-100">

                    <th class="p-3">
                        Kode
                    </th>

                    <th class="p-3">
                        Barang
                    </th>

                    <th class="p-3">
                        Jumlah
                    </th>

                    <th class="p-3">
                        Petugas
                    </th>

                    <th class="p-3">
                        Tanggal
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($stockOuts as $item)

                    <tr>

                        <td class="p-3">
                            {{ $item->transaction_code }}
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

                        <td class="p-3">
                            {{ $item->transaction_date }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="text-center p-6">

                            Tidak ada data.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-4">

            {{ $stockOuts->links() }}

        </div>

    </div>

</x-app-layout>