@extends('app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/luminous-lightbox/2.4.0/luminous-basic.min.css">

<style>
    /* Custom Styles */
    .bg-soft-secondary {
        background-color: #f8f9fa;
        color: #6c757d;
    }
    
    .gallery-card {
        transition: all 0.3s ease;
    }
    
    .gallery-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }

    .luminous img {
        cursor: zoom-in;
    }

    /* Position the delete button neatly */
    .delete-btn-wrapper {
        opacity: 0.6;
        transition: opacity 0.2s;
    }
    .delete-btn-wrapper:hover {
        opacity: 1;
    }
</style>

<div class="container py-5">
    {{-- Header Section --}}
    <div class="row text-center mb-5">
        <div class="col-md-12">
            <h1 class="display-4 fw-bold">Our Photo Gallery</h1>
            <p class="lead text-muted">Welcome to the Ramirez family collection.</p>
            <hr class="my-4 mx-auto w-25">
        </div>
    </div>

    {{-- Success/Error Alerts --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm mb-4 text-center border-0">
            {{ session('success') }}
        </div>
    @endif

    {{-- 1. UPLOAD SECTION --}}
    @auth
    <div class="row mb-5 justify-content-center">
        <div class="col-md-6 text-center">
            <button class="btn btn-primary mb-3 shadow-sm px-4" type="button" data-bs-toggle="collapse" data-bs-target="#uploadForm">
                <i class="bi bi-plus-circle me-1"></i> Add New Photo
            </button>

            <div class="collapse @if($errors->any()) show @endif" id="uploadForm">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 text-center">
                        <h5 class="mb-3 fw-bold">Upload to Gallery</h5>
                        <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf 
                            <div class="mb-3 text-start">
                                <label class="form-label fw-bold">Photo Title</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Summer at the beach" required>
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3 text-start">
                                <label class="form-label fw-bold">Select Image</label>
                                <input type="file" name="image" id="imageInput" class="form-control @error('image') is-invalid @enderror" accept="image/*" required>
    
               {{-- Preview Container --}}
                  <div id="previewContainer" class="mt-3 d-none">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                  <p class="small text-muted mb-0">Preview:</p>
                  <button type="button" id="removeImage" class="btn btn-sm text-danger p-0" style="font-size: 0.75rem;">
                <i class="bi bi-x-circle"></i> Remove
                 </button>
            </div>
        <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail shadow-sm" style="max-height: 200px; width: auto; display: block;">
      </div>
    
       <small class="text-muted d-block mt-1">Max size: 2MB</small>
      @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
     </div>
                         </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. FILTER SECTION --}}
    <div class="row mb-4">
        <div class="col-md-12 text-center">
            <div class="btn-group shadow-sm" role="group">
                <a href="{{ route('gallery.index') }}" 
                   class="btn {{ !request('filter') ? 'btn-primary' : 'btn-outline-primary' }}">
                    All Family Photos
                </a>
                <a href="{{ route('gallery.index', ['filter' => 'mine']) }}" 
                   class="btn {{ request('filter') === 'mine' ? 'btn-primary' : 'btn-outline-primary' }}">
                    My Photos
                </a>
            </div>
        </div>
    </div>
    @endauth

    {{-- 3. SEARCH SECTION --}}
    <div class="row mb-4">
        <div class="col-md-6 offset-md-3">
            <form action="{{ route('gallery.index') }}" method="GET" class="d-flex gap-2">
                @if(request('filter'))
                    <input type="hidden" name="filter" value="{{ request('filter') }}">
                @endif
                <input type="text" name="search" class="form-control shadow-sm" placeholder="Search photos..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-secondary shadow-sm">Search</button>
            </form>
        </div>
    </div>

    {{-- 4. PHOTO GRID SECTION --}}
