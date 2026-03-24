<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parc Informatique - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-blue-800 text-white shadow-lg">
        <div class="container mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/" class="text-xl font-bold">🖥️ Parc Informatique</a>
            <div class="flex gap-6 text-sm">
                <a href="{{ route('dashboard') }}"       class="hover:text-blue-200">Dashboard</a>
                <a href="{{ route('materiels.index') }}" class="hover:text-blue-200">Matériels</a>
                <a href="{{ route('pannes.index') }}"    class="hover:text-blue-200">Pannes</a>
                <a href="{{ route('emprunts.index') }}"  class="hover:text-blue-200">Emprunts</a>
                <a href="{{ route('statistiques.index') }}" class="hover:text-blue-200">Stats</a>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 m-4 rounded">
            ✅ {{ session('success') }}
        </div>
    @endif

    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

</body>
</html>