<x-app-layout>

    <x-slot name="header">
        Tambah User
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">

        <form
            action="{{ route('users.store') }}"
            method="POST">

            @csrf

            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Role
                </label>

                <select
                    name="role"
                    class="w-full border rounded-lg p-3">

                    <option value="admin">
                        Admin
                    </option>

                    <option value="user">
                        User
                    </option>

                </select>

            </div>

            <div class="mb-6">

                <label class="block mb-2 font-medium">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">

                Simpan

            </button>

        </form>

    </div>

</x-app-layout>