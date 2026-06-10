<x-app-layout>

    <x-slot name="header">
        Tambah Kategori
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">

        <form action="{{ route('categories.store') }}"
              method="POST">

            @csrf

            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full border rounded-lg p-3"
                >

                @error('name')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">
                    Kode Kategori
                </label>

                <input
                    type="text"
                    name="code"
                    class="w-full border rounded-lg p-2"
                    placeholder="Contoh: OLI">
            </div>

            <div class="mb-6">

                <label class="block mb-2 font-medium">
                    Deskripsi
                </label>

                <textarea
                    name="description"
                    rows="4"
                    class="w-full border rounded-lg p-3"
                >{{ old('description') }}</textarea>

            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700"
                >
                    Simpan
                </button>

                <a href="{{ route('categories.index') }}"
                   class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-600">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</x-app-layout>