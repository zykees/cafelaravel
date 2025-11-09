@if ($paginator->hasPages())
    <nav aria-label="Pagination Navigation" class="pagination-wrapper">
        <ul class="pagination pagination-sm justify-content-center mb-0">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
        
        {{-- Results Information --}}
        <div class="pagination-info text-center mt-2">
            <small class="text-muted">
                แสดง {{ $paginator->firstItem() ?? 0 }} ถึง {{ $paginator->lastItem() ?? 0 }} 
                จาก {{ $paginator->total() }} รายการ
            </small>
        </div>
    </nav>
@endif

<style>
.pagination-wrapper {
    margin: 1rem 0;
}

.pagination-wrapper .pagination {
    margin-bottom: 0.5rem;
}

.pagination-wrapper .page-link {
    padding: 0.375rem 0.75rem;
    margin: 0 0.125rem;
    line-height: 1.5;
    color: #6c757d;
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    transition: all 0.15s ease-in-out;
    font-size: 0.875rem;
    min-width: 2.25rem;
    text-align: center;
}

.pagination-wrapper .page-link:hover {
    z-index: 2;
    color: #0056b3;
    text-decoration: none;
    background-color: #e9ecef;
    border-color: #adb5bd;
    transform: translateY(-1px);
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.pagination-wrapper .page-item.active .page-link {
    z-index: 3;
    color: #fff;
    background-color: #007bff;
    border-color: #007bff;
    font-weight: 600;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 123, 255, 0.25);
}

.pagination-wrapper .page-item.disabled .page-link {
    color: #6c757d;
    pointer-events: none;
    background-color: #fff;
    border-color: #dee2e6;
    opacity: 0.5;
}

.pagination-wrapper .page-link i {
    font-size: 0.75rem;
}

.pagination-info {
    font-size: 0.8rem;
    margin-top: 0.5rem;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .pagination-wrapper .page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
        min-width: 2rem;
    }
    
    .pagination-wrapper .pagination {
        margin-bottom: 0.25rem;
    }
    
    .pagination-info {
        font-size: 0.75rem;
    }
}

/* Animation for page changes */
.pagination-wrapper .page-link {
    position: relative;
    overflow: hidden;
}

.pagination-wrapper .page-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.pagination-wrapper .page-link:hover::before {
    left: 100%;
}

/* Compact version for mobile */
@media (max-width: 768px) {
    .pagination-wrapper .pagination {
        flex-wrap: nowrap;
        justify-content: center;
    }
    
    .pagination-wrapper .page-item:not(.active):not(:first-child):not(:last-child):not(:nth-child(2)):not(:nth-last-child(2)) {
        display: none;
    }
}
</style>

<style>
    /* Dark mode overrides for pagination to match admin theme */
    :root.dark .pagination-wrapper .page-link {
        color: var(--muted) !important;
        background-color: transparent !important;
        border-color: var(--card-border) !important;
        box-shadow: none !important;
    }

    :root.dark .pagination-wrapper .page-link:hover {
        color: var(--text) !important;
        background-color: rgba(255,255,255,0.02) !important;
        border-color: rgba(255,255,255,0.04) !important;
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm) !important;
    }

    :root.dark .pagination-wrapper .page-item.active .page-link {
        z-index: 3;
        color: var(--text) !important;
        background: linear-gradient(90deg, var(--primary-caramel), var(--primary-brown)) !important;
        border-color: var(--primary-caramel) !important;
        font-weight: 600;
        box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.6) !important;
    }

    :root.dark .pagination-wrapper .page-item.disabled .page-link {
        color: var(--muted) !important;
        pointer-events: none;
        background-color: transparent !important;
        border-color: rgba(255,255,255,0.02) !important;
        opacity: 0.6;
    }

    :root.dark .pagination-wrapper .page-link i {
        color: var(--muted) !important;
    }

    :root.dark .pagination-wrapper .page-link::before {
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.04), transparent);
    }

    :root.dark .pagination-info .text-muted {
        color: var(--muted) !important;
    }
</style>
