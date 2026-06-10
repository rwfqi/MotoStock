<x-app-layout>

    <x-slot name="header">
        Edit Kategori
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">

        <form action="{{ route('categories.update', $category->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    class="w-full border rounded-lg p-3"
                >

            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">
                    Kode Kategori
                </label>

                <input
                    type="text"
                    name="code"
                    value="{{ old('code', $category->code) }}"
                    class="w-full border rounded-lg p-2">
            </div>

            <div class="mb-6">

                <label class="block mb-2 font-medium">
                    Deskripsi
                </label>

                <textarea
                    name="description"
                    rows="4"
                    class="w-full border rounded-lg p-3"
                >{{ old('description', $category->description) }}</textarea>

            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">

                Update

            </button>

        </form>

    </div>

</x-app-layout>