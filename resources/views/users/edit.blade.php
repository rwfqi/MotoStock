<x-app-layout>

    <x-slot name="header">
        Edit User
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">

        <form
            action="{{ route('users.update', $user->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-6">

                <label class="block mb-2 font-medium">
                    Role
                </label>

                <select
                    name="role"
                    class="w-full border rounded-lg p-3">

                    <option
                        value="admin"
                        {{ $user->role == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option
                        value="user"
                        {{ $user->role == 'user' ? 'selected' : '' }}>
                        User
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