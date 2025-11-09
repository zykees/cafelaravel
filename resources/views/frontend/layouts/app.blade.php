<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Children\'s Cafe') - เรียนรู้อย่างสร้างสรรค์</title>
    
    <!-- Meta Tags -->
    <meta name="description" content="Children's Cafe - แหล่งเรียนรู้สำหรับเด็ก พร้อมกิจกรรมทัศนศึกษาที่สนุกและสร้างสรรค์">
    <meta name="keywords" content="children cafe, ทัศนศึกษา, กิจกรรมเด็ก, การเรียนรู้">
    
    <!-- Favicon -->
    <link rel="icon" href="{{ secure_asset('favicon.ico') }}" type="image/x-icon">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Google Font Itim -->
    <link href="https://fonts.googleapis.com/css2?family=Itim&family=Fredoka+One:wght@400&family=Nunito:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Premium Kids Style CSS -->
    <link href="{{ asset('css/kids-style-v2.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ secure_asset('assets/frontend/css/style.css') }}" rel="stylesheet">
    <style>
    /* Additional Overrides for Premium Look with Itim Font */
body {
    font-family: 'Itim', cursive !important;
    background: linear-gradient(135deg, #FFF8F0 0%, #F5E6D3 100%);
    font-size: 18px;
    line-height: 1.7;
    overflow-x: hidden;
}    .main-content {
        min-height: calc(100vh - 200px);
    }
    
    /* Apply Itim to all text elements */
    h1, h2, h3, h4, h5, h6, p, span, div, a, button, input, textarea, select {
        font-family: 'Itim', cursive !important;
    }
    
    /* ใช้ Itim สำหรับทุกอย่าง */
    .hero-title, .text-gradient, .navbar-brand-fun, .footer-title {
        font-family: 'Itim', cursive !important;
    }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    @include('frontend.layouts.navbar')

    <!-- Main Content -->
    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="cafe-footer py-5 mt-5">
        <div class="footer-pattern"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="footer-section">
                        <h5 class="footer-title">
                            <i class="fas fa-school me-2"></i>
                            ทัศนศึกษาเด็ก
                        </h5>
                        <p class="footer-text">
                            {!! nl2br(e(optional($about)->description ?? 'แหล่งเรียนรู้สำหรับเด็ก พร้อมกิจกรรมทัศนศึกษาที่สนุกและสร้างสรรค์ เพื่อพัฒนาทักษะและความคิดสร้างสรรค์ของน้องๆ')) !!}
                        </p>
                        <div class="coffee-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="footer-section">
                        <h5 class="footer-title">
                            <i class="fas fa-phone me-2"></i>
                            ติดต่อเรา
                        </h5>
                        <ul class="list-unstyled contact-list">
                            @if(optional($about)->address)
                            <li>
                                <i class="fas fa-map-marker-alt contact-icon"></i>
                                {!! nl2br(e($about->address)) !!}
                            </li>
                            @endif
                            @if(optional($about)->phone)
                            <li>
                                <i class="fas fa-phone-alt contact-icon"></i>
                                โทร: {{ $about->phone }}
                            </li>
                            @endif
                            @if(optional($about)->email)
                            <li>
                                <i class="fas fa-envelope contact-icon"></i>
                                อีเมล: {{ $about->email }}
                            </li>
                            @endif
                            @if(optional($about)->opening_hours)
                            <li>
                                <i class="fas fa-clock contact-icon"></i>
                                เปิด: {!! nl2br(e($about->opening_hours)) !!}
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="footer-section">
                        <h5 class="footer-title">
                            <i class="fas fa-share-alt me-2"></i>
                            ติดตามเรา
                        </h5>
                        <div class="social-links">
                            @if(optional($about)->facebook_url)
                                <a href="{{ $about->facebook_url }}" class="social-link" target="_blank" rel="noopener" title="Facebook">
                                    <i class="fab fa-facebook"></i>
                                </a>
                            @endif
                            @if(optional($about)->line_url)
                                <a href="{{ $about->line_url }}" class="social-link" target="_blank" rel="noopener" title="LINE">
                                    <i class="fab fa-line"></i>
                                </a>
                            @endif
                            @if(optional($about)->instagram_url)
                                <a href="{{ $about->instagram_url }}" class="social-link" target="_blank" rel="noopener" title="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif
                            @if(optional($about)->twitter_url)
                                <a href="{{ $about->twitter_url }}" class="social-link" target="_blank" rel="noopener" title="Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            @endif
                        </div>
                        
                        <!-- ปุ่มเชื่อมต่อ LINE -->
                        @auth
                            @if(!auth()->user()->line_user_id)
                                <div class="mt-4">
                                    <div class="line-connect-box" style="background: var(--gradient-success); border: none; border-radius: var(--radius-lg); padding: 1rem;">
                                        <div class="text-center">
                                            <h6 class="text-white mb-2">
                                                <i class="fab fa-line me-2"></i>เชื่อมต่อกับ LINE
                                            </h6>
                                            <p class="text-white mb-3" style="font-size: 0.9rem;">
                                                รับการแจ้งเตือนการจองและข้อมูลข่าวสาร
                                            </p>
                                            <a href="{{ route('line.connect') }}" class="btn btn-light btn-sm">
                                                <i class="fab fa-line me-2 text-success"></i>เชื่อมต่อเลย
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="mt-4">
                                    <div class="text-center">
                                        <span class="badge" style="background: var(--gradient-success); color: white; padding: 0.5rem 1rem;">
                                            <i class="fab fa-line me-1"></i>เชื่อมต่อ LINE แล้ว
                                        </span>
                                    </div>
                                </div>
                            @endif
                        @endauth

                        <p class="footer-text mt-3">
                            ติดตามข่าวสารและกิจกรรมใหม่ๆ ของเราได้ทาง Social Media
                        </p>
                    </div>
                </div>
            </div>
            <div class="footer-divider">
                <div class="divider-line"></div>
                <div class="divider-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="divider-line"></div>
            </div>
            <div class="row">
                <div class="col-12 text-center">
                    <p class="copyright">
                        &copy; {{ date('Y') }} ทัศนศึกษาเด็ก - ระบบจองกิจกรรมการเรียนรู้. 
                        สงวนลิขสิทธิ์. | พัฒนาด้วย ❤️ เพื่อเด็กไทย
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Navbar scroll effect
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $('.navbar').addClass('scrolled');
            } else {
                $('.navbar').removeClass('scrolled');
            }
        });

        // Auto-hide alerts (except LINE connect box)
        window.setTimeout(function() {
            $(".alert:not(.line-connect-box)").fadeTo(500, 0).slideUp(500, function(){
                $(this).remove(); 
            });
        }, 3000);
    </script>

    @stack('scripts')
</body>
</html>