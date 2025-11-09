@extends('frontend.layouts.app')

@section('title', $activity->name)

@section('content')
<div class="container py-5">
    <!-- ข้อความแจ้งเตือน -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row mb-4">
        <!-- รูปภาพและแกลเลอรี่ -->
        <div class="col-lg-8">
            <div class="card shadow-sm h-100 p-2">
                <div id="activityImageCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @forelse($activity->images as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="carousel-image-wrapper">
                                    <img src="{{ Storage::url($image->image_path) }}" 
                                        class="d-block w-100 rounded-3" 
                                        alt="{{ $activity->name }}">
                                </div>
                            </div>
                        @empty
                            <div class="carousel-item active">
                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                     style="height: 400px;">
                                    <i class="fas fa-image text-muted fa-5x"></i>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    @if($activity->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#activityImageCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#activityImageCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- กิจกรรมแนะนำ -->
        <div class="col-lg-4">
            @if($recommendedActivities->isNotEmpty())
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-4" style="color: var(--primary-brown); font-family: var(--font-heading);">กิจกรรมที่น่าสนใจ</h5>
                        <div class="row g-3 recommended">
                            @foreach($recommendedActivities as $recommended)
                                <div class="col-12">
                                    <div class="list-item">
                                        <div class="d-flex">
                                            @if($recommended->primaryImage)
                                                <img src="{{ Storage::url($recommended->primaryImage->image_path) }}" 
                                                    alt="{{ $recommended->name }}"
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
                                                    <a href="{{ route('activities.show', $recommended) }}" 
                                                    class="text-decoration-none" style="color: var(--primary-brown);">
                                                        {{ $recommended->name }}
                                                    </a>
                                                </h6>
                                                @if($recommended->is_featured)
                                                    <span class="badge mb-1" style="background: var(--gradient-success); color: white;">
                                                        <i class="fas fa-thumbs-up me-1"></i>แนะนำ
                                                    </span>
                                                @endif
                                                <div>
                                                    <strong style="color: var(--primary-orange);">
                                                        ฿{{ number_format($recommended->price) }}/คน
                                                    </strong>
                                                </div>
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
                        <h2 class="card-title" style="color: var(--primary-brown); font-family: var(--font-heading);">{{ $activity->name }}</h2>
                        @if($activity->is_featured)
                            <span class="badge" style="background: var(--gradient-success); color: white;">
                                <i class="fas fa-thumbs-up me-1"></i>แนะนำ
                            </span>
                        @endif
                    </div>

                    <h5 class="mb-3" style="color: var(--primary-brown); font-family: var(--font-heading);">รายละเอียดกิจกรรม</h5>
                    <p class="card-text" style="color: var(--text-secondary); line-height: 1.7;">{{ $activity->description }}</p>

                    <hr style="border-color: var(--border-light);">

                    <h5 class="mb-3" style="color: var(--primary-brown); font-family: var(--font-heading);">ข้อมูลเพิ่มเติม</h5>
                    <div class="row g-3 activity-info">
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center info-box">
                                <i class="fas fa-tag" style="color: var(--primary-caramel);"></i>
                                <div>
                                    <small class="text-muted d-block" style="color: var(--text-muted);">ราคา</small>
                                    <strong style="color: var(--primary-brown);">฿{{ number_format($activity->price, 2) }} /คน</strong>
                                </div>
                            </div>
                        </div>
                        @if($activity->duration)
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center info-box">
                                <i class="fas fa-clock" style="color: var(--primary-caramel);"></i>
                                <div>
                                    <small class="text-muted d-block" style="color: var(--text-muted);">ระยะเวลากิจกรรม</small>
                                    <strong style="color: var(--primary-brown);">{{ $activity->duration }}</strong>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center info-box">
                                <i class="fas fa-users" style="color: var(--primary-caramel);"></i>
                                <div>
                                    <small class="text-muted d-block" style="color: var(--text-muted);">จำนวนผู้เข้าร่วมสูงสุด</small>
                                    <strong style="color: var(--primary-brown);">{{ $activity->max_participants }} คน/รอบ</strong>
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

@push('styles')
<style>
/* Improved carousel / image handling */
.carousel-image-wrapper {
    position: relative;
    width: 100%;
    padding-top: 0;
    height: 450px;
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
    object-fit: cover;
}

#activityImageCarousel {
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

/* Card & info box styles */
.card .card-title {
    font-weight: 700;
    color: var(--primary-brown);
    font-family: var(--font-heading);
}

.activity-info .info-box {
    background: rgba(245, 230, 211, 0.3);
    border-radius: .6rem;
    padding: .9rem;
    display: flex;
    align-items: center;
    gap: .75rem;
    box-shadow: 0 1px 0 rgba(160, 103, 58, 0.04);
    border: 1px solid var(--border-light);
}
.activity-info .info-box i {
    font-size: 1.15rem;
    width: 34px;
    text-align: center;
    color: var(--primary-caramel);
    margin-right: .5rem;
}

/* Recommended list */
.recommended .list-item {
    display: flex;
    gap: .75rem;
    align-items: center;
    padding: .45rem;
    border-radius: .5rem;
    transition: all 0.3s ease;
}
.recommended .list-item:hover {
    background: rgba(245, 230, 211, 0.2);
    transform: translateX(2px);
}
.recommended img {
    width: 72px;
    height: 72px;
    object-fit: cover;
    border-radius: .5rem;
    flex-shrink: 0;
    border: 1px solid var(--border-light);
}

/* Responsive tweaks */
@media (max-width: 767.98px) {
    .carousel-image-wrapper { height: 260px; }
    .recommended img { width: 64px; height: 64px; }
}
</style>
@endpush


@push('scripts')
<script>
function share() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $activity->name }}',
            text: '{{ Str::limit($activity->description, 100) }}',
            url: window.location.href
        });
    }
}
</script>
@endpush
