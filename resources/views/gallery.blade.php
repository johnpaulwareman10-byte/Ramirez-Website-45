<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Family Photo Gallery') }}
            </h2>
            
            <form action="{{ route('gallery.index') }}" method="GET" class="w-full md:w-2/3 grid grid-cols-1 md:grid-cols-3 gap-2">
    
    @if(request('filter'))
        <input type="hidden" name="filter" value="{{ request('filter') }}">
    @endif

    <input type="text" name="search" value="{{ request('search') }}" 
           placeholder="Search titles..." 
           class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">

    <input type="date" name="created_at" value="{{ request('created_at') }}"
           class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">

    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md text-sm transition">
        Filter Results
    </button>
</form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            {{-- 1. UPLOAD SECTION --}}
            @auth
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <h3 class="text-lg font-bold mb-4 text-gray-800">Share a New Memory</h3>
                <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="title" :value="__('Photo Title')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" placeholder="e.g., Summer at the beach" required />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="image" :value="__('Select Image (Max 2MB) - optional')" />
                            <input id="imageInput" name="image" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>
                    </div>
                    
                    <div>
                        <x-input-label for="caption" :value="__('Description')" />
                        <textarea id="caption" name="caption" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required></textarea>
                    </div>

                    {{-- JS Preview Container --}}
                    <div id="previewContainer" class="hidden">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-xs text-gray-500">Preview:</span>
                            <button type="button" id="removeImage" class="text-xs text-red-500 hover:underline">Remove</button>
                        </div>
                        <img id="imagePreview" src="#" alt="Preview" class="h-40 rounded-lg shadow-md border">
                    </div>

                    <x-primary-button>{{ __('Upload to Gallery') }}</x-primary-button>
                </form>
            </div>

            {{-- 2. FILTER TABS --}}
            <div class="flex justify-center border-b border-gray-200">
                <nav class="-mb-px flex space-x-8">
                    <a href="{{ route('gallery.index') }}" class="{{ !request('filter') ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        All Photos
                    </a>
                    <a href="{{ route('gallery.index', ['filter' => 'mine']) }}" class="{{ request('filter') === 'mine' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        My Uploads
                    </a>
                </nav>
            </div>
            @endauth

            {{-- 3. PHOTO GRID --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($photos as $photo)
                    <div class="bg-white overflow-hidden shadow-lg rounded-xl flex flex-col border border-gray-100 group">
                        <div class="relative overflow-hidden">
                        @if($photo->image_url)
                            <a href="{{ asset('storage/' . $photo->image_url) }}" class="luminous">
                                <img src="{{ asset('storage/' . $photo->image_url) }}" alt="{{ $photo->title }}" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-105">
                            </a>
                        @else
                            <div class="w-full h-64 bg-gray-100 flex items-center justify-center text-gray-400">
                                <span>No image</span>
                            </div>
                        @endif
                    </div>

                        <div class="p-5 flex-grow">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-bold text-lg text-gray-900 leading-tight">{{ $photo->title }}</h4>
                                @auth
                                    @if($photo->user_id === auth()->id())
                                        <form action="{{ route('gallery.destroy', $photo) }}" method="POST" onsubmit="return confirm('Delete this memory?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ $photo->caption }}</p>
                            
                            <div class="pt-4 border-t border-gray-100 flex justify-between items-center text-xs text-gray-500">
                                <span class="flex items-center">
                                    <div class="h-6 w-6 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold mr-2">
                                        {{ strtoupper(substr($photo->user->name ?? 'F', 0, 1)) }}
                                    </div>
                                    {{ $photo->user->name }}
                                </span>
                                <span>{{ $photo->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="mt-4 text-gray-500 text-lg">No photos found in the gallery.</p>
                        @if(request('search'))
                            <a href="{{ route('gallery.index') }}" class="text-indigo-600 hover:underline text-sm mt-2 block">Clear search</a>
                        @endif
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $photos->links() }}
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/luminous-lightbox/2.4.0/luminous-basic.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/luminous-lightbox/2.4.0/Luminous.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Lightbox
            new LuminousGallery(document.querySelectorAll(".luminous"));

            // Image Preview Logic
            const imageInput = document.getElementById('imageInput');
            const previewContainer = document.getElementById('previewContainer');
            const imagePreview = document.getElementById('imagePreview');
            const removeBtn = document.getElementById('removeImage');

            imageInput?.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.setAttribute('src', e.target.result);
                        previewContainer.classList.remove('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            });

            removeBtn?.addEventListener('click', function() {
                imageInput.value = '';
                previewContainer.classList.add('hidden');
                imagePreview.setAttribute('src', '#');
            });
        });
    </script>
</x-app-layout>