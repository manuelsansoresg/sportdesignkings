@extends('layouts.admin')
@section('content')
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="p-4 flex items-center justify-between">
        <div>
            <div class="text-xl font-semibold">{{ $image->title }}</div>
            <div class="text-gray-500">{{ $image->subtitle }}</div>
        </div>
        <a href="{{ route('admin.images.index') }}" class="text-blue-600 inline-flex items-center gap-2"><i class="fa-solid fa-arrow-left"></i><span>Volver</span></a>
    </div>
    <img src="{{ asset($image->path) }}" alt="{{ $image->title }}" class="w-full max-h-[80vh] object-contain bg-gray-100">
</div>
@endsection
