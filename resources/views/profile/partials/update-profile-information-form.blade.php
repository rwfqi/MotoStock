<section>

    <div class="mb-6">

        <h2 class="text-2xl font-bold text-slate-800">
            Informasi Admin
        </h2>

        <p class="text-gray-500 mt-1">
            Kelola informasi akun administrator MotoStock.
        </p>

    </div>

    <form
        method="POST"
        action="{{ route('profile.update') }}"
        class="space-y-5">

        @csrf
        @method('PATCH')

        <div>

            <label class="block mb-2 font-medium text-slate-700">
                Nama Admin
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                class="w-full border border-slate-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

            @error('name')
                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <div>

            <label class="block mb-2 font-medium text-slate-700">
                Email Admin
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                class="w-full border border-slate-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

            @error('email')
                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-medium">

            Simpan Perubahan

        </button>

    </form>

</section>