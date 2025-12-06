@extends('layouts.public')
@section('content')
<div class="text-gray-600 mb-4">Encuentra miles de vectores para inspirarte a crear diseños únicos.</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
@foreach($images as $img)
    <div class="bg-white rounded-xl shadow hover:shadow-md overflow-hidden">
        <a href="{{ route('gallery.show', $img) }}" class="block">
            <img src="{{ asset($img->path) }}" alt="{{ $img->title }}" class="w-full h-48 object-cover">
        </a>
        <div class="p-4">
            <div class="font-semibold">{{ $img->title }}</div>
            <div class="text-sm text-gray-500">{{ $img->subtitle }}</div>
            <div class="mt-1 text-xs text-gray-400">{{ $img->category->name ?? '-' }}</div>
        </div>
    </div>
@endforeach
</div>

<div class="mt-6">{{ $images->links() }}</div>
@endsection
