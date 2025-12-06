@extends('layouts.admin')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Imágenes</h1>
    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('admin.images.index') }}" class="relative">
            <input type="text" name="q" value="{{ $q }}" placeholder="Buscar..." class="pl-9 pr-3 py-2 w-64 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
        </form>
        <a href="{{ route('admin.images.create') }}" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded flex items-center gap-2"><i class="fa-solid fa-plus"></i><span>Nueva</span></a>
    </div>
}</div>
@if(session('status'))<div class="mb-4 text-green-700 bg-green-100 border border-green-200 rounded px-3 py-2">{{ session('status') }}</div>@endif

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
@foreach($images as $img)
    <div class="bg-white rounded-xl shadow hover:shadow-md overflow-hidden">
        <a href="{{ route('admin.images.show', $img) }}" class="block">
            <img src="{{ asset($img->path) }}" alt="{{ $img->title }}" class="w-full h-48 object-cover">
        </a>
        <div class="p-4">
            <div class="flex items-start justify-between">
                <div>
                    <div class="font-semibold">{{ $img->title }}</div>
                    <div class="text-sm text-gray-500">{{ $img->subtitle }}</div>
                </div>
                <span class="text-xs px-2 py-1 bg-gray-100 rounded">{{ $img->category->name ?? '-' }}</span>
            </div>
            <div class="mt-3 flex items-center gap-2">
                <a href="{{ route('admin.images.edit', $img) }}" class="px-2 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded inline-flex items-center gap-2"><i class="fa-solid fa-pen"></i><span>Editar</span></a>
                <form action="{{ route('admin.images.destroy', $img) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas borrar?')">
                    @csrf @method('DELETE')
                    <button class="px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded inline-flex items-center gap-2"><i class="fa-solid fa-trash"></i><span>Borrar</span></button>
                </form>
            </div>
        </div>
    </div>
@endforeach
</div>

<div class="mt-6">{{ $images->links() }}</div>
@endsection
