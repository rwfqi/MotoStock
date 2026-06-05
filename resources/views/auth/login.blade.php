<x-guest-layout>

    <div class="w-full max-w-md">

        <!-- Logo / Header -->
        <div class="text-center mb-8">

            <div class="flex justify-center mb-6">
                <img
                    src="{{ asset('images/bike.png') }}"
                    alt="MotoStock"
                    class="w-36"
                >
            </div>

            <h1 class="text-3xl font-bold text-gray-800">
                MotoStock
            </h1>

            <p class="text-gray-500 mt-2">
                Sistem Persediaan Sparepart Motor
            </p>

        </div>

        <!-- Error -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-300 rounded-lg">
                <p class="text-red-700 text-sm">
                    Email atau Password salah.
                </p>
            </div>
        @endif

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="admin@motostock.com"
                    >
                </div>

                <!-- Password -->
                <div class="mt-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="********"
                    >
                </div>

                <!-- Remember -->
                <div class="mt-4 flex items-center">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-gray-300 text-blue-600"
                    >

                    <label for="remember_me" class="ml-2 text-sm text-gray-600">
                        Remember Me
                    </label>
                </div>

                <!-- Button -->
                <button
                    type="submit"
                    class="mt-6 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200"
                >
                    Login
                </button>

            </form>

        </div>

        <p class="text-center text-gray-400 text-sm mt-6">
            MotoStock © {{ date('Y') }}
        </p>

    </div>

</x-guest-layout>