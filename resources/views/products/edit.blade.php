<x-app-layout>

    <x-slot name="header">
        Tambah Barang
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">

            <h3 class="font-bold text-lg">
                Informasi Barang
            </h3>

            <div class="grid grid-cols-3 gap-4 mt-3">

                <div>
                    <p class="text-gray-500 text-sm">Kode Barang</p>
                    <p class="font-semibold">{{ $product->product_code }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Stok Saat Ini</p>
                    <p class="font-semibold">{{ $product->stock }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Harga Saat Ini</p>
                    <p class="font-semibold">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>

            </div>

        </div>

        <form action="{{ route('products.update', $product->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <!-- Kode Barang -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Kode Barang
                </label>

                <input
                    type="text"
                    name="product_code"
                    value="{{ old('product_code', $product->product_code) }}"
                    class="w-full border rounded-lg p-3"
                >

                @error('product_code')
                    <p class="text-red-500 text-sm">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Nama Barang -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Nama Barang
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $product->name) }}"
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
                            value="{{ $category->id }}"
                            {{ $product->category_id == $category->id ? 'selected' : '' }}
                            >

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
                    value="{{ old('price', $product->price) }}"
                    class="w-full border rounded-lg p-3"
                >

            </div>

            <!-- Stock -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Stok Saat Ini
                </label>

                <input
                    type="number"
                    value="{{$product->stock }}"
                    readonly
                    class="w-full bg-gray-200 border rounded-lg p-3"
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
                    value="{{ old('minimum_stock', $product->minimum_stock) }}"
                    readonly
                    class="w-full bg-gray-200 border rounded-lg p-3"
                >

            </div>

            <!-- Status -->
            <div class="mb-6">

                <label class="block mb-2 font-medium">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border rounded-lg p-3">

                    <option value="available"
                        {{ $product->status == 'available' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="unavailable"
                        {{ $product->status == 'unavailable' ? 'selected' : '' }}>
                        Tidak Tersedia
                    </option>

                </select>

            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">

                Simpan

            </button>

        </form>

    </div>

</x-app-layout>