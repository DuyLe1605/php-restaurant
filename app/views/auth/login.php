<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Restaurant Management</title>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Shadcn UI CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/shadcn.css">
    
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1.5rem;
        }
        
        .login-container {
            max-width: 420px;
            width: 100%;
        }
        
        .login-card {
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }
        
        .login-header {
            padding: 2rem 1.5rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid hsl(var(--border));
        }
        
        .login-header i {
            font-size: 3rem;
            margin-bottom: 0.75rem;
            color: hsl(var(--primary));
        }
        
        .login-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: hsl(var(--foreground));
            margin: 0 0 0.25rem 0;
        }
        
        .login-header p {
            font-size: 0.875rem;
            color: hsl(var(--muted-foreground));
            margin: 0;
        }
        
        .login-body {
            padding: 1.5rem;
        }
        
        .password-toggle {
            position: relative;
        }
        
        .password-toggle-btn {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: hsl(var(--muted-foreground));
            cursor: pointer;
            padding: 0.25rem;
            display: flex;
            align-items: center;
        }
        
        .password-toggle-btn:hover {
            color: hsl(var(--foreground));
        }
        
        .form-check {
            display: flex;
            align-items: center;
            margin: 1rem 0;
        }
        
        .form-check-input {
            width: 1rem;
            height: 1rem;
            margin-right: 0.5rem;
            cursor: pointer;
        }
        
        .form-check-label {
            font-size: 0.875rem;
            cursor: pointer;
            user-select: none;
        }
        
        .info-box {
            margin-top: 1.25rem;
            padding: 1rem;
            background: hsl(var(--muted) / 0.5);
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            text-align: center;
        }
        
        .info-box p {
            margin: 0 0 0.5rem 0;
            font-size: 0.8125rem;
            color: hsl(var(--muted-foreground));
        }
        
        .info-box .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: calc(var(--radius) - 2px);
            margin: 0 0.25rem;
        }
        
        .badge-admin {
            background: hsl(var(--muted));
            color: hsl(var(--foreground));
        }
        
        .badge-password {
            background: hsl(var(--muted));
            color: hsl(var(--foreground) / 0.8);
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <i class="bi bi-shield-lock"></i>
                <h2>Đăng nhập</h2>
                <p>Hệ thống quản lý nhà hàng</p>
            </div>
            
            <div class="login-body">
                <!-- Login Form -->
                <form id="loginForm">
                    <div class="form-group">
                        <label for="username" class="form-label">Tên đăng nhập</label>
                        <input type="text" class="form-control" id="username" placeholder="Nhập tên đăng nhập" autocomplete="username">
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <div class="password-toggle">
                            <input type="password" class="form-control" id="password" placeholder="Nhập mật khẩu" autocomplete="current-password">
                            <button type="button" class="password-toggle-btn" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" checked>
                        <label class="form-check-label" for="remember">
                            Ghi nhớ đăng nhập
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="btnLogin" style="width: 100%;">
                        <span id="btnText">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Đăng nhập
                        </span>
                        <span id="btnLoading" class="d-none">
                            <span class="spinner"></span>
                            Đang xử lý...
                        </span>
                    </button>
                </form>
                
                <!-- Info -->
                <div class="info-box">
                    <p><strong>Tài khoản mặc định:</strong></p>
                    <p>
                        <span class="badge badge-admin">admin</span>
                        <span class="badge badge-admin">manager</span>
                        <span class="badge badge-admin">user</span>
                    </p>
                    <p>Mật khẩu: <span class="badge badge-password">admin123</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Validation & Dialog JS -->
    <script src="<?php echo BASE_URL; ?>/public/js/validation.js"></script>
    
    <script>
        const BASE_URL = '<?php echo BASE_URL; ?>';
        
        // Initialize validator
        const validator = new FormValidator('loginForm');
        
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
        
        // Handle form submit
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Clear previous errors
            validator.clearErrors();
            
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            const remember = document.getElementById('remember').checked;
            
            // Validate
            let isValid = true;
            
            if (!validator.validateRequired('username', 'Vui lòng nhập tên đăng nhập')) {
                isValid = false;
            }
            
            if (!validator.validateRequired('password', 'Vui lòng nhập mật khẩu')) {
                isValid = false;
            }
            
            if (!isValid) {
                return;
            }
            
            // Show loading
            const btnLogin = document.getElementById('btnLogin');
            const btnText = document.getElementById('btnText');
            const btnLoading = document.getElementById('btnLoading');
            
            btnLogin.disabled = true;
            btnText.classList.add('d-none');
            btnLoading.classList.remove('d-none');
            
            try {
                const response = await fetch(`${BASE_URL}/auth/doLogin`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        username: username,
                        password: password,
                        remember: remember
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Store token in localStorage
                    localStorage.setItem('jwt_token', data.token);
                    localStorage.setItem('user', JSON.stringify(data.user));
                    
                    // Show success dialog
                    dialog.success(`Chào mừng ${data.user.fullname}!`, 'Đăng nhập thành công');
                    
                    // Redirect to dashboard
                    setTimeout(() => {
                        window.location.href = `${BASE_URL}/dashboard`;
                    }, 1000);
                } else {
                    // Show error dialog
                    dialog.error(data.message || 'Đăng nhập thất bại', 'Lỗi đăng nhập');
                    
                    // Reset button
                    btnLogin.disabled = false;
                    btnText.classList.remove('d-none');
                    btnLoading.classList.add('d-none');
                }
            } catch (error) {
                console.error('Login error:', error);
                dialog.error('Có lỗi xảy ra. Vui lòng thử lại sau.', 'Lỗi hệ thống');
                
                // Reset button
                btnLogin.disabled = false;
                btnText.classList.remove('d-none');
                btnLoading.classList.add('d-none');
            }
        });
        
        // Auto focus username
        document.getElementById('username').focus();
        
        // Check if already logged in
        const token = localStorage.getItem('jwt_token');
        if (token) {
            // Verify token
            fetch(`${BASE_URL}/auth/verify`, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = `${BASE_URL}/dashboard`;
                }
            })
            .catch(err => console.log('Token verification failed'));
        }
    </script>
</body>
</html>
