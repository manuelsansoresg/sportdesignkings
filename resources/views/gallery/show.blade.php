@extends('layouts.public')
@section('content')
<a href="{{ route('gallery.index') }}" class="text-blue-600 inline-flex items-center gap-2 mb-4"><i class="fa-solid fa-arrow-left"></i><span>Volver</span></a>
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="p-4">
        <div class="text-xl font-semibold">{{ $image->title }}</div>
        <div class="text-gray-500">{{ $image->subtitle }}</div>
        <div class="text-xs text-gray-400">{{ $image->category->name ?? '-' }}</div>
    </div>
    <img src="{{ asset($image->path) }}" alt="{{ $image->title }}" class="w-full max-h-[80vh] object-contain bg-gray-100">
</div>
@endsection
