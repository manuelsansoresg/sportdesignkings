<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galería</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-3h1+JzQpPtQe5wS6vFqT2KkJ4Q5pH4g7k7bR1rZ4Qxjv4QHfY/0b3M1JvKp7JQw2b3bZyWfT1v3z7vUPGmSxZg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="min-h-screen bg-gray-50 font-[inter]">
    <header class="bg-gradient-to-r from-teal-500 to-emerald-600">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex items-center justify-between">
                <a href="{{ route('gallery.index') }}" class="text-white text-2xl font-bold">Kings Sportswear</a>
                <nav class="text-white text-sm flex items-center gap-6">
                    <a href="{{ route('login') }}" class="hover:underline">Iniciar sesión</a>
                </nav>
            </div>
            <form method="GET" action="{{ route('gallery.index') }}" class="mt-6">
                <div class="relative max-w-2xl mx-auto">
                    <input name="q" value="{{ $q ?? '' }}" placeholder="Busca cualquier vector de camiseta" class="w-full pl-12 pr-3 py-3 rounded-full shadow focus:outline-none" />
                    <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-gray-500"></i>
                </div>
            </form>
        </div>
    </header>
    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>
</body>
</html>
