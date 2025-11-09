@extends('frontend.layouts.auth')

@section('title', 'เข้าสู่ระบบ')

@section('content')
<div class="kids-background">
    <!-- Floating Particles -->
    <div class="floating-particles">
        <div class="particle particle-1">📖</div>
        <div class="particle particle-2">⭐</div>
        <div class="particle particle-3">📚</div>
        <div class="particle particle-4">✏️</div>
        <div class="particle particle-5">📝</div>
        <div class="particle particle-6">☕</div>
    </div>
    
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0 card-kids">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary mb-2">ยินดีต้อนรับสู่</h2>
                            <h3 class="fw-bold text-secondary mb-3">ทัศนศึกษาเด็ก</h3>
                            <p class="text-subtitle">ระบบจองทัศนศึกษา</p>
                            <p class="text-muted small">พาน้องๆ เรียนรู้และสนุกสนานกับกิจกรรมสร้างสรรค์</p>
                        </div>

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="d-grid gap-3">
                            <a href="{{ route('google.login') }}" 
                               class="btn btn-google d-flex align-items-center justify-content-center"
                               role="button"
                               aria-label="เข้าสู่ระบบด้วย Google"
                               tabindex="0">
                                <svg width="24" height="24" viewBox="0 0 24 24" class="me-3" aria-hidden="true">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                </svg>
                                <span class="fw-medium">เข้าสู่ระบบด้วย Google</span>
                            </a>
                        </div>

                        <div class="text-center mt-4 policy-links">
                            <p class="text-muted small">
                                การเข้าสู่ระบบถือว่าคุณยอมรับ
                                <a href="#" class="fw-medium">เงื่อนไขการใช้งาน</a>
                                และ
                                <a href="#" class="fw-medium">นโยบายความเป็นส่วนตัว</a>
                            </p>
                            <div class="mt-3">
                                <div class="safety-badge">
                                    <i class="fas fa-shield-alt text-success me-2"></i>
                                    <span class="text-muted small">ระบบปลอดภัยสำหรับโรงเรียนและครอบครัว</span>
                                </div>
                            </div>
                        </div>

                        <!-- Back to Home Button -->
                        <div class="text-center mt-4">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm back-home-btn">
                                <i class="fas fa-arrow-left me-2"></i>กลับไปหน้าหลัก
                            </a>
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
.kids-background {
    background: linear-gradient(135deg, 
        rgba(245, 230, 211, 0.4) 0%,
        rgba(244, 162, 97, 0.3) 25%,
        rgba(160, 103, 58, 0.2) 50%,
        rgba(107, 68, 35, 0.3) 75%,
        rgba(245, 230, 211, 0.4) 100%),
        radial-gradient(circle at 20% 20%, rgba(244, 162, 97, 0.2) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(160, 103, 58, 0.2) 0%, transparent 50%),
        radial-gradient(circle at 40% 60%, rgba(245, 230, 211, 0.2) 0%, transparent 50%);
    min-height: 100vh;
    position: relative;
    overflow: hidden;
    animation: gradientShift 10s ease-in-out infinite;
}

@keyframes gradientShift {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

.kids-background::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 10% 10%, rgba(244, 162, 97, 0.1) 0%, transparent 25%),
        radial-gradient(circle at 90% 20%, rgba(160, 103, 58, 0.1) 0%, transparent 25%),
        radial-gradient(circle at 20% 90%, rgba(212, 149, 90, 0.1) 0%, transparent 25%),
        radial-gradient(circle at 80% 80%, rgba(107, 68, 35, 0.1) 0%, transparent 25%);
    animation: floatingBubbles 20s infinite linear;
    pointer-events: none;
}

@keyframes floatingBubbles {
    0% { transform: translateY(0) rotate(0deg); }
    100% { transform: translateY(-20px) rotate(360deg); }
}

.card-kids {
    border-radius: 25px;
    background: linear-gradient(135deg, 
        rgba(255, 255, 255, 0.95) 0%, 
        rgba(248, 249, 250, 0.95) 100%);
    box-shadow: 
        0 20px 40px rgba(0,0,0,0.1),
        0 0 0 1px rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.logo-container {
    position: relative;
}

.logo-circle {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #F4A261 0%, #A0673A 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 
        0 10px 30px rgba(244, 162, 97, 0.3),
        0 0 0 8px rgba(255, 255, 255, 0.2);
    animation: logoFloat 3s ease-in-out infinite;
    position: relative;
}

.logo-content {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.cafe-icon {
    font-size: 2.5rem;
    position: absolute;
    animation: rotate 4s ease-in-out infinite;
}

.kids-icon {
    font-size: 1.8rem;
    margin-left: 25px;
    animation: wave 2s ease-in-out infinite;
}

@keyframes rotate {
    0%, 100% { transform: rotate(0deg); }
    50% { transform: rotate(15deg); }
}

@keyframes wave {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

@keyframes logoFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-8px); }
}

.kids-illustration {
    margin: 20px 0;
}

.kid-icon {
    font-size: 2rem;
    display: inline-block;
    animation-duration: 2s;
    animation-iteration-count: infinite;
    animation-timing-function: ease-in-out;
}

.bounce-1 {
    animation-name: bounce;
    animation-delay: 0s;
}

.bounce-2 {
    animation-name: bounce;
    animation-delay: 0.3s;
}

.bounce-3 {
    animation-name: bounce;
    animation-delay: 0.6s;
}

