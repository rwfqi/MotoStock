<x-app-layout>

    <x-slot name="header">
        Tambah Barang Masuk
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">

        <form
            action="{{ route('stock-ins.store') }}"
            method="POST">

            @csrf

            <div class="mb-4">

                <label class="block mb-2">
                    Barang
                </label>

                <select
                    name="product_id"
                    class="w-full border rounded-lg p-3">

                    @foreach($products as $product)

                        <option
                            value="{{ $product->id }}"
                            {{ isset($selectedProduct) && $selectedProduct == $product->id ? 'selected' : '' }}>

                            {{ $product->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-4">

                <label class="block mb-2">
                    Jumlah Masuk
                </label>

                <input
                    type="number"
                    name="quantity"
                    min="1"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-4">

                <label class="block mb-2">
                    Keterangan
                </label>

                <textarea
                    name="description"
                    class="w-full border rounded-lg p-3"></textarea>

            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">

                Simpan

            </button>

        </form>

    </div>

</x-app-layout>