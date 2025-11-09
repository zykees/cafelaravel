@extends('frontend.layouts.app')

@section('title', 'กิจกรรมทั้งหมด')

{{-- Search UI removed per request --}}

@section('content')
<!-- กิจกรรมทั้งหมด Section -->
<div class="activities-section">
    <div class="container py-5">
        <!-- หัวข้อกิจกรรมยอดนิยม -->
        <div class="text-center mb-5 fade-in">
            <div class="card shadow-sm" style="background: linear-gradient(135deg, var(--primary-cream) 0%, #fff 100%); border: 1px solid var(--border-light); border-radius: var(--radius-lg); padding: 2rem; margin: 0 auto; max-width: 600px;">
                <h2 class="text-gradient mb-3">
                    <i class="fas fa-star text-warning"></i> กิจกรรมยอดนิยม <i class="fas fa-star text-warning"></i>
                </h2>
                <p class="text-secondary-fun mb-0">เลือกกิจกรรมสุดพิเศษสำหรับน้องๆ</p>
            </div>
        </div>

        {{-- Search removed from activities listing per request --}}

        <!-- แสดงรายการกิจกรรม -->
        <div class="activity-grid">
            @forelse($activities as $activity)
                <div class="card-activity fade-in" data-delay="{{ $loop->index * 100 }}">
                    <div class="position-relative">
                        @if($activity->primaryImage)
                            <img src="{{ Storage::url($activity->primaryImage->image_path) }}"
                                 class="card-img-top" alt="{{ $activity->name }}"
                                 style="height: 200px; object-fit: cover; border-radius: var(--radius-lg) var(--radius-lg) 0 0;">
                        @else
                            <div class="card-img-top bg-gradient-3 d-flex align-items-center justify-content-center"
                                 style="height: 200px; border-radius: var(--radius-lg) var(--radius-lg) 0 0;">
                                <i class="fas fa-image fa-3x text-white"></i>
                            </div>
                        @endif
                        @if($activity->is_recommended)
                            <div class="badge-fun position-absolute" style="top: 10px; left: 10px;">
                                <i class="fas fa-crown me-1"></i> ยอดนิยม
                            </div>
                        @endif
                        <!-- badge-price removed as requested -->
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
                <div class="col-12 text-center py-5 fade-in">
                    <div class="card-fun" style="background: linear-gradient(135deg, var(--primary-cream) 0%, #fff 100%);">
                        <i class="fas fa-search fa-4x mb-4" style="color: var(--primary-caramel);"></i>
                        <h4 style="color: var(--primary-brown); font-family: var(--font-heading);">
                            <i class="fas fa-frown me-2"></i> ไม่พบกิจกรรมที่ค้นหา
                        </h4>
                        @if(request('search'))
                            <p class="mb-3" style="color: var(--primary-caramel); font-family: var(--font-body);">ลองค้นหาด้วยคำอื่น หรือ</p>
                            <a href="{{ route('activities.index') }}" class="btn-fun">
                                <i class="fas fa-redo me-2"></i> ดูกิจกรรมทั้งหมด
                            </a>
                        @else
                            <p style="color: var(--primary-caramel); font-family: var(--font-body);">กรุณาติดต่อเจ้าหน้าที่</p>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>        <!-- Pagination -->
        @if($activities->hasPages())
            <div class="mt-5 fade-in">
                <div class="d-flex justify-content-center">
                    <div class="card-fun" style="background: linear-gradient(135deg, var(--primary-cream) 0%, #fff 100%); padding: 1rem;">
                        {{ $activities->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Scroll Animation Observer (เหมือนหน้าแรก)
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
    document.querySelectorAll('.fade-in').forEach(el => {
        observer.observe(el);
    });
    
    // Search input animation
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        // Neutralize the focus/blur scaling for the search wrapper - keep layout stable
        searchInput.addEventListener('focus', function(e) {
            try { this.parentElement.style.transform = 'none'; } catch (err) {}
        });

        searchInput.addEventListener('blur', function(e) {
            try { this.parentElement.style.transform = 'none'; } catch (err) {}
        });
    }
});
</script>
@endpush
