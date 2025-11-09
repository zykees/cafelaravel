@extends('frontend.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kids-style-v2.css') }}">
@endpush

@section('content')
<!-- Hero Section แบบใหม่ที่สวยงาม -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-6 hero-content">
                <div class="hero-badge mb-3">
                    <i class="fas fa-graduation-cap me-2"></i>
                    ระบบจองทัศนศึกษา
                </div>
                <h1 class="hero-title mb-4" style="color: white; text-shadow: 2px 2px 8px rgba(0,0,0,0.3);">
                    <i class="fas fa-star text-warning"></i> ทัศนศึกษา<br>แสนสนุก! <i class="fas fa-heart text-danger"></i>
                </h1>
                <p class="hero-subtitle mb-4">
                    พาน้องๆ เรียนรู้และสนุกสนานไปกับกิจกรรมที่น่าตื่นเต้น<br>
                    ประสบการณ์ที่ไม่เหมือนใครรออยู่! <i class="fas fa-sparkles text-warning"></i>
                </p>
                <div class="hero-buttons d-flex gap-3">
                    <a href="{{ route('activities.index') }}" class="btn-fun flex-fill text-center wiggle-animation">
                        <i class="fas fa-shapes me-2"></i> ดูกิจกรรม
                    </a>
                    <a href="{{ route('bookings.create') }}" class="btn-secondary flex-fill text-center wiggle-animation">
                        <i class="fas fa-calendar-plus me-2"></i> จองเลย!
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-image-container">
                    @if(isset($about) && $about->hero_image)
                        <div class="hero-image float-animation">
                            <img loading="lazy" src="{{ Storage::url($about->hero_image) }}"
                                 alt="Hero image" 
                                 class="img-fluid rounded"
                                 style="max-height:420px; width:100%; object-fit:cover;">
                        </div>
                    @else
                        <div class="hero-image float-animation">
                            <!-- แสดงไอคอนแทนรูปภาพที่มีข้อความ -->
                            <div class="hero-placeholder-icon">
                                <i class="fas fa-graduation-cap fa-8x text-white"></i>
                            </div>
                        </div>
                    @endif
                    <!-- Decorative Elements -->
                    <div class="hero-decorations">
                        <div class="decoration-item decoration-1">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="decoration-item decoration-2">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="decoration-item decoration-3">
                            <i class="fas fa-music"></i>
                        </div>
                        <div class="decoration-item decoration-4">
                            <i class="fas fa-palette"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- กิจกรรมยอดนิยม -->
<div class="activities-section">
    <div class="container my-5">
        <div class="text-center mb-5 fade-in">
            <h2 class="text-gradient">
                <i class="fas fa-star text-warning"></i> กิจกรรมยอดนิยม <i class="fas fa-star text-warning"></i>
            </h2>
            <p class="text-secondary-fun">เลือกกิจกรรมสุดพิเศษสำหรับน้องๆ</p>
        </div>
        
        <div class="activity-grid">
            @forelse($recommendedActivities as $activity)
                <div class="card-activity fade-in" data-delay="{{ $loop->index * 200 }}">
                    <div class="position-relative">
                        @if($activity->primaryImage)
                       <img loading="lazy" src="{{ Storage::url($activity->primaryImage->image_path) }}" 
                           class="card-img-top" alt="{{ $activity->name }}"
                           style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-gradient-3 d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="fas fa-image fa-3x text-white"></i>
                            </div>
                        @endif
                        <div class="badge-fun position-absolute" style="top: 10px; left: 10px;">
                            <i class="fas fa-crown me-1"></i> ยอดนิยม
                        </div>
                    </div>
                    
                    <div class="p-fun">
                        <h5 class="text-primary-fun">{{ $activity->name }}</h5>
                        <p class="text-secondary">{{ Str::limit($activity->description, 80) }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="badge-price">
                                <i class="fas fa-coins me-1"></i> ฿{{ number_format($activity->price) }}
                            </div>
                            <div class="text-info">
                                <i class="fas fa-clock me-1"></i> {{ $activity->duration ?? '30' }} นาที
                            </div>
                        </div>
                        
                        <a href="{{ route('activities.show', $activity) }}" 
                           class="btn-secondary w-100 mt-3">
                            <i class="fas fa-search me-2"></i> ดูรายละเอียด
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h4 class="text-secondary">
                        <i class="fas fa-search me-2"></i> ยังไม่มีกิจกรรมยอดนิยม
                    </h4>
                    <p>กรุณาติดต่อเจ้าหน้าที่</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('activities.index') }}" class="btn-fun">
                <i class="fas fa-th-large me-2"></i> ดูกิจกรรมทั้งหมด
            </a>
        </div>
    </div>
</div>

