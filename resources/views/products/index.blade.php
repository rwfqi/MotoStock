<x-app-layout>

    <x-slot name="header">
        Daftar Barang
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">
        @if(session('success'))

            <div
                class="bg-green-100 border border-green-300 text-green-700 p-3 rounded mb-4">

                {{ session('success') }}

            </div>

        @endif

        <div class="flex items-center justify-between mb-6">

            <h2 class="text-2xl font-bold text-slate-800">
                Daftar Barang
            </h2>

            <a href="{{ route('products.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">

                Tambah Barang

            </a>

        </div>
        <div class="grid grid-cols-3 gap-4 mb-6">

            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Total Barang</p>
                <h3 class="text-2xl font-bold">{{ $products->count() }}</h3>
            </div>

            <div class="bg-green-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Barang Tersedia</p>
                <h3 class="text-2xl font-bold text-green-600">
                    {{ $products->where('status','available')->count() }}
                </h3>
            </div>

            <div class="bg-red-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Stok Rendah</p>
                <h3 class="text-2xl font-bold text-red-600">
                    {{ $products->where('stock','<',10)->count() }}
                </h3>
            </div>

        </div>

        <div class="overflow-x-auto">
            <table class="w-full table-auto">

                <thead>
                    <tr class="bg-slate-100 border-b">
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Barang</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-center">Stok</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr class="border-b hover:bg-slate-50">

                            <td class="px-4 py-3">
                                {{ $product->product_code }}
                            </td>

                            <td class="px-4 py-3 font-medium">
                                {{ $product->name }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $product->category->name }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if($product->stock <= $product->minimum_stock)

                                    <span class="text-red-600 font-bold">
                                        {{ $product->stock }}
                                    </span>

                                @else

                                    <span class="text-green-600 font-bold">
                                        {{ $product->stock }}
                                    </span>

                                @endif
                            </td>

                            <td class="px-4 py-3 text-center">

                                @if($product->status == 'available')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                        Tidak Tersedia
                                    </span>
                                @endif

                            </td>

                            <td class="px-4 py-3 text-center">

                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('products.edit', $product->id) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus barang ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="bg-red-500 text-white px-3 py-1 rounded text-sm">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="text-center py-6 text-gray-500">

                                Belum ada barang.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

</x-app-layout>