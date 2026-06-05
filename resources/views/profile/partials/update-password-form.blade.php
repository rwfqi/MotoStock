<section>

    <div class="mb-6">

        <h2 class="text-2xl font-bold text-slate-800">
            Keamanan Akun
        </h2>

        <p class="text-gray-500 mt-1">
            Ubah password administrator untuk menjaga keamanan sistem inventaris.
        </p>

    </div>

    <form
        method="POST"
        action="{{ route('password.update') }}"
        class="space-y-5">

        @csrf
        @method('PUT')

        <div>

            <label class="block mb-2 font-medium text-slate-700">
                Password Saat Ini
            </label>

            <input
                type="password"
                name="current_password"
                class="w-full border border-slate-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500">

            @error('current_password', 'updatePassword')
                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <div>

            <label class="block mb-2 font-medium text-slate-700">
                Password Baru
            </label>

            <input
                type="password"
                name="password"
                class="w-full border border-slate-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500">

            @error('password', 'updatePassword')
                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <div>

            <label class="block mb-2 font-medium text-slate-700">
                Konfirmasi Password Baru
            </label>

            <input
                type="password"
                name="password_confirmation"
                class="w-full border border-slate-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500">

        </div>

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-medium">

            Ubah Password

        </button>

    </form>

</section>