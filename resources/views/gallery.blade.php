<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Community Gallery') }}
            </h2>
            
            <form action="{{ route('gallery.index') }}" method="GET" class="w-full md:w-1/3">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Search photos..." 
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <button type="submit" class="absolute right-2 top-2 text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @auth
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8 border border-gray-200">
                <h3 class="text-lg font-bold mb-4">Upload New Photo</h3>
                <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    @csrf
                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <x-input-label for="caption" :value="__('Caption')" />
                        <x-text-input id="caption" name="caption" type="text" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <x-input-label for="image" :value="__('Select Image')" />
                        <input id="image" name="image" type="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" required />
                    </div>
                    <div class="md:col-span-3">
                        <x-primary-button>{{ __('Post to Gallery') }}</x-primary-button>
                    </div>
                </form>
            </div>
            @endauth

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($photos as $photo)
                    <div class="bg-white overflow-hidden shadow-lg rounded-xl transition-transform hover:scale-[1.02]">
                        <img src="{{ asset('storage/' . $photo->image_url) }}" alt="{{ $photo->title }}" class="w-full h-64 object-cover">
                        
                        <div class="p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-lg text-gray-900">{{ $photo->title }}</h4>
                                    <p class="text-sm text-gray-600">{{ $photo->caption }}</p>
                                </div>
                                
                                @auth
                                    @if($photo->user_id === auth()->id())
                                        <form action="{{ route('gallery.destroy', $photo) }}" method="POST" onsubmit="return confirm('Delete this photo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center text-xs text-gray-500">
                                <span>Uploaded by <strong>{{ $photo->user->name }}</strong></span>
                                <span>{{ $photo->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 text-lg">No photos found in the gallery.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $photos->links() }}
            </div>
        </div>
    </div>
</x-app-layout>