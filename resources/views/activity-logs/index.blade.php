<x-app-layout>

    <x-slot name="header">
        Activity Log
    </x-slot>

    <div class="bg-white rounded-xl shadow p-6">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-xl font-bold">
                Riwayat Aktivitas Sistem
            </h2>

            <span
                class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">

                {{ $logs->total() }} Aktivitas

            </span>

        </div>

        <table class="w-full">

            <thead>

                <tr class="bg-slate-100">

                    <th class="p-3 text-left">
                        Waktu
                    </th>

                    <th class="p-3 text-left">
                        User
                    </th>

                    <th class="p-3 text-left">
                        Aktivitas
                    </th>

                    <th class="p-3 text-left">
                        Deskripsi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($logs as $log)

                    <tr class="border-b">

                        <td class="p-3">

                            {{ $log->created_at
                                ->format('d M Y H:i') }}

                        </td>

                        <td class="p-3">

                            {{ $log->user->name }}

                        </td>

                        <td class="p-3">

                            @switch($log->activity)

                                @case('Barang Masuk')

                                    <span
                                        class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                        {{ $log->activity }}

                                    </span>

                                @break

                                @case('Barang Keluar')

                                    <span
                                        class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                                        {{ $log->activity }}

                                    </span>

                                @break

                                @default

                                    <span
                                        class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                                        {{ $log->activity }}

                                    </span>

                            @endswitch

                        </td>

                        <td class="p-3">

                            {{ $log->description }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center p-6">

                            Belum ada aktivitas.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-6">

            {{ $logs->links() }}

        </div>

    </div>

</x-app-layout>