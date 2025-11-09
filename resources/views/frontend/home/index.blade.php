@extends('frontend.layouts.app')

@section('title', 'หน้าแรก')

@section('content')
<!-- Hero Section -->
<section class="hero bg-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4">ยินดีต้อนรับสู่ {{ config('app.name') }}</h1>
                <p class="lead">สถานที่พักผ่อนและทำกิจกรรมที่ดีที่สุดในย่านนี้</p>
                <a href="{{ route('activities.index') }}" class="btn btn-primary btn-lg">
                    ดูกิจกรรมทั้งหมด
                </a>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('images/hero.jpg') }}" alt="Hero Image" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<!-- Featured Activities Section -->
<section class="featured-activities py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">กิจกรรมแนะนำ</h2>
        <div class="row">
            @forelse($featuredActivities as $activity)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        @if($activity->image)
                            <img src="{{ Storage::url($activity->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $activity->name }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-secondary" style="height: 200px;"></div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $activity->name }}</h5>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-primary fw-bold">฿{{ number_format($activity->price, 2) }}</span>
                                <span class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $activity->duration }} นาที
                                </span>
                            </div>
                            <p class="card-text">{{ Str::limit($activity->description, 100) }}</p>
                            <a href="{{ route('activities.show', $activity) }}" class="btn btn-primary w-100">
                                รายละเอียดเพิ่มเติม
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">ไม่มีกิจกรรมแนะนำในขณะนี้</p>
                </div>
            @endforelse
        </div>
    </div>
</section>



<!-- Recommended Foods Section -->
<section class="recommended-foods py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">อาหาร/สินค้าแนะนำ</h2>
        <div class="row">
            @forelse($recommendedFoods as $food)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        @if($food->image)
                            <img src="{{ asset('storage/' . $food->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $food->name }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $food->name }}</h5>
                            <p class="card-text">
                                <span class="text-primary fw-bold">฿{{ number_format($food->price, 2) }}</span>
                            </p>
                            <p class="card-text">{{ Str::limit($food->description, 100) }}</p>
                            <a href="{{ route('foods.show', $food) }}" class="btn btn-outline-primary">
                                ดูรายละเอียด
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">ไม่มีรายการแนะนำในขณะนี้</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features py-5">
    <div class="container">
        <h2 class="text-center mb-4">บริการของเรา</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                    <h4>จองกิจกรรมออนไลน์</h4>
                    <p>จองกิจกรรมล่วงหน้าได้ง่ายๆ ผ่านระบบออนไลน์</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                    <h4>อาหารและเครื่องดื่ม</h4>
                    <p>บริการอาหารและเครื่องดื่มหลากหลายรายการ</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <i class="fas fa-wifi fa-3x text-primary mb-3"></i>
                    <h4>Free Wi-Fi</h4>
                    <p>บริการ Wi-Fi ฟรี ความเร็วสูงตลอดการใช้บริการ</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.hero {
    background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('{{ asset("images/hero-bg.jpg") }}');
    background-size: cover;
    background-position: center;
}

.card {
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.features i {
    transition: transform 0.2s;
}

.features i:hover {
    transform: scale(1.1);
}
</style>
@endpush
