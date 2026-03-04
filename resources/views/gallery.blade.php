@extends('app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/luminous-lightbox/2.4.0/luminous-basic.min.css">

<div class="container py-5">
    <div class="row text-center mb-5">
        <div class="col-md-12">
            <h1 class="display-4 fw-bold">Our Photo Gallery</h1>
            <p class="lead text-muted">Welcome to the Ramirez family collection.</p>
            <hr class="my-4">
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm mb-4 text-center">
            {{ session('success') }}
        </div>
    @endif

    {{-- PROTECTED UPLOAD FORM --}}
@auth
<div class="row mb-5 justify-content-center">
    <div class="col-md-6 text-center">
        <button class="btn btn-primary mb-3 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#uploadForm" aria-expanded="false" aria-controls="uploadForm">
            <i class="bi bi-plus-circle me-1"></i> Add New Photo
        </button>

        <div class="collapse" id="uploadForm">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 text-center">
                    <h5 class="mb-3">Upload to Gallery</h5>
                    <form action="{{ url('/gallery') }}" method="POST" enctype="multipart/form-data">
                        @csrf 
                        <div class="mb-3 text-start">
                            <label class="form-label fw-bold">Photo Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Summer at the beach" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label fw-bold">Select Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label fw-bold">Caption</label>
                            <textarea name="caption" class="form-control" rows="3" placeholder="Describe this memory..." required></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Upload to Gallery</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endauth

    <div class="row mb-4">
        <div class="col-md-6 offset-md-3">
            <form action="{{ url('/gallery') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" 
                       placeholder="Search by title or caption..." 
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-primary">Search</button>
                @if(request('search'))
                    <a href="{{ url('/gallery') }}" class="btn btn-link">Clear</a>
                @endif
            </form>
        </div>
    </div>

    <div class="row">
        @forelse($photos as $photo)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <a href="{{ asset('images/' . $photo->image_url) }}" class="gallery-link">
                        <img src="{{ asset('images/' . $photo->image_url) }}" 
                             class="card-img-top" 
                             alt="{{ $photo->title }}" 
                             style="height: 200px; object-fit: cover; cursor: zoom-in;"
                             onerror="this.onerror=null; this.src='https://placehold.co/600x400?text=No+Image';">
                    </a>
                    
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $photo->title }}</h5>
                        <p class="card-text text-muted small">{{ $photo->caption }}</p>

                        {{-- SHARE SECTION --}}
                        <div class="mt-3 pt-3 border-top">
                            <p class="small text-muted mb-2">Share this photo:</p>
                            <div class="d-flex gap-2">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/gallery')) }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-primary">
                                    Facebook
                                </a>

                                <a href="fb-messenger://share/?link={{ urlencode(url('/gallery')) }}" 
                                   class="btn btn-sm btn-info text-white">
                                    Messenger
                                </a>

                                <button onclick="copyLink('{{ url('/gallery') }}')" 
                                        class="btn btn-sm btn-secondary">
                                    Copy Link
                                </button>
                            </div>
                        </div>
                        
                        {{-- PROTECTED DELETE BUTTON --}}
                        @auth
                        <div class="mt-3">
                            <form action="{{ url('/gallery/' . $photo->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE') 
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                    Delete Photo
                                </button>
                            </form>
                        </div>
                        @endauth
                    </div>

                    <div class="card-footer bg-transparent border-0 pt-0 text-center">
                        <small class="text-secondary small">Added on: {{ $photo->created_at->format('M d, Y') }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">No photos found.</p>
            </div>
        @endforelse
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/luminous-lightbox/2.4.0/Luminous.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const galleryLinks = document.querySelectorAll(".gallery-link");
        if(galleryLinks.length > 0) {
            new LuminousGallery(galleryLinks);
        }
    });

    // Function to handle "Copy Link" button
    function copyLink(url) {
    // Check if the browser supports clipboard API
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(() => {
            alert("Image link copied! 📸\nYou can now paste it in Messenger or Viber.");
        });
    } else {
        // Fallback for non-HTTPS or older browsers
        let textArea = document.createElement("textarea");
        textArea.value = url;
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            alert("Image link copied! 📸");
        } catch (err) {
            console.error('Unable to copy', err);
        }
        document.body.removeChild(textArea);
    }
}
</script>
@endsection