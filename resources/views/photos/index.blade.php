@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Photo Gallery</h1>
        @auth
            <a href="{{ route('photos.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Upload Photo
            </a>
        @endauth
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($photos->isEmpty())
        <p class="text-gray-500 text-center">No photos available.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($photos as $photo)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    @if($photo->url)
                        <img src="{{ $photo->url }}" alt="{{ $photo->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-2">{{ $photo->title }}</h2>
                        @if($photo->description)
                            <p class="text-gray-600 mb-4">{{ Str::limit($photo->description, 100) }}</p>
                        @endif
                        <div class="flex justify-between">
                            <a href="{{ route('photos.show', $photo) }}" class="text-blue-500 hover:text-blue-700">View</a>
                            @auth
                                @if(auth()->id() === $photo->user_id)
                                    <a href="{{ route('photos.edit', $photo) }}" class="text-yellow-500 hover:text-yellow-700">Edit</a>
                                    <form action="{{ route('photos.destroy', $photo) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
