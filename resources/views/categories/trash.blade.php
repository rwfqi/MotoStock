<x-app-layout>

    <x-slot name="header">
        Trash Kategori
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">

    <div class="flex justify-between mb-4">

        <h2 class="text-xl font-bold">
            Kategori Terhapus
        </h2>

        <a href="{{ route('categories.index') }}"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg">

            Kembali

        </a>

    </div>
        <table class="w-full">

            <thead>

                <tr class="bg-slate-100">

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

                @foreach($categories as $category)

                    <tr>

                        <td class="p-3">
                            {{ $category->name }}
                        </td>

                        <td class="p-3">
                            {{ $category->description }}
                        </td>

                        <td class="p-3 text-center">

                            <form
                                action="{{ route('categories.restore', $category->id) }}"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <button
                                    type="submit"
                                    class="bg-green-500 text-white px-3 py-1 rounded">

                                    Restore

                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</x-app-layout>