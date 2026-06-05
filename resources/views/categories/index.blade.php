<x-app-layout>

    <x-slot name="header">
        Kategori Barang
    </x-slot>

    @if(session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded mb-4">

            {{ session('success') }}

        </div>

    @endif
    
    <div class="bg-white rounded-xl shadow p-6">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-xl font-bold">
                Daftar Kategori
            </h2>

            <div class="flex gap-2">

                <a href="{{ route('categories.trash') }}"
                class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">

                    Data Terhapus

                </a>

                <a href="{{ route('categories.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">

                    Tambah Kategori

                </a>

            </div>

        </div>

        <table class="w-full">

            <thead>

                <tr class="border-b bg-slate-100">

                    <th class="p-3 text-left">
                        Nama
                    </th>

                    <th class="p-3 text-left">
                        Deskripsi
                    </th>

                    <th class="p-3 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr class="border-b">

                        <td class="p-3">
                            {{ $category->name }}
                        </td>

                        <td class="p-3">
                            {{ $category->description }}
                        </td>

                        <td class="p-3 text-center">
                           <div class="flex justify-center gap-2">

                            <a href="{{ route('categories.edit', $category->id) }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus kategori ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="bg-red-500 text-white px-3 py-1 rounded">

                                    Hapus

                                </button>

                            </form>

                        </div>
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3"
                            class="p-6 text-center text-gray-500">

                            Belum ada kategori.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</x-app-layout>