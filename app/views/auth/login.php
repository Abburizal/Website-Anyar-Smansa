<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title']; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="<?= BASEURL; ?>/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }
        
        .login-header {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="white" opacity="0.1"/><circle cx="80" cy="80" r="0.5" fill="white" opacity="0.1"/><circle cx="40" cy="60" r="0.8" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .school-logo {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }
        
        .login-body {
            padding: 40px 30px;
        }
        
        .form-floating {
            margin-bottom: 20px;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 15px;
            transition: all 0.3s ease;
            background: rgba(248, 249, 250, 0.8);
        }
        
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            background: white;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            border: none;
            border-radius: 15px;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.3);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .login-footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        
        .admin-info {
            background: rgba(13, 110, 253, 0.1);
            border: 1px solid rgba(13, 110, 253, 0.2);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            font-size: 0.9em;
        }
        
        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }
        
        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: 5s;
        }
        
        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: 10s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(90deg); }
            50% { transform: translateY(-40px) rotate(180deg); }
            75% { transform: translateY(-20px) rotate(270deg); }
        }
        
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        
        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Floating Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="login-container">
        <div class="login-card">
            <!-- Header -->
            <div class="login-header">
                <div class="school-logo">
                    <i class="fas fa-graduation-cap fa-2x"></i>
                </div>
                <h4 class="mb-1">Admin Dashboard</h4>
                <p class="mb-0 opacity-75">SMA NEGERI 1 KOTA TERNATE</p>
            </div>

            <!-- Flash Messages -->
            <?php Flasher::flash(); ?>

            <!-- Login Form -->
            <div class="login-body">
                <form id="loginForm" action="<?= BASEURL; ?>/auth/login" method="POST">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?= isset($data['csrf_token']) ? $data['csrf_token'] : (isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''); ?>">
                    
                    <div class="form-floating">
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                        <label for="username">
                            <i class="fas fa-user me-2"></i>Username
                        </label>
                    </div>

                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        <label for="password">
                            <i class="fas fa-lock me-2"></i>Password
                        </label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login ke Dashboard
                        </button>
                    </div>
                </form>

                <!-- Admin Info -->
                <div class="admin-info">
                    <h6 class="mb-2"><i class="fas fa-info-circle me-2"></i>Akun Demo:</h6>
                    <small class="d-block"><strong>Username:</strong> admin | <strong>Password:</strong> admin123</small>
                    <small class="d-block"><strong>Username:</strong> operator | <strong>Password:</strong> operator123</small>
                    <small class="d-block"><strong>Username:</strong> smansa | <strong>Password:</strong> smansa2024</small>
                </div>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <small class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i>
                    Sistem Admin Terintegrasi
                </small>
                <br>
                <small class="text-muted">© 2025 SMA Negeri 1 Kota Ternate</small>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');
            const loadingOverlay = document.getElementById('loadingOverlay');
            const usernameInput = document.getElementById('username');
            const passwordInput = document.getElementById('password');
            
            // Debug CSRF token (hanya untuk development)
            const csrfToken = document.querySelector('input[name="csrf_token"]');
            if (csrfToken) {
                console.log('CSRF Token loaded:', csrfToken.value ? 'Yes' : 'No');
                if (!csrfToken.value) {
                    console.error('CSRF Token is empty!');
                }
            } else {
                console.error('CSRF Token input not found!');
            }

            // Form validation and submission
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const username = usernameInput.value.trim();
                const password = passwordInput.value.trim();

                // Client-side validation
                if (username.length < 3) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Username Terlalu Pendek',
                        text: 'Username minimal 3 karakter',
                        confirmButtonColor: '#0d6efd'
                    });
                    usernameInput.focus();
                    return;
                }

                if (password.length < 6) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Password Terlalu Pendek',
                        text: 'Password minimal 6 karakter',
                        confirmButtonColor: '#0d6efd'
                    });
                    passwordInput.focus();
                    return;
                }

                // Show loading
                loadingOverlay.style.display = 'flex';
                
                // Submit form after short delay for UX
                setTimeout(() => {
                    this.submit();
                }, 500);
            });

            // Input animations
            [usernameInput, passwordInput].forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                    this.parentElement.style.transition = 'transform 0.3s ease';
                });

                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Alt + L untuk focus username
                if (e.altKey && e.key === 'l') {
                    e.preventDefault();
                    usernameInput.focus();
                }
                
                // Enter untuk submit jika form valid
                if (e.key === 'Enter' && document.activeElement.tagName !== 'BUTTON') {
                    const username = usernameInput.value.trim();
                    const password = passwordInput.value.trim();
                    
                    if (username && password) {
                        loginForm.dispatchEvent(new Event('submit'));
                    }
                }
            });

            // Auto-hide loading on page load
            window.addEventListener('load', function() {
                loadingOverlay.style.display = 'none';
            });

            // Demo account quick fill (for development)
            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey && e.altKey && e.key === '1') {
                    usernameInput.value = 'admin';
                    passwordInput.value = 'admin123';
                    usernameInput.focus();
                }
                if (e.ctrlKey && e.altKey && e.key === '2') {
                    usernameInput.value = 'operator';
                    passwordInput.value = 'operator123';
                    usernameInput.focus();
                }
                if (e.ctrlKey && e.altKey && e.key === '3') {
                    usernameInput.value = 'smansa';
                    passwordInput.value = 'smansa2024';
                    usernameInput.focus();
                }
            });
        });
    </script>
</body>
</html>