<!-- อาหารแนะนำ -->
<div class="foods-section">
    <div class="container my-5">
        <div class="text-center mb-5 fade-in">
            <h2 class="text-gradient">
                <i class="fas fa-utensils text-success"></i> อาหารแนะนำ <i class="fas fa-utensils text-success"></i>
            </h2>
            <p class="text-secondary-fun">เมนูอร่อยสำหรับน้องๆ ในทริปท่องเที่ยว</p>
        </div>
        
        <div class="row">
            @forelse($recommendedFoods as $food)
                <div class="col-lg-4 col-md-6 mb-4 fade-in" data-delay="{{ $loop->index * 200 }}">
                    <div class="card-fun food-card">
                        <div class="position-relative">
                            @if($food->primaryImage)
                          <img loading="lazy" src="{{ Storage::url($food->primaryImage->image_path) }}" 
                              class="card-img-top rounded-fun" alt="{{ $food->name }}"
                              style="height: 220px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-gradient-success d-flex align-items-center justify-content-center rounded-fun" 
                                     style="height: 220px;">
                                    <i class="fas fa-utensils fa-3x text-white"></i>
                                </div>
                            @endif
                            <div class="badge-fun position-absolute" style="top: 10px; left: 10px;">
                                <i class="fas fa-star me-1"></i> แนะนำ
                            </div>
                            @if($food->is_vegetarian)
                                <div class="badge bg-success position-absolute" style="top: 10px; right: 10px;">
                                    <i class="fas fa-leaf me-1"></i> มังสวิรัติ
                                </div>
                            @endif
                        </div>
                        
                        <div class="p-fun">
                            <h5 class="text-primary-fun">{{ $food->name }}</h5>
                            <p class="text-secondary">{{ Str::limit($food->description, 80) }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="badge-price">
                                    <i class="fas fa-coins me-1"></i> ฿{{ number_format($food->price) }}
                                </div>
                                @if($food->category)
                                    <div class="text-info">
                                        <i class="fas fa-tag me-1"></i> {{ $food->category->name }}
                                    </div>
                                @endif
                            </div>
                            
                            @if($food->ingredients && count(explode(',', $food->ingredients)) > 0)
                                <div class="ingredients-tags mb-3">
                                    @foreach(array_slice(explode(',', $food->ingredients), 0, 3) as $ingredient)
                                        <span class="badge bg-light text-dark me-1 mb-1">
                                            {{ trim($ingredient) }}
                                        </span>
                                    @endforeach
                                    @if(count(explode(',', $food->ingredients)) > 3)
                                        <span class="badge bg-secondary">+{{ count(explode(',', $food->ingredients)) - 3 }}</span>
                                    @endif
                                </div>
                            @endif
                            
                            <a href="{{ route('foods.show', $food) }}" 
                               class="btn-secondary w-100">
                                <i class="fas fa-eye me-2"></i> ดูรายละเอียด
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h4 class="text-secondary">
                        <i class="fas fa-utensils me-2"></i> ยังไม่มีอาหารแนะนำ
                    </h4>
                    <p>กรุณาติดต่อเจ้าหน้าที่เพื่อสอบถามเมนูอาหาร</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('foods.index') }}" class="btn-fun">
                <i class="fas fa-th-large me-2"></i> ดูเมนูอาหารทั้งหมด
            </a>
        </div>
    </div>
</div>

<!-- ข่าวสารล่าสุด -->
<div class="news-section">
    <div class="container my-5">
        <div class="text-center mb-5 fade-in">
            <h2 class="text-gradient">
                <i class="fas fa-newspaper me-2"></i> ข่าวสารล่าสุด
            </h2>
            <p class="text-secondary-fun">อัพเดทข่าวสารและกิจกรรมของเรา</p>
        </div>
        
        <div class="row">
            @forelse($latestNews as $news)
                <div class="col-md-4 mb-4 fade-in" data-delay="{{ $loop->index * 200 }}">
                    <div class="card-fun">
                        <div class="position-relative">
                            @if($news->primaryImage)
                          <img loading="lazy" src="{{ Storage::url($news->primaryImage->image_path) }}" 
                              class="card-img-top rounded-fun" alt="{{ $news->title }}"
                              style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-gradient-4 d-flex align-items-center justify-content-center rounded-fun" 
                                     style="height: 200px;">
                                    <i class="fas fa-newspaper fa-3x text-white"></i>
                                </div>
                            @endif
                            <div class="badge-fun position-absolute" style="top: 10px; right: 10px;">
                                <i class="fas fa-calendar-alt me-1"></i> {{ $news->created_at->format('d M') }}
                            </div>
                        </div>
                        
                        <div class="p-fun">
                            <h5 class="text-primary-fun">{{ $news->title }}</h5>
                            <p class="text-secondary">{{ Str::limit($news->content, 100) }}</p>
                            
                            <a href="{{ route('news.show', $news) }}" 
                               class="btn-secondary w-100">
                                <i class="fas fa-book-open me-2"></i> อ่านต่อ
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h4 class="text-secondary">
                        <i class="fas fa-newspaper me-2"></i> ยังไม่มีข่าวสาร
                    </h4>
                    <p>กรุณาติดต่อเจ้าหน้าที่</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center">
            <a href="{{ route('news.index') }}" class="btn-fun">
                <i class="fas fa-list me-2"></i> ดูข่าวสารทั้งหมด
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Scroll Animation Observer
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const delay = element.getAttribute('data-delay') || 0;
                
                setTimeout(() => {
                    element.classList.add('visible');
                }, delay);
                
                observer.unobserve(element);
            }
        });
    }, observerOptions);
    
    // Observe all animation elements
    document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right').forEach(el => {
        observer.observe(el);
    });
    
    // Add floating animation to elements
    const floatingElements = document.querySelectorAll('.floating-element');
    floatingElements.forEach((element, index) => {
        element.style.animationDelay = `${index * 0.5}s`;
        element.style.fontSize = '2rem';
    });
    
    // Add hover effects to cards - ไม่ต้องใช้ JavaScript เพราะใช้ CSS แล้ว
    
    // เพิ่ม preload class สำหรับ elements ที่ต้องการให้แสดงทันที
    document.querySelectorAll('.hero-section .fade-in, .text-center.mb-5.fade-in').forEach(el => {
        el.classList.add('preload');
    });
    
    // ปรับปรุง hover effects
    document.querySelectorAll('.card-activity, .card-fun').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
            this.style.transform = 'translateY(-15px) scale(1.04)';
            this.style.boxShadow = '0 25px 50px -12px rgba(0, 0, 0, 0.25)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';
        });
    });
});
</script>
@endpush
