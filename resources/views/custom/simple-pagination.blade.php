@if ($paginator->hasPages())
    <nav aria-label="Simple Pagination Navigation" class="simple-pagination-wrapper">
        <ul class="pagination pagination-sm justify-content-center mb-0">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-chevron-left me-1"></i>
                        ก่อนหน้า
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        <i class="fas fa-chevron-left me-1"></i>
                        ก่อนหน้า
                    </a>
                </li>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                        ถัดไป
                        <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">
                        ถัดไป
                        <i class="fas fa-chevron-right ms-1"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif

<style>
.simple-pagination-wrapper {
    margin: 1rem 0;
}

.simple-pagination-wrapper .page-link {
    padding: 0.5rem 1rem;
    margin: 0 0.25rem;
    line-height: 1.5;
    color: #6c757d;
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    transition: all 0.15s ease-in-out;
    font-size: 0.875rem;
    text-decoration: none;
}

.simple-pagination-wrapper .page-link:hover {
    color: #0056b3;
    background-color: #e9ecef;
    border-color: #adb5bd;
    transform: translateY(-1px);
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.simple-pagination-wrapper .page-item.disabled .page-link {
    color: #6c757d;
    pointer-events: none;
    background-color: #fff;
    border-color: #dee2e6;
    opacity: 0.5;
}

.simple-pagination-wrapper .page-link i {
    font-size: 0.75rem;
}

@media (max-width: 576px) {
    .simple-pagination-wrapper .page-link {
        padding: 0.375rem 0.75rem;
        font-size: 0.8rem;
    }
}
</style>
