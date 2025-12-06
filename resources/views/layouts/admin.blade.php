<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SDK Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-3h1+JzQpPtQe5wS6vFqT2KkJ4Q5pH4g7k7bR1rZ4Qxjv4QHfY/0b3M1JvKp7JQw2b3bZyWfT1v3z7vUPGmSxZg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="min-h-screen bg-gray-100 font-[inter]">
    <div class="min-h-screen flex">
        <aside id="sidebar" class="hidden md:flex md:w-64 bg-gray-900 text-gray-100 flex-col">
            <div class="h-14 flex items-center px-4 border-b border-gray-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-semibold">
                    <i class="fa-solid fa-gauge"></i>
                    <span>SDK Admin</span>
                </a>
            </div>
            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-800"><i class="fa-solid fa-tags w-5 text-gray-300"></i><span>Categorías</span></a>
                <a href="{{ route('admin.images.index') }}" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-800"><i class="fa-regular fa-image w-5 text-gray-300"></i><span>Imágenes</span></a>
            </nav>
            <div class="mt-auto p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full px-3 py-2 bg-gray-800 hover:bg-gray-700 rounded flex items-center justify-center gap-2"><i class="fa-solid fa-right-from-bracket"></i><span>Salir</span></button>
                </form>
            </div>
        </aside>
        <div class="flex-1 flex flex-col">
            <header class="h-14 bg-white border-b px-4 flex items-center justify-between">
                <button class="md:hidden px-2 py-1 rounded bg-gray-100" onclick="document.getElementById('sidebar').classList.toggle('hidden')"><i class="fa-solid fa-bars"></i></button>
                <div class="text-sm text-gray-400">Panel administrativo</div>
            </header>
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
