@extends('layouts.admin')
@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <a href="{{ route('admin.categories.index') }}" class="group bg-white rounded-xl shadow hover:shadow-md p-6 flex items-center gap-4">
        <div class="h-12 w-12 rounded bg-blue-100 text-blue-600 flex items-center justify-center">
            <i class="fa-solid fa-tags"></i>
        </div>
        <div>
            <div class="text-lg font-semibold">Categorías</div>
            <div class="text-gray-500">Gestión de categorías</div>
        </div>
        <i class="fa-solid fa-chevron-right text-gray-400 ml-auto group-hover:text-gray-600"></i>
    </a>
    <a href="{{ route('admin.images.index') }}" class="group bg-white rounded-xl shadow hover:shadow-md p-6 flex items-center gap-4">
        <div class="h-12 w-12 rounded bg-green-100 text-green-600 flex items-center justify-center">
            <i class="fa-regular fa-image"></i>
        </div>
        <div>
            <div class="text-lg font-semibold">Imágenes</div>
            <div class="text-gray-500">Gestión de imágenes</div>
        </div>
        <i class="fa-solid fa-chevron-right text-gray-400 ml-auto group-hover:text-gray-600"></i>
    </a>
</div>
@endsection
