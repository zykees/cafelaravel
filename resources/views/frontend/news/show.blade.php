@extends('frontend.layouts.app')

@push('styles')
<style>
.news-content {
    position: relative;
    z-index: 1;
    padding-top: 76px; /* เพิ่มระยะห่างจาก navbar */
}

.navbar {
    position: fixed !important;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1030;
}

main {
    position: relative;
    z-index: 1;
}

/* News header styling with warm theme */
.news-header {
    background: var(--gradient-primary);
    color: var(--text-white);
    padding: 2rem 0;
    margin-bottom: 2rem;
    border-radius: var(--radius-lg);
    box-shadow: 0 4px 20px rgba(160,103,58,0.15);
}

/* Carousel styling */
.carousel {
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.carousel-item img {
    border-radius: var(--radius-lg);
    height: 400px;
    object-fit: cover;
}

/* Content styling */
.news-content-body {
    background: white;
    padding: 2rem;
    border-radius: var(--radius-lg);
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    margin-bottom: 2rem;
}

.news-title {
    color: var(--primary-caramel);
    font-family: 'Itim', cursive;
    font-size: 2.5rem;
    font-weight: 600;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.news-meta {
    color: var(--text-muted);
    font-size: 1rem;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--border-light);
}

.news-content-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--text-dark);
}

.news-content-text p {
    margin-bottom: 1.5rem;
}

/* Button styling */
.btn-back {
    background: var(--gradient-secondary);
    border: none;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: var(--radius-md);
    font-weight: 500;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-back:hover {
    background: var(--gradient-primary);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(160,103,58,0.25);
    color: white;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .news-content {
        padding-top: 60px;
    }
    
    .news-title {
        font-size: 2rem;
    }
    
    .news-content-body {
        padding: 1.5rem;
        margin: 0 1rem 2rem 1rem;
    }
    
    .carousel-item img {
        height: 250px;
    }
}
</style>
@endpush

@section('content')
<div class="news-content">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
        @if($news->images->count() > 0)
            <div id="newsImageCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    @foreach($news->images as $index => $image)
                        <button type="button" 
                                data-bs-target="#newsImageCarousel" 
                                data-bs-slide-to="{{ $index }}" 
                                @if($image->is_primary) class="active" aria-current="true" @endif
                                aria-label="Slide {{ $index + 1 }}">
                        </button>
                    @endforeach
                </div>
                <div class="carousel-inner">
                    @foreach($news->images as $index => $image)
                        <div class="carousel-item @if($image->is_primary) active @endif">
                            <img src="{{ Storage::url($image->image_path) }}" 
                                 class="d-block w-100"
                                 alt="{{ $news->title }}">
                        </div>
                    @endforeach
                </div>
                @if($news->images->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#newsImageCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#newsImageCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                @endif
            </div>
        @endif

        <div class="news-content-body">
            <h1 class="news-title">{{ $news->title }}</h1>
            
            <div class="news-meta">
                <i class="far fa-calendar-alt me-2"></i>
                {{ $news->publish_at->format('d/m/Y') }}
            </div>

            <div class="news-content-text">
                {!! nl2br(e($news->content)) !!}
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('news.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                กลับไปหน้าข่าวทั้งหมด
            </a>
        </div>
            </div>
        </div>
    </div>
</div>
@endsection
