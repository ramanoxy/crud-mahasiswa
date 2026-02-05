<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRUD Mahasiswa</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-white shadow mb-8">
        <div class="max-w-5xl mx-auto px-4 py-4 font-bold">
            <a href="{{ route('mahasiswa.index') }}">
            CRUD Mahasiswa
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4">
        @yield('content')
    </main>

</body>
</html>
