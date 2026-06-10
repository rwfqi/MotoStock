<x-app-layout>

    <x-slot name="header">
        Tambah Barang
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">

        <form action="{{ route('products.store') }}"
              method="POST">

            @csrf

            <!-- Nama Barang -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Nama Barang
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full border rounded-lg p-3"
                >

            </div>

            <!-- Kategori -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Kategori
                </label>

                <select
                    name="category_id"
                    class="w-full border rounded-lg p-3">

                    <option value="">
                        Pilih Kategori
                    </option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}">

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- Harga -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Harga
                </label>

                <input
                    type="number"
                    name="price"
                    value="{{ old('price') }}"
                    class="w-full border rounded-lg p-3"
                >

            </div>

            <!-- Stock -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Stok Awal
                </label>

                <input
                    type="number"
                    name="stock"
                    value="0"
                    class="w-full border rounded-lg p-3"
                >

            </div>

            <!-- Minimum Stock -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Minimum Stock
                </label>

                <input
                    type="number"
                    name="minimum_stock"
                    value="10"
                    readonly
                    class="w-full bg-gray-200 border rounded-lg p-3"
                >

            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">

                Simpan

            </button>

        </form>

    </div>

</x-app-layout>