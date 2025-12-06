@extends('layouts.admin')
@section('content')
<a href="{{ route('admin.categories.index') }}" class="text-blue-600 inline-flex items-center gap-2"><i class="fa-solid fa-arrow-left"></i><span>Volver</span></a>
<h1 class="text-2xl font-semibold mt-4 mb-4">Editar categoría</h1>
@if ($errors->any())<div class="mb-4 text-red-700 bg-red-100 border border-red-200 rounded px-3 py-2">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="bg-white p-6 shadow rounded max-w-md space-y-4">
    @csrf
    @method('PUT')
    <label class="block">Nombre
        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="mt-1 block w-full border rounded px-3 py-2" required>
    </label>
    <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded inline-flex items-center gap-2"><i class="fa-solid fa-pen"></i><span>Actualizar</span></button>
</form>
@endsection
