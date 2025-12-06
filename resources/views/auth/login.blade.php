@extends('layouts.public')
@section('content')
<div class="max-w-3xl mx-auto grid md:grid-cols-2 gap-6 items-center">
    <div class="hidden md:block">
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center gap-3 mb-2">
                <i class="fa-solid fa-shield-halved text-2xl text-blue-600"></i>
                <h2 class="text-xl font-semibold">Acceso seguro</h2>
            </div>
            <p class="text-gray-600">Ingresa con tus credenciales para administrar categorías e imágenes.</p>
            <ul class="mt-4 space-y-2 text-sm text-gray-600">
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-600"></i> Panel profesional</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-600"></i> Gestión rápida</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-600"></i> Interfaz responsiva</li>
            </ul>
        </div>
    </div>
    <div>
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center gap-3 mb-6">
                <i class="fa-solid fa-user-shield text-2xl text-blue-600"></i>
                <h1 class="text-2xl font-semibold">Iniciar sesión</h1>
            </div>
            @if ($errors->any())
                <div class="mb-4 text-red-700 bg-red-100 border border-red-200 rounded px-3 py-2">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-sm text-gray-600">Correo</label>
                    <div class="mt-1 relative">
                        <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="pl-10 pr-3 py-2 w-full rounded border focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="correo@dominio.com">
                    </div>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Contraseña</label>
                    <div class="mt-1 relative">
                        <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input id="password" name="password" type="password" required class="pl-10 pr-10 py-2 w-full rounded border focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="••••••••">
                        <button type="button" onclick="const p=document.getElementById('password'); p.type=p.type==='password'?'text':'password'" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center text-sm">
                        <input type="checkbox" name="remember" class="mr-2 rounded"> Recordarme
                    </label>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded flex items-center gap-2">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Entrar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
