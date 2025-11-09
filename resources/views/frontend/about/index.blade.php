@extends('frontend.layouts.app')

@section('title', 'เกี่ยวกับเรา')

@section('content')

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

.modal-header .modal-title {
    color: var(--light-brown);
    font-weight: 600;
    font-size: 1.5rem;
}

.modal-header .btn-close {
    color: var(--light-brown);
    opacity: 0.8;
    transition: opacity 0.3s ease;
}

.modal-header .btn-close:hover {
    opacity: 1;
}

/* Carousel Styles */
.carousel-image-container {
    height: 60vh;
    background: #000;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.carousel-image-container img {
    max-height: 100%;
    width: auto;
    max-width: 100%;
    object-fit: contain;
}

.carousel-control-prev,
.carousel-control-next {
    width: 10%;
    background: linear-gradient(90deg, rgba(139, 69, 19, 0.3) 0%, transparent 100%);
    border: none;
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.carousel-control-next {
    background: linear-gradient(-90deg, rgba(139, 69, 19, 0.3) 0%, transparent 100%);
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    opacity: 1;
}

/* Thumbnail Navigation */
.carousel-nav {
    background: rgba(255, 248, 220, 0.95);
    border-top: 2px solid rgba(139, 69, 19, 0.1);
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

.carousel-thumb-wrapper:hover {
    border-color: var(--accent-color);
}

.carousel-thumb-wrapper:hover .carousel-thumb {
    transform: scale(1.1);
}

.carousel-thumb-wrapper .carousel-thumb.active {
    border: 2px solid var(--primary-color);
}

/* Description Section */
.gallery-description {
    padding: 1rem 1.5rem;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 0 0 15px 15px;
    border-top: 2px solid rgba(139, 69, 19, 0.1);
}

/* Custom Scrollbar for Thumbnails */
.carousel-nav .overflow-auto::-webkit-scrollbar {
    height: 6px;
}

.carousel-nav .overflow-auto::-webkit-scrollbar-track {
    background: rgba(139, 69, 19, 0.1);
    border-radius: 3px;
}

.carousel-nav .overflow-auto::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 3px;
}

.carousel-nav .overflow-auto::-webkit-scrollbar-thumb:hover {
    background: var(--accent-color);
}
</style>
@endpush


<div class="container py-5">
    <!-- เกี่ยวกับเรา -->
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <img src="{{ $about->image ? asset('storage/' . $about->image) : asset('images/default-about.jpg') }}" 
                 alt="About Us" class="img-fluid rounded shadow">
        </div>
        <div class="col-lg-6">
            <h2 class="mb-4">เกี่ยวกับเรา</h2>
            <div class="about-description">
                {!! nl2br(e($about->description)) !!}
            </div>
            {{-- Stats summary removed per request --}}
        </div>
    </div>

    <!-- แกลเลอรี่ -->
    <div class="gallery-section mb-5">
        <div class="col-12 text-center mb-4">
            <h2>แกลเลอรี่</h2>
            <p class="text-muted">ภาพบรรยากาศและกิจกรรมต่างๆ ของเรา</p>
        </div>

       

        @forelse($galleries as $gallery)
            <div class="gallery-post mb-5">
                <div class="row">
                    <!-- รายละเอียด -->
                    <div class="col-md-5">
                        <div class="gallery-content pe-md-4">
                            <div class="d-flex align-items-center mb-3">
                                <h3 class="mb-0 me-3">{{ $gallery->title }}</h3>
                                @if($gallery->category)
                                    <span class="badge bg-primary">{{ $gallery->category }}</span>
                                @endif
                            </div>
                            
                            @if($gallery->description)
                                <div class="gallery-description mb-4">
                                    <p class="text-muted">{{ $gallery->description }}</p>
                                </div>
                            @endif

                            <div class="gallery-info mb-4">
                                <div class="d-flex align-items-center text-muted mb-2">
                                    <i class="fas fa-images me-2"></i>
                                    <span>{{ ($gallery->image_list ? count($gallery->image_list) : 0) + 1 }} รูปภาพ</span>
                                </div>
                            </div>

                            @if($gallery->image_list)
                                <button type="button" 
                                        class="btn-fun"
                                        data-bs-toggle="modal"
                                        data-bs-target="#galleryModal-{{ $gallery->id }}">
                                    <i class="fas fa-images me-2"></i>
                                    ดูรูปภาพทั้งหมด
                                </button>
                            @endif
                        </div>
                    </div>
                    
                    <!-- รูปภาพหลัก -->
                    <div class="col-md-7">
                        <div class="gallery-main-image position-relative">
                            <img src="{{ asset('storage/' . $gallery->cover_image) }}" 
                                 alt="{{ $gallery->title }}"
                                 class="img-fluid rounded shadow w-100"
                                 style="height: 400px; object-fit: cover;">
                            
                            @if($gallery->image_list)
                                <!-- รูปย่อยแสดงเป็น thumbnails -->
                                <div class="gallery-thumbnails position-absolute bottom-0 start-0 end-0 p-2">
                                    <div class="d-flex gap-2 overflow-auto">
                                        @foreach(array_slice($gallery->image_list, 0, 4) as $key => $image)
                                            <img src="{{ asset('storage/' . $image) }}"
                                                 alt="thumbnail"
                                                 class="thumbnail"
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; cursor: pointer"
                                                 data-bs-toggle="modal"
                                                 data-bs-target="#galleryModal-{{ $gallery->id }}">
                                        @endforeach
                                        @if(count($gallery->image_list) > 4)
                                            <div class="more-images d-flex align-items-center justify-content-center"
                                                 style="width: 60px; height: 60px; background: rgba(0,0,0,0.5); border-radius: 4px; cursor: pointer"
                                                 data-bs-toggle="modal"
                                                 data-bs-target="#galleryModal-{{ $gallery->id }}">
                                                <span class="text-white">+{{ count($gallery->image_list) - 4 }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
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
                                <div class="modal-body bg-light p-0">
                                    <div class="modal-carousel">
                                        <!-- Main Carousel -->
                                        <div id="carousel-{{ $gallery->id }}" class="carousel slide">
                                            <div class="carousel-inner">
                                                <div class="carousel-item active">
                                                    <div class="carousel-image-container">
                                                        <img src="{{ asset('storage/' . $gallery->cover_image) }}" 
                                                             class="d-block w-100" 
                                                             alt="{{ $gallery->title }}">
                                                    </div>
                                                </div>
                                                @foreach($gallery->image_list as $image)
                                                    <div class="carousel-item">
                                                        <div class="carousel-image-container">
                                                            <img src="{{ asset('storage/' . $image) }}" 
                                                                 class="d-block w-100" 
                                                                 alt="{{ $gallery->title }}">
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                        <!-- Carousel Navigation -->
                                        <div class="carousel-nav mt-3 px-3">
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
                                        </div>
                                    </div>

                                    <!-- Image Caption -->
                                    @if($gallery->description)
                                        <div class="mt-3">
                                            <p class="text-muted">{{ $gallery->description }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fas fa-images fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">ยังไม่มีรูปภาพในแกลเลอรี่</h5>
                <p class="text-muted">โปรดติดตามภาพกิจกรรมของเราเร็วๆ นี้</p>
            </div>
        @endforelse

        <div class="col-12 text-center mt-3">
            <a href="{{ route('gallery') }}" class="btn btn-fun">
                <i class="fas fa-images me-2"></i>ดูรูปภาพทั้งหมด
            </a>
        </div>
    </div>

    
@endsection

