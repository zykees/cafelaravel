@extends('frontend.layouts.app')

@section('title', 'เมนูอาหารและเครื่องดื่ม')

@section('content')
<!-- Foods Section (uses home-style cards, arranged like activities index) -->
<div class="foods-section">
    <div class="container py-5">
        <div class="text-center mb-5 fade-in">
            <div class="card shadow-sm" style="background: linear-gradient(135deg, var(--primary-cream) 0%, #fff 100%); border: 1px solid var(--border-light); border-radius: var(--radius-lg); padding: 2rem; margin: 0 auto; max-width: 600px;">
                <h2 class="text-gradient mb-3">
                    <i class="fas fa-utensils text-success"></i> เมนูแนะนำ <i class="fas fa-utensils text-success"></i>
                </h2>
                <p class="text-secondary-fun mb-0">เลือกเมนูอร่อยสำหรับน้องๆ ในทริปท่องเที่ยว</p>
            </div>
        </div>

        <div class="activity-grid">
            @forelse($foods as $food)
                <div class="card-fun food-card fade-in" data-delay="{{ $loop->index * 200 }}">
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
                        @if($food->is_recommended)
                            <div class="badge-fun position-absolute" style="top: 10px; left: 10px;">
                                <i class="fas fa-star me-1"></i> แนะนำ
                            </div>
                        @endif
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

        @if($foods->hasPages())
            <div class="mt-5 fade-in">
                <div class="d-flex justify-content-center">
                    <div class="card-fun" style="background: linear-gradient(135deg, var(--primary-cream) 0%, #fff 100%); padding: 1rem;">
                        {{ $foods->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
/* small hover polish kept */
.card-fun { transition: transform 0.25s ease, box-shadow 0.25s ease; }
.card-fun:hover { transform: translateY(-6px); box-shadow: var(--shadow-xl); }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // If a global IntersectionObserver isn't present on this page,
    // gently reveal any elements using the .fade-in helper so cards are visible.
    const els = Array.from(document.querySelectorAll('.fade-in'));
    if (!els.length) return;

    els.forEach((el, idx) => {
        const delay = (parseInt(el.getAttribute('data-delay')) || 0) + (idx * 60);
        setTimeout(() => el.classList.add('visible'), delay);
    });
});
</script>
@endpush
