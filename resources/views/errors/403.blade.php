<!DOCTYPE html>
<html>
<head>
    <title>403 Forbidden</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="bg-slate-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-10 rounded-xl shadow text-center">

        <h1 class="text-6xl font-bold text-red-500">
            403
        </h1>

        <h2 class="text-2xl font-bold mt-4">
            Akses Ditolak
        </h2>

        <p class="text-gray-500 mt-2">
            Anda tidak memiliki hak akses ke halaman ini.
        </p>

        <a href="{{ route('dashboard') }}"
            class="inline-block mt-6 bg-blue-600 text-white px-5 py-2 rounded-lg">

            Kembali ke Dashboard

        </a>

    </div>

</body>
</html>