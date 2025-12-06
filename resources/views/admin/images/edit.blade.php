@extends('layouts.admin')
@section('content')
<a href="{{ route('admin.images.index') }}" class="text-blue-600 inline-flex items-center gap-2"><i class="fa-solid fa-arrow-left"></i><span>Volver</span></a>
<h1 class="text-2xl font-semibold mt-4 mb-4">Editar imagen</h1>
@if ($errors->any())<div class="mb-4 text-red-700 bg-red-100 border border-red-200 rounded px-3 py-2">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('admin.images.update', $image) }}" enctype="multipart/form-data" class="bg-white p-6 shadow rounded max-w-md space-y-4">
    @csrf
    @method('PUT')
    <label class="block">Categoría
        <select name="category_id" class="mt-1 block w-full border rounded px-3 py-2" required>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @if($image->category_id==$c->id) selected @endif>{{ $c->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">Título
        <input type="text" name="title" value="{{ old('title', $image->title) }}" class="mt-1 block w-full border rounded px-3 py-2" required>
    </label>
    <label class="block">Subtítulo
        <input type="text" name="subtitle" value="{{ old('subtitle', $image->subtitle) }}" class="mt-1 block w-full border rounded px-3 py-2">
    </label>
    <div class="block">
        @if($image->path)
            <img src="{{ asset($image->path) }}" alt="" class="mt-1 h-24 w-24 object-cover rounded">
        @endif
    </div>
    <label class="block">Cambiar imagen
        <input type="file" name="image" accept="image/*" class="mt-1 block w-full">
    </label>
    <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded inline-flex items-center gap-2"><i class="fa-solid fa-pen"></i><span>Actualizar</span></button>
</form>
@endsection
