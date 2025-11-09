@extends('frontend.layouts.app')

@section('title', 'แกลเลอรี่')

@push('styles')
<style>
/* Gallery Modal Styles */
.modal-content {
    background: rgba(255, 248, 220, 0.98);
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(139, 69, 19, 0.2);
}

.modal-header {
    border-bottom: 2px solid rgba(139, 69, 19, 0.1);
    background: linear-gradient(to right, var(--primary-color), var(--accent-color));
    border-radius: 15px 15px 0 0;
    padding: 1rem 1.5rem;
}

.carousel-image-container {
    height: 70vh;
    background: #000;
    position: relative;
    width: 100%;
    overflow: hidden;
}

.carousel-image-container img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
}

.carousel-nav {
    background: rgba(255, 248, 220, 0.95);
    border-top: 2px solid rgba(139, 69, 19, 0.1);
    padding: 1rem;
}

.carousel-thumb-wrapper {
    flex: 0 0 100px;
    height: 70px;
    border-radius: 8px;
    overflow: hidden;
    border: 2px solid transparent;
    transition: all 0.3s ease;
    cursor: pointer;
}

.carousel-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-card {
    transition: all 0.3s ease;
    cursor: pointer;
    border-radius: 15px;
    overflow: hidden;
}

.gallery-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(139, 69, 19, 0.15);
}

/* Make gallery cards pop from the warm page background */
.gallery-card {
    background: var(--bg-primary); /* white */
    border: 1px solid rgba(166,139,91,0.12);
    box-shadow: 0 8px 28px rgba(107,68,35,0.10);
}

.gallery-card .p-3 {
    background: transparent;
}

/* Slight separation between image and content */
.gallery-card .position-relative img {
    display: block;
    border-bottom: 1px solid rgba(0,0,0,0.03);
}

/* Overlay button contrast and depth */
.gallery-card .btn-fun {
    box-shadow: 0 8px 20px rgba(107,68,35,0.18);
    padding: 0.5rem 1rem;
    border-radius: 28px;
}

/* Improve text contrast inside the card */
.gallery-card h5 {
    color: var(--text-primary);
    margin-bottom: .5rem;
}
.gallery-card p.text-muted {
    color: var(--text-muted);
}

@media (max-width: 576px) {
    .gallery-card .btn-fun {
        width: calc(100% - 24px);
        left: 12px !important;
        right: 12px !important;
        bottom: 12px !important;
        position: absolute !important;
        display: inline-flex;
        justify-content: center;
    }
}

.modal-dialog {
    max-width: 90%;
}
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2>แกลเลอรี่</h2>
        <p class="text-muted">ภาพบรรยากาศและกิจกรรมต่างๆ ของเรา</p>
    </div>
    
    @if($galleries->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-images fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">ยังไม่มีรูปภาพในแกลเลอรี่</h5>
            <p class="text-muted">โปรดติดตามภาพกิจกรรมของเราเร็วๆ นี้</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($galleries as $gallery)
                <div class="col-md-4">
                    <div class="gallery-card h-100 shadow-sm">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $gallery->cover_image) }}" 
                                 alt="{{ $gallery->title }}"
                                 class="img-fluid w-100"
                                 style="height: 250px; object-fit: cover;">
                            
                            @if($gallery->image_list && count($gallery->image_list) > 0)
                                <button type="button" 
                                        class="btn-fun position-absolute bottom-0 end-0 m-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#galleryModal-{{ $gallery->id }}">
                                    <i class="fas fa-images me-2"></i>
                                    ดูรูปภาพทั้งหมด ({{ count($gallery->image_list) + 1 }})
                                </button>
                            @endif
                        </div>
                        <div class="p-3">
                            <h5>{{ $gallery->title }}</h5>
                            @if($gallery->description)
                                <p class="text-muted mb-0">{{ Str::limit($gallery->description, 100) }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Modal -->
                    @if($gallery->image_list)
                        <div class="modal fade" id="galleryModal-{{ $gallery->id }}" tabindex="-1">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ $gallery->title }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-0">
                                        <div id="carousel-{{ $gallery->id }}" class="carousel slide">
                                            <div class="carousel-inner">
                                                <div class="carousel-item active">
                                                    <div class="carousel-image-container">
                                                        <img src="{{ asset('storage/' . $gallery->cover_image) }}" 
                                                             alt="{{ $gallery->title }}">
                                                    </div>
                                                </div>
                                                @foreach($gallery->image_list as $image)
                                                    <div class="carousel-item">
                                                        <div class="carousel-image-container">
                                                            <img src="{{ asset('storage/' . $image) }}" 
                                                                 alt="{{ $gallery->title }}">
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <button class="carousel-control-prev" type="button" 
                                                    data-bs-target="#carousel-{{ $gallery->id }}" 
                                                    data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon"></span>
                                            </button>
                                            <button class="carousel-control-next" type="button" 
                                                    data-bs-target="#carousel-{{ $gallery->id }}" 
                                                    data-bs-slide="next">
                                                <span class="carousel-control-next-icon"></span>
                                            </button>

                                            <!-- Thumbnails -->
                                            <div class="carousel-nav">
                                                <div class="d-flex gap-2 overflow-auto py-2">
                                                    <div class="carousel-thumb-wrapper">
                                                        <img src="{{ asset('storage/' . $gallery->cover_image) }}"
                                                             class="carousel-thumb active"
                                                             data-bs-target="#carousel-{{ $gallery->id }}"
                                                             data-bs-slide-to="0">
                                                    </div>
                                                    @foreach($gallery->image_list as $key => $image)
                                                        <div class="carousel-thumb-wrapper">
                                                            <img src="{{ asset('storage/' . $image) }}"
                                                                 class="carousel-thumb"
                                                                 data-bs-target="#carousel-{{ $gallery->id }}"
                                                                 data-bs-slide-to="{{ $key + 1 }}">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>

                                        @if($gallery->description)
                                            <div class="p-3">
                                                <p class="text-muted mb-0">{{ $gallery->description }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $galleries->links() }}
        </div>
    @endif
</div>
@endsection