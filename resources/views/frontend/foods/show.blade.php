@extends('frontend.layouts.app')

@section('title', $food->name)

@push('styles')
<style>
.carousel-image-wrapper {
    position: relative;
    width: 100%;
    padding-top: 56.25%; /* 16:9 Aspect Ratio */
    max-height: 450px;
    overflow: hidden;
    border-radius: 12px;
    background-color: var(--light-brown);
}

.carousel-image-wrapper img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: contain;
}

#foodImageCarousel {
    border-radius: 12px;
    overflow: hidden;
    background: transparent;
}

.carousel-inner {
    border-radius: 12px;
}

.carousel-item {
    background-color: var(--light-brown);
    height: auto !important;
    min-height: auto !important;
}

.carousel-control-prev,
.carousel-control-next {
    width: 5%;
    background: none;
    opacity: 0.8;
}

.thumbnail-nav {
    border: 2px solid transparent;
    border-radius: 6px;
    transition: border-color 0.3s ease;
}

.thumbnail-nav.active {
    border-color: var(--primary-color);
}
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <!-- รูปภาพและแกลเลอรี่ -->
        <div class="col-lg-8">
            <div class="card shadow-sm h-100 p-2">
                        <div id="foodImageCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($food->images as $index => $image)
                            <div class="carousel-item {{ $image->is_main ? 'active' : '' }}">
                                <div class="carousel-image-wrapper">
                                    <img src="{{ Storage::url($image->image_path) }}" 
                                        class="d-block w-100 rounded-3" 
                                        alt="{{ $food->name }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if($food->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#foodImageCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#foodImageCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- เมนูที่เกี่ยวข้อง -->
        <div class="col-lg-4">
            @if($relatedFoods->isNotEmpty())
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-4" style="color: var(--primary-brown); font-family: var(--font-heading);">เมนูที่คุณอาจสนใจ</h5>
                        <div class="row g-3">
                            @foreach($relatedFoods as $related)
                                <div class="col-12">
                                    <div class="d-flex">
                                        @if($related->primaryImage)
                                            <img src="{{ Storage::url($related->primaryImage->image_path) }}" 
                                                alt="{{ $related->name }}"
                                                style="width: 80px; height: 80px; object-fit: cover;"
                                                class="rounded me-3">
                                        @else
                                            <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                style="width: 80px; height: 80px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-1">
                                                <a href="{{ route('foods.show', $related) }}" 
                                                class="text-decoration-none" style="color: var(--primary-brown);">
                                                    {{ $related->name }}
                                                </a>
                                            </h6>
                                            @if($related->is_recommended)
                                                <span class="badge mb-1" style="background: var(--gradient-success); color: white;">
                                                    <i class="fas fa-thumbs-up me-1"></i>แนะนำ
                                                </span>
                                            @endif
                                            <div>
                                                <strong style="color: var(--primary-orange);">
                                                    ฿{{ number_format($related->price) }}
                                                </strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- รายละเอียด -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                                <h2 class="card-title" style="color: var(--primary-brown); font-family: var(--font-heading);">{{ $food->name }}</h2>
                                @if($food->is_recommended)
                                    <span class="badge" style="background: var(--gradient-success); color: white;">
                                        <i class="fas fa-thumbs-up me-1"></i>แนะนำ
                                    </span>
                                @endif
                            </div>

                            <h3 class="mb-3" style="color: var(--primary-orange); font-family: var(--font-heading);">฿{{ number_format($food->price) }}</h3>

                            <h5 class="mb-3" style="color: var(--primary-brown); font-family: var(--font-heading);">รายละเอียด</h5>
                            <p class="card-text" style="color: var(--text-secondary); line-height: 1.7;">{{ $food->description }}</p>

                            @if($food->ingredients)
                                <h5 class="mb-3" style="color: var(--primary-brown); font-family: var(--font-heading);">ส่วนประกอบหลัก</h5>
                                <p class="card-text" style="color: var(--text-secondary); line-height: 1.7;">{{ $food->ingredients }}</p>
                            @endif

                            @if($food->allergens)
                                <div class="alert alert-warning">
                                    <h6 class="mb-2" style="color: var(--primary-brown);">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        คำเตือนเกี่ยวกับอาหาร
                                    </h6>
                                    <p class="mb-0" style="color: var(--text-secondary);">อาจมีส่วนประกอบที่ก่อให้เกิดภูมิแพ้: {{ $food->allergens }}</p>
                                </div>
                            @endif

                            @if($food->nutrition_info)
                                <h5 class="mb-3" style="color: var(--primary-brown); font-family: var(--font-heading);">ข้อมูลโภชนาการ (ต่อ 1 หน่วยบริโภค)</h5>
                                <div class="row g-2">
                                    @foreach(json_decode($food->nutrition_info, true) as $key => $value)
                                        <div class="col-6">
                                            <div class="border rounded p-2" style="border-color: var(--border-light) !important; background: rgba(245, 230, 211, 0.1);">
                                                <small class="text-muted d-block" style="color: var(--text-muted) !important;">{{ $key }}</small>
                                                <strong style="color: var(--primary-brown);">{{ $value }}</strong>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