<div class="row g-4">
    @forelse($photos as $photo)
        <div class="col-md-4">
            <div class="card gallery-card h-100 shadow-sm border-0">
                {{-- The Photo --}}
                <a href="{{ asset('storage/' . $photo->image_path) }}" class="luminous">
                    <img src="{{ asset('storage/' . $photo->image_path) }}" class="card-img-top" alt="{{ $photo->title }}" style="height: 250px; object-fit: cover;">
                </a>

                <div class="card-body">
                    <h5 class="card-title fw-bold text-dark">{{ $photo->title }}</h5>
                    <p class="card-text text-muted small">{{ $photo->caption }}</p>
                </div>

                {{-- CARD FOOTER --}}
                <div class="card-footer bg-light border-0 pt-3 pb-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2 shadow-sm" 
                             style="width: 35px; height: 35px; font-size: 0.8rem; font-weight: bold; flex-shrink: 0;">
                            {{ strtoupper(substr($photo->user->name ?? 'F', 0, 1)) }}
                        </div>
                        
                        <div class="flex-grow-1 min-width-0">
                            <h6 class="mb-0 small fw-bold text-dark text-truncate">
                                {{ $photo->user->name ?? 'Family Member' }}
                            </h6>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-soft-secondary border fw-normal" style="font-size: 0.65rem;">
                                    Member since {{ $photo->user->created_at->format('Y') }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="text-end ps-2">
                            <small class="text-muted d-block mb-1" style="font-size: 0.7rem; white-space: nowrap;">
                                {{ $photo->created_at->diffForHumans() }}
                            </small>
                            
                            @if(auth()->id() === $photo->user_id)
                                <div class="delete-btn-wrapper">
                                    <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf 
    
                              {{-- Photo Title --}}
                             <div class="mb-3 text-start">
                         <label class="form-label fw-bold">Photo Title</label>
                     <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                     value="{{ old('title') }}" placeholder="e.g., Summer at the beach" required>
                  @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                 </div>

               {{-- Caption --}}
            <div class="mb-3 text-start">
           <label class="form-label fw-bold">Caption</label>
           <textarea name="caption" class="form-control @error('caption') is-invalid @enderror" 
         rows="3" placeholder="Describe this memory..." required>{{ old('caption') }}
        </textarea>
          @error('caption') <div class="invalid-feedback">{{ $message }}
          </div> 
          @enderror
    </div>

    {{-- Image Selection + Preview --}}
    <div class="mb-3 text-start">
        <label class="form-label fw-bold">Select Image</label>
        <input type="file" name="image" id="imageInput" class="form-control @error('image') is-invalid @enderror" 
               accept="image/*" required>
        
        <div id="previewContainer" class="mt-3 d-none">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <p class="small text-muted mb-0">Preview:</p>
                <button type="button" id="removeImage" class="btn btn-sm text-danger p-0" style="font-size: 0.75rem;">
                    <i class="bi bi-x-circle"></i> Remove
                </button>
            </div>
            <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail shadow-sm" style="max-height: 200px; width: auto;">
        </div>
        
        <small class="text-muted d-block mt-1">Max size: 2MB</small>
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Submit Button --}}
    <div class="d-grid mt-4">
        <button type="submit" class="btn btn-success shadow-sm">
            <i class="bi bi-cloud-arrow-up me-1"></i> Upload to Gallery
        </button>
    </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        {{-- EMPTY STATE --}}
        <div class="col-12 text-center py-5">
            <i class="bi bi-camera text-muted opacity-25" style="font-size: 4rem;"></i>
            <p class="text-muted mt-3">
                @if(request('filter') === 'mine')
                    You haven't shared any memories yet.
                @elseif(request('search'))
                    No memories match your search "{{ request('search') }}".
                    <br>
                    <a href="{{ route('gallery.index') }}" class="small text-decoration-none mt-2 d-inline-block">Clear search and view all</a>
                @else
                    No memories found. Time to add some!
                @endif
            </p>
        </div>
    @endforelse
</div> 

<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const removeBtn = document.getElementById('removeImage');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                // Set the image source to the file data
                imagePreview.setAttribute('src', e.target.result);
                // Unhide the container
                previewContainer.classList.remove('d-none');
            }

            reader.readAsDataURL(file);
        }
    });

    // Clear the selection if "Remove" is clicked
    removeBtn.addEventListener('click', function() {
        imageInput.value = '';
        previewContainer.classList.add('d-none');
        imagePreview.setAttribute('src', '#');
    });
});
</script>