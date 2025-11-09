<nav class="navbar navbar-expand-lg navbar-fun sticky-top">
    <div class="container">
        <a class="navbar-brand-fun" href="{{ route('home') }}">
            <img src="{{ secure_asset('storage/images/logo.png') }}" alt="ทัศนศึกษาเด็ก" height="40" class="me-2">
            <i class="fas fa-school me-1 brand-icon"></i> 
            <span class="brand-text">ทัศนศึกษาเด็ก</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link-fun {{ request()->routeIs('home') ? 'active' : '' }}" 
                       href="{{ route('home') }}">
                       <i class="fas fa-home me-1"></i> หน้าแรก
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link-fun {{ request()->routeIs('about.index') ? 'active' : '' }}" 
                       href="{{ route('about.index') }}">
                       <i class="fas fa-info-circle me-1"></i> เกี่ยวกับเรา
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link-fun {{ request()->routeIs('about.contact') ? 'active' : '' }}" 
                       href="{{ route('about.contact') }}">
                       <i class="fas fa-phone me-1"></i> ติดต่อเรา
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link-fun {{ request()->routeIs('activities.*') ? 'active' : '' }}" 
                       href="{{ route('activities.index') }}">
                       <i class="fas fa-gamepad me-1"></i> กิจกรรม
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link-fun {{ request()->routeIs('bookings.*') ? 'active' : '' }}" 
                       href="{{ route('bookings.create') }}">
                       <i class="fas fa-calendar-check me-1"></i> จองทัศนศึกษา
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link-fun {{ request()->routeIs('foods.*') ? 'active' : '' }}" 
                       href="{{ route('foods.index') }}">
                       <i class="fas fa-utensils me-1"></i> สินค้า/อาหาร
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav">
                @guest
                    <li class="nav-item">
                        <a class="nav-link-fun" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i> เข้าสู่ระบบ
                        </a>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link-fun dropdown-toggle" href="#" id="navbarDropdown" 
                           data-bs-toggle="dropdown">
                            <img src="{{ Auth::user()->avatar }}" alt="Avatar" 
                                 class="rounded-circle me-1" style="width: 25px; height: 25px;">
                            <i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-fun">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.show') }}">
                                    <i class="fas fa-user me-2"></i> โปรไฟล์
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.booking-history') }}">
                                    <i class="fas fa-history me-2"></i> ประวัติการจอง
                                </a>
                            </li>
                            @if(!Auth::user()->line_user_id)
                                <li>
                                    <a class="dropdown-item" href="{{ route('line.connect') }}">
                                        <i class="fab fa-line me-2"></i> เชื่อมต่อ LINE
                                    </a>
                                </li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> ออกจากระบบ
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>