@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md overflow-hidden max-w-2xl">
        @if($photo->url)
            <img src="{{ $photo->url }}" alt="{{ $photo->title }}" class="w-full h-96 object-cover">
        @endif
        
        <div class="p-6">
            <h1 class="text-3xl font-bold mb-4">{{ $photo->title }}</h1>
            
            @if($photo->description)
                <p class="text-gray-700 text-lg mb-6">{{ $photo->description }}</p>
            @endif

            <div class="text-gray-500 text-sm mb-6">
                @if($photo->user)
                    <p>By <strong>{{ $photo->user->name }}</strong></p>
                @endif
                <p>Uploaded: <strong>{{ $photo->created_at->format('M d, Y') }}</strong></p>
            </div>

            <div class="flex gap-4">
                <a href="{{ route('photos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Gallery
                </a>
                
                @auth
                    @if(auth()->id() === $photo->user_id)
                        <a href="{{ route('photos.edit', $photo) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                        <form action="{{ route('photos.destroy', $photo) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
