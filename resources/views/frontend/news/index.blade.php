@extends('frontend.layouts.app')

@push('styles')
<style>
.news-index-content {
    position: relative;
    z-index: 1;
    padding-top: 0; /* ลบระยะห่างจาก navbar */
}

.navbar {
    position: relative !important; /* เปลี่ยนเป็น relative เพื่อไม่ให้ติดด้านบน */
}

main {
    position: relative;
    z-index: 1;
}

/* Header section styling */
.news-header {
    background: var(--gradient-primary);
    color: var(--text-white);
    padding: 4rem 0;
    margin-bottom: 3rem;
    border-radius: 0 0 2rem 2rem;
    box-shadow: 0 8px 25px rgba(160,103,58,0.15);
    margin-top: -1px; /* ให้ติดกับ navbar */
}

.news-title {
    font-family: 'Itim', cursive;
    font-size: 3rem;
    font-weight: 600;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.news-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 0;
}

/* Card styling with warm theme */
.news-card {
    background: white;
    border: none;
    border-radius: var(--radius-lg);
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    overflow: hidden;
    height: 100%;
}

.news-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 35px rgba(160,103,58,0.25);
}

.news-card-img {
    height: 220px;
    object-fit: cover;
    border-radius: 0;
    transition: transform 0.3s ease;
}

.news-card:hover .news-card-img {
    transform: scale(1.05);
}

.news-card-body {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    height: calc(100% - 220px);
}

.news-card-title {
    color: var(--primary-caramel);
    font-family: 'Itim', cursive;
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 1rem;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.news-card-text {
    color: var(--text-muted);
    line-height: 1.6;
    margin-bottom: 1.5rem;
    flex-grow: 1;
}

.news-card-footer {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-top: auto;
    padding-top: 1rem;
    border-top: 1px solid var(--border-light);
}

.news-date {
    color: var(--text-muted);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-read-more {
    background: var(--gradient-secondary);
    border: none;
    color: white;
    padding: 0.5rem 1.5rem;
    border-radius: var(--radius-md);
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-read-more:hover {
    background: var(--gradient-primary);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(160,103,58,0.3);
    color: white;
}

/* Empty state styling */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-muted);
}

.empty-state i {
    font-size: 4rem;
    color: var(--primary-light);
    margin-bottom: 1rem;
}

.empty-state h3 {
    color: var(--primary-caramel);
    font-family: 'Itim', cursive;
    margin-bottom: 0.5rem;
}

/* Pagination styling */
.pagination {
    justify-content: center;
    margin-top: 3rem;
}

.page-link {
    color: var(--primary-caramel);
    border-color: var(--border-light);
    padding: 0.75rem 1rem;
}

.page-link:hover {
    color: white;
    background-color: var(--primary-caramel);
    border-color: var(--primary-caramel);
}

.page-item.active .page-link {
    background-color: var(--primary-caramel);
    border-color: var(--primary-caramel);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .news-index-content {
        padding-top: 0; /* ไม่มี padding บนมือถือ */
    }
    
    .news-title {
        font-size: 2.2rem;
    }
    
    .news-subtitle {
        font-size: 1rem;
    }
    
    .news-header {
        padding: 2.5rem 0;
        margin-bottom: 2rem;
    }
    
    .news-card-img {
        height: 180px;
    }
    
    .news-card-body {
        padding: 1.2rem;
        height: calc(100% - 180px);
    }
}
</style>
@endpush

@section('content')
<div class="news-index-content">
    <div class="news-header">
        <div class="container">
            <div class="text-center">
                <h1 class="news-title">ข่าวประชาสัมพันธ์</h1>
                <p class="news-subtitle">อัพเดทข่าวสารและกิจกรรมล่าสุดของเรา</p>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row">
        @forelse($news as $item)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="news-card">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" 
                             class="news-card-img w-100"
                             alt="{{ $item->title }}">
                    @elseif($item->primaryImage)
                        <img src="{{ Storage::url($item->primaryImage->image_path) }}" 
                             class="news-card-img w-100"
                             alt="{{ $item->title }}">
                    @else
                        <div class="news-card-img w-100 bg-gradient-primary d-flex align-items-center justify-content-center">
                            <i class="fas fa-newspaper fa-3x text-white"></i>
                        </div>
                    @endif
                    <div class="news-card-body">
                        <h5 class="news-card-title">{{ $item->title }}</h5>
                        <p class="news-card-text">{{ Str::limit($item->content, 120) }}</p>
                        <div class="news-card-footer">
                            <div class="news-date">
                                <i class="far fa-calendar-alt"></i>
                                {{ $item->publish_at ? $item->publish_at->format('d/m/Y') : $item->created_at->format('d/m/Y') }}
                            </div>
                            <a href="{{ route('news.show', $item) }}" class="btn-read-more w-100 text-center">
                                อ่านเพิ่มเติม
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h3>ยังไม่มีข่าวประชาสัมพันธ์</h3>
                    <p>โปรดติดตามข่าวสารและกิจกรรมของเราในเร็วๆ นี้</p>
                </div>
            </div>
        @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $news->links() }}
        </div>
    </div>
</div>
@endsection