@keyframes bounce {
    0%, 100% { 
        transform: translateY(0px); 
    }
    50% { 
        transform: translateY(-15px); 
    }
}

.btn-google {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    color: #444;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    padding: 16px 24px;
    transition: all 0.3s ease;
    font-size: 16px;
    position: relative;
    overflow: hidden;
}

.btn-google::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, 
        transparent, 
        rgba(255, 255, 255, 0.4), 
        transparent);
    transition: left 0.5s;
}

.btn-google:hover::before {
    left: 100%;
}

.btn-google:hover {
    transform: translateY(-3px);
    box-shadow: 
        0 15px 35px rgba(0,0,0,0.1),
        0 5px 15px rgba(244, 162, 97, 0.2);
    border-color: #F4A261;
    color: #333;
}

.btn-google:focus {
    outline: 3px solid rgba(244, 162, 97, 0.5);
    outline-offset: 2px;
}

.btn-google:active {
    transform: translateY(-1px);
}

.text-primary {
    color: #A0673A !important;
}

.text-secondary {
    color: #F4A261 !important;
}

.text-subtitle {
    color: #6B4423;
    font-size: 1.1rem;
    font-weight: 500;
}

.policy-links a {
    color: #A0673A;
    text-decoration: none;
    transition: color 0.3s ease;
}

.policy-links a:hover {
    color: #6B4423;
    text-decoration: underline;
}

.safety-badge {
    background: rgba(40, 167, 69, 0.1);
    border-radius: 20px;
    padding: 8px 16px;
    display: inline-block;
}

.back-home-btn {
    border-radius: 25px;
    padding: 8px 20px;
    transition: all 0.3s ease;
    border: 2px solid #6c757d;
    background: transparent;
    color: #6c757d;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
}

.back-home-btn:hover {
    background: #6c757d;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
}

.back-home-btn:focus {
    outline: 3px solid rgba(108, 117, 125, 0.3);
    outline-offset: 2px;
}

.alert-danger {
    border-radius: 15px;
    border: none;
    background: linear-gradient(135deg, 
        rgba(220, 53, 69, 0.1) 0%, 
        rgba(220, 53, 69, 0.05) 100%);
    color: #721c24;
}

/* Responsive Design */
@media (max-width: 768px) {
    .card-kids {
        margin: 20px;
        border-radius: 20px;
    }
    
    .card-body {
        padding: 2rem !important;
    }
    
    .logo-circle {
        width: 80px;
        height: 80px;
    }
    
    .cafe-icon {
        font-size: 2rem !important;
    }
    
    .kids-icon {
        font-size: 1.5rem !important;
    }
    
    .kid-icon {
        font-size: 1.5rem;
    }
    
    .btn-google {
        padding: 14px 20px;
        font-size: 15px;
    }
    
    .particle {
        font-size: 1.2rem;
    }
    
    h2 {
        font-size: 1.5rem !important;
    }
    
    h3 {
        font-size: 1.3rem !important;
    }
}

/* Animation for smooth entry */
.card-kids {
    animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
    from {
        transform: translateY(30px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Hover effects for interactive elements */
.card-kids:hover {
    transform: translateY(-2px);
    transition: transform 0.3s ease;
}

/* Floating Particles */
.floating-particles {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    overflow: hidden;
}

.particle {
    position: absolute;
    font-size: 1.5rem;
    opacity: 0.6;
    animation-iteration-count: infinite;
    animation-timing-function: linear;
}

.particle-1 {
    top: 10%;
    left: 10%;
    animation: float1 15s infinite;
}

.particle-2 {
    top: 20%;
    right: 15%;
    animation: float2 12s infinite;
}

.particle-3 {
    top: 60%;
    left: 5%;
    animation: float3 18s infinite;
}

.particle-4 {
    bottom: 20%;
    right: 10%;
    animation: float4 14s infinite;
}

.particle-5 {
    top: 40%;
    right: 5%;
    animation: float5 16s infinite;
}

.particle-6 {
    bottom: 40%;
    left: 15%;
    animation: float6 13s infinite;
}

@keyframes float1 {
    0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
    25% { transform: translateY(-20px) translateX(10px) rotate(90deg); }
    50% { transform: translateY(-10px) translateX(-5px) rotate(180deg); }
    75% { transform: translateY(-30px) translateX(15px) rotate(270deg); }
}

@keyframes float2 {
    0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
    33% { transform: translateY(-15px) translateX(-10px) rotate(120deg); }
    66% { transform: translateY(-5px) translateX(8px) rotate(240deg); }
}

@keyframes float3 {
    0%, 100% { transform: translateY(0px) translateX(0px) scale(1); }
    50% { transform: translateY(-25px) translateX(20px) scale(1.1); }
}

@keyframes float4 {
    0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
    25% { transform: translateY(10px) translateX(-15px) rotate(-90deg); }
    50% { transform: translateY(-20px) translateX(-10px) rotate(-180deg); }
    75% { transform: translateY(5px) translateX(-20px) rotate(-270deg); }
}

@keyframes float5 {
    0%, 100% { transform: translateY(0px) translateX(0px) scale(1); }
    50% { transform: translateY(-18px) translateX(-12px) scale(0.9); }
}

@keyframes float6 {
    0%, 100% { transform: translateY(0px) translateX(0px) rotate(0deg); }
    33% { transform: translateY(-12px) translateX(8px) rotate(60deg); }
    66% { transform: translateY(-8px) translateX(-6px) rotate(120deg); }
}
</style>
@endpush
