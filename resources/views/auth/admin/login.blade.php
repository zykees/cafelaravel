<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - Children's Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Itim:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/kids-style-v2.css') }}" rel="stylesheet">
    <style>
        .admin-login-body {
            background: linear-gradient(135deg, #F4A261 0%, #E8944A 25%, #D4955A 50%, #A0673A 75%, #6B4423 100%);
            min-height: 100vh;
            font-family: 'Itim', cursive;
            position: relative;
            overflow: hidden;
        }
        
        .admin-login-body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.1) 1px, transparent 1px),
                              radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px, 30px 30px;
            opacity: 0.3;
        }
        
        .login-container {
            position: relative;
            z-index: 2;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(160, 103, 58, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #A0673A 0%, #D4955A 100%);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .admin-icon {
            background: linear-gradient(135deg, #A0673A 0%, #D4955A 100%);
            color: white;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            font-size: 2rem;
        }
        
        .login-title {
            color: #6B4423;
            font-family: 'Itim', cursive;
            font-weight: 600;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .login-subtitle {
            color: #8B6F47;
            font-family: 'Itim', cursive;
            font-size: 1rem;
        }
        
        .form-floating {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .form-control-themed {
            background: rgba(245, 230, 211, 0.5);
            border: 2px solid #E8D5C4;
            border-radius: 16px;
            padding: 1rem 1.25rem;
            font-family: 'Itim', cursive;
            font-size: 1rem;
            color: #6B4423;
            transition: all 0.3s ease;
            height: 60px;
        }
        
        .password-input-container {
            position: relative;
        }
        
        .password-toggle-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #A68B5B;
            font-size: 1.1rem;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
            z-index: 10;
        }
        
        .password-toggle-btn:hover {
            color: #A0673A;
            background: rgba(160, 103, 58, 0.1);
            transform: translateY(-50%) scale(1.1);
        }
        
        .password-toggle-btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(160, 103, 58, 0.25);
        }
        
        .form-control-themed.has-toggle {
            padding-right: 50px;
        }
        
        .form-control-themed:focus {
            background: rgba(255, 255, 255, 0.9);
            border-color: #A0673A;
            box-shadow: 0 0 0 3px rgba(160, 103, 58, 0.25);
            color: #6B4423;
        }
        
        .form-control-themed::placeholder {
            color: #A68B5B;
            opacity: 0.8;
        }
        
        .form-label-themed {
            color: #6B4423;
            font-family: 'Itim', cursive;
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .btn-admin {
            background: linear-gradient(135deg, #A0673A 0%, #D4955A 100%);
            border: none;
            border-radius: 16px;
            color: white;
            font-family: 'Itim', cursive;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 1rem 2rem;
            width: 100%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-admin::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            color: white;
        }
        
        .btn-admin:hover::before {
            left: 100%;
        }
        
        .form-check-themed {
            margin: 1.5rem 0;
        }
        
        .form-check-input-themed {
            background-color: rgba(245, 230, 211, 0.5);
            border: 2px solid #E8D5C4;
            border-radius: 6px;
            width: 1.2em;
            height: 1.2em;
        }
        
        .form-check-input-themed:checked {
            background-color: #A0673A;
            border-color: #A0673A;
        }
        
        .form-check-label-themed {
            color: #6B4423;
            font-family: 'Itim', cursive;
            font-weight: 500;
            margin-left: 0.5rem;
        }
        
        .forgot-password-link {
            color: #A0673A;
            text-decoration: none;
            font-family: 'Itim', cursive;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-block;
            position: relative;
        }
        
        .forgot-password-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #A0673A 0%, #D4955A 100%);
            transition: width 0.3s ease;
        }
        
        .forgot-password-link:hover {
            color: #D4955A;
            transform: translateY(-1px);
        }
        
        .forgot-password-link:hover::after {
            width: 100%;
        }
        
        .alert-themed {
            background: rgba(204, 85, 0, 0.1);
            border: 1px solid rgba(204, 85, 0, 0.3);
            border-radius: 12px;
            color: #CC5500;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-family: 'Itim', cursive;
        }
        
        .floating-decoration {
            position: absolute;
            color: rgba(255, 255, 255, 0.3);
            font-size: 2rem;
            animation: float 3s ease-in-out infinite;
            pointer-events: none;
        }
        
        .decoration-1 {
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .decoration-2 {
            top: 20%;
            right: 15%;
            animation-delay: 1s;
        }
        
        .decoration-3 {
            bottom: 20%;
            left: 20%;
            animation-delay: 2s;
        }
        
        .decoration-4 {
            bottom: 15%;
            right: 10%;
            animation-delay: 0.5s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @media (max-width: 576px) {
            .login-card {
                margin: 1rem;
                border-radius: 20px;
            }
            
            .admin-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
            
            .floating-decoration {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body class="admin-login-body">
    <!-- Floating Decorations -->
    <div class="floating-decoration decoration-1">
        <i class="fas fa-cookie-bite"></i>
    </div>
    <div class="floating-decoration decoration-2">
        <i class="fas fa-ice-cream"></i>
    </div>
    <div class="floating-decoration decoration-3">
        <i class="fas fa-birthday-cake"></i>
    </div>
    <div class="floating-decoration decoration-4">
        <i class="fas fa-candy-cane"></i>
    </div>

    <div class="container login-container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card shadow-lg">
                    <div class="card-body p-5">
                        <div class="login-header">
                            <div class="admin-icon">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <h2 class="login-title">Admin Login</h2>
                            <p class="login-subtitle">Children's Cafe Management</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-themed">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li><i class="fas fa-exclamation-triangle me-2"></i>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.login') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label-themed">
                                    <i class="fas fa-envelope me-2"></i>Email Address
                                </label>
                                <input type="email" 
                                       class="form-control form-control-themed" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="Enter your email address"
                                       required 
                                       autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label-themed">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <div class="password-input-container">
                                    <input type="password" 
                                           class="form-control form-control-themed has-toggle" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Enter your password"
                                           required>
                                    <button type="button" class="password-toggle-btn" id="togglePassword" aria-label="Toggle password visibility">
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-check form-check-themed">
                                <input type="checkbox" 
                                       class="form-check-input form-check-input-themed" 
                                       id="remember" 
                                       name="remember">
                                <label class="form-check-label form-check-label-themed" for="remember">
                                    <i class="fas fa-heart me-1"></i>Remember me
                                </label>
                            </div>

                            <div class="d-grid gap-2 mb-4">
                                <button type="submit" class="btn btn-admin">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login to Dashboard
                                </button>
                            </div>

                            <div class="text-center">
                                <a href="{{ route('admin.password.request') }}" class="forgot-password-link">
                                    <i class="fas fa-key me-1"></i>Forgot your password?
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            togglePassword.addEventListener('click', function() {
                // Toggle password visibility
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle icon
                if (type === 'text') {
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                    togglePassword.setAttribute('aria-label', 'Hide password');
                } else {
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                    togglePassword.setAttribute('aria-label', 'Show password');
                }
            });
        });

        // Auto refresh CSRF token every 30 minutes
        setInterval(function() {
            fetch('/admin/login', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newToken = doc.querySelector('meta[name="csrf-token"]').getAttribute('content');
                document.querySelector('meta[name="csrf-token"]').setAttribute('content', newToken);
                document.querySelector('input[name="_token"]').value = newToken;
            }).catch(error => {
                console.log('CSRF token refresh failed:', error);
            });
        }, 30 * 60 * 1000); // 30 minutes

        // Handle form submission errors
        document.querySelector('form').addEventListener('submit', function(e) {
            // Update CSRF token before submission
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            document.querySelector('input[name="_token"]').value = token;
        });
    </script>
</body>
</html>