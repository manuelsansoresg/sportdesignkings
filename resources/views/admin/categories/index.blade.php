@extends('layouts.admin')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Categorías</h1>
    <a href="{{ route('admin.categories.create') }}" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded flex items-center gap-2"><i class="fa-solid fa-plus"></i><span>Nueva</span></a>
</div>
@if(session('status'))<div class="mb-4 text-green-700 bg-green-100 border border-green-200 rounded px-3 py-2">{{ session('status') }}</div>@endif
<div class="bg-white shadow rounded overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Slug</th>
                <th class="p-3 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach($categories as $c)
            <tr class="border-t hover:bg-gray-50">
                <td class="p-3">{{ $c->name }}</td>
                <td class="p-3">{{ $c->slug }}</td>
                <td class="p-3 text-right">
                    <a href="{{ route('admin.categories.edit', $c) }}" class="px-2 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded inline-flex items-center gap-2"><i class="fa-solid fa-pen"></i><span>Editar</span></a>
                    <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas borrar?')">
                        @csrf @method('DELETE')
                        <button class="px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded inline-flex items-center gap-2"><i class="fa-solid fa-trash"></i><span>Borrar</span></button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection
