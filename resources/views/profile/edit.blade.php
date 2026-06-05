<x-app-layout>

    <x-slot name="header">
        Profil Admin
    </x-slot>

    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-6">

        <h3 class="font-bold text-blue-800">
            Profil Administrator MotoStock
        </h3>

        <p class="text-blue-600 mt-1 text-sm">
            Kelola informasi akun dan keamanan sistem persediaan sparepart motor.
        </p>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow p-6">

            @include('profile.partials.update-profile-information-form')

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            @include('profile.partials.update-password-form')

        </div>

    </div>

</x-app-layout>