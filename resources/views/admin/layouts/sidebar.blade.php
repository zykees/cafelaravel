<div class="border-end" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom">
    Children's Cafe
    </div>
    
    <div class="list-group list-group-flush">
        <a href="{{ route('admin.dashboard') }}" 
           class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>

        <a href="{{ route('admin.bookings.index') }}" 
           class="list-group-item list-group-item-action {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt me-2"></i> รายการจอง
        </a>

        <a href="{{ route('admin.activities.index') }}" 
           class="list-group-item list-group-item-action {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}">
            <i class="fas fa-running me-2"></i> กิจกรรม
        </a>

        <a href="{{ route('admin.foods.index') }}" 
           class="list-group-item list-group-item-action {{ request()->routeIs('admin.foods.*') ? 'active' : '' }}">
            <i class="fas fa-utensils me-2"></i> สินค้า/อาหาร
        </a>

        <a href="{{ route('admin.news.index') }}" 
           class="list-group-item list-group-item-action {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
            <i class="fas fa-newspaper me-2"></i> ข่าวประชาสัมพันธ์
        </a>

        <a href="{{ route('admin.gallery.index') }}" 
           class="list-group-item list-group-item-action {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
            <i class="fas fa-images me-2"></i> บรรยากาศคาเฟ่
        </a>

        <a href="{{ route('admin.users.index') }}" 
           class="list-group-item list-group-item-action {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fas fa-users me-2"></i> จัดการผู้ใช้
        </a>

        <a href="{{ route('admin.about.index') }}" 
           class="list-group-item list-group-item-action {{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
            <i class="fas fa-info-circle me-2"></i> เกี่ยวกับเรา
        </a>

        <a href="{{ route('admin.reports.index') }}" 
           class="list-group-item list-group-item-action {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="fas fa-chart-bar me-2"></i> รายงาน
        </a>
    </div>
</div>

<style>
#sidebar-wrapper {
    width: 250px;
    background: linear-gradient(180deg, var(--primary-cream), #fff);
    border-right: 1px solid rgba(160,103,58,0.12);
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    z-index: 1000;
    transition: transform 0.3s ease-in-out;
}

    .list-group-item {
    border: none;
    padding: 1rem 1.5rem;
    cursor: pointer;
    transition: all 0.2s;
    background: transparent;
}

    /* Icon defaults */
    .list-group-item i {
        color: rgba(107,68,35,0.9);
        width: 20px;
        text-align: center;
        opacity: 0.95;
        transition: color .12s ease, opacity .12s ease;
    }

.list-group-item.active {
    background: linear-gradient(90deg,var(--primary-caramel),var(--primary-brown));
    border-color: rgba(160,103,58,0.12);
    color: white !important;
}

.list-group-item:hover:not(.active) {
    background-color: rgba(160,103,58,0.06);
    color: var(--primary-brown) !important;
    text-decoration: none;
}

    .list-group-item:hover:not(.active) i {
        color: var(--primary-brown);
        opacity: 1;
    }

.sidebar-heading {
    padding: 1rem;
    font-size: 1.2rem;
    font-weight: bold;
    background-color: rgba(245,230,211,0.9);
    border-bottom: 1px solid rgba(160,103,58,0.12);
    color: var(--primary-brown);
}

/* Dark mode adjustments (when .dark is on root) */
:root.dark .sidebar-heading {
    background: transparent !important;
    color: var(--text) !important;
}

:root.dark .list-group-item i {
    color: var(--primary-caramel) !important;
}

:root.dark .list-group-item:hover:not(.active) i {
    color: var(--primary-peach) !important;
}

.toggled #sidebar-wrapper {
    transform: translateX(-250px);
}

@media (max-width: 768px) {
    #sidebar-wrapper {
        transform: translateX(-250px);
    }
    .toggled #sidebar-wrapper {
        transform: translateX(0);
    }
}
</style>