<x-app-layout>

    <x-slot name="header">
        Manajemen User
    </x-slot>

    @if(session('success'))

        <div class="mb-4 bg-green-100 text-green-700 p-3 rounded-lg">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="mb-4 bg-red-100 text-red-700 p-3 rounded-lg">
            {{ session('error') }}
        </div>

    @endif

    <div class="bg-white rounded-xl shadow p-6">

        <div class="flex justify-between mb-6">

            <h2 class="text-xl font-bold">
                Daftar User
            </h2>

            <a href="{{ route('users.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg">

                Tambah User

            </a>

        </div>

        <table class="w-full">

            <thead>

                <tr class="bg-slate-100">

                    <th class="p-3 text-left">
                        Nama
                    </th>

                    <th class="p-3 text-left">
                        Email
                    </th>

                    <th class="p-3 text-left">
                        Role
                    </th>

                    <th class="p-3 text-left">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($users as $user)

                    <tr class="border-b">

                        <td class="p-3">
                            {{ $user->name }}
                        </td>

                        <td class="p-3">
                            {{ $user->email }}
                        </td>

                        <td class="p-3">

                            @if($user->role == 'admin')

                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                    Admin
                                </span>

                            @else

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    User
                                </span>

                            @endif

                        </td>

                        <td class="p-3 flex gap-3">

                            <a href="{{ route('users.edit', $user->id) }}"
                            class="text-yellow-600">

                                Edit

                            </a>

                            <form
                                action="{{ route('users.destroy', $user->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Hapus user ini?')"
                                    class="text-red-600">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="p-6 text-center">

                            Belum ada user.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</x-app-layout>