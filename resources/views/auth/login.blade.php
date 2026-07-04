<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - IwakMart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; display: flex; height: 100vh; overflow: hidden; background: #fff; }

        .split-left {
            flex: 1;
            background: linear-gradient(135deg, #1565C0, #0D47A1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .split-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ffffff;
            padding: 40px;
        }

        .logo-center {
            width: 180px;
            max-width: 80%;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.05));
        }

        /* Form Container */
        .form-container {
            width: 100%;
            max-width: 420px;
        }

        /* Top Right Language Selector - Removed */
        
        .form-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        /* Form Group & Inputs */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #34495e;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
            color: #495057;
            transition: border-color 0.2s;
            outline: none;
            font-family: inherit;
        }

        .form-input:focus {
            border-color: #1565C0;
        }

        .form-input::placeholder {
            color: #adb5bd;
            font-size: 13px;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #2c3e50;
            cursor: pointer;
            font-size: 14px;
        }

        /* Links & Buttons */
        .forgot-password-container {
            text-align: right;
            margin-top: 8px;
            margin-bottom: 20px;
        }

        .forgot-password {
            font-size: 13px;
            color: #1565C0;
            text-decoration: none;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            border: none;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            font-family: inherit;
        }

        .btn-primary {
            background-color: #1565C0;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .btn-primary:hover {
            background-color: #0D47A1;
        }

        .btn-secondary {
            background-color: #ffffff;
            color: #1565C0;
            border: 1px solid #1565C0;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background-color: #f8f9fa;
        }

        .btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Bottom Links */
        .bottom-links {
            margin-top: 30px;
            font-size: 12px;
            color: #6c757d;
            line-height: 1.6;
        }

        .bottom-links a {
            color: #1565C0;
            text-decoration: none;
        }

        /* Alerts & Spinner */
        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Modern Toast */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .iwak-toast {
            min-width: 320px;
            max-width: 400px;
            background: white;
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: flex;
            align-items: flex-start;
            gap: 12px;
            transform: translateX(120%);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-left: 4px solid #1565C0;
        }
        .iwak-toast.show {
            transform: translateX(0);
            opacity: 1;
        }
        .iwak-toast.error { border-color: #EF4444; }
        .iwak-toast.success { border-color: #10B981; }
        .toast-icon { font-size: 20px; margin-top: 2px; }
        .iwak-toast.error .toast-icon { color: #EF4444; }
        .iwak-toast.success .toast-icon { color: #10B981; }
        .iwak-toast.info .toast-icon { color: #1565C0; }
        .toast-content { flex-grow: 1; }
        .toast-title { font-weight: 700; color: #1e293b; font-size: 15px; margin-bottom: 4px; }
        .toast-message { font-size: 13px; color: #64748b; line-height: 1.5; }

        /* Responsive */
        @media (max-width: 768px) {
            body { flex-direction: column; overflow-y: auto; }
            .split-left { display: none; }
            .split-right { padding: 30px 20px; }
            .logo-mobile { display: block; margin: 0 auto 30px; width: 120px; }
        }
        @media (min-width: 769px) {
            .logo-mobile { display: none; }
        }
    </style>
</head>
<body>

    <div class="split-left">
        <img src="/images/logo-iwakmart.png" alt="IwakMart" class="logo-center">
        <div style="color: white; font-size: 24px; font-weight: 600; margin-top: 20px; letter-spacing: 0.5px; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">Market Ikan Terpercaya</div>
    </div>

    <div class="split-right">
        <div class="form-container">

            <img src="/images/logo-iwakmart.png" alt="IwakMart" class="logo-mobile">

            <h2 class="form-title">Masuk ke dalam akun Anda</h2>

            <div id="toast-container" class="toast-container"></div>

            @if ($errors->any())
                <script>
                    window.addEventListener('load', () => {
                        const errors = {!! json_encode($errors->all()) !!};
                        localShowAlert(errors.join('<br>'), 'error');
                    });
                </script>
            @endif

            @if (session('success'))
                <script>
                    window.addEventListener('load', () => {
                        localShowAlert("{!! session('success') !!}", 'success');
                    });
                </script>
            @endif

            @if (session('error'))
                <script>
                    window.addEventListener('load', () => {
                        localShowAlert("{!! session('error') !!}", 'error');
                    });
                </script>
            @endif

            <form id="loginForm" novalidate autocomplete="off">
                @csrf
                
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" class="form-input" value="" required autocomplete="new-password" placeholder="Masukkan email Anda">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" class="form-input" required autocomplete="new-password" placeholder="••••••••">
                        <i class="fas fa-eye-slash password-toggle" id="togglePassword"></i>
                    </div>
                </div>

                <div class="forgot-password-container">
                    <a href="#" class="forgot-password" onclick="showComingSoon(event)">Lupa Password?</a>
                </div>

                <button type="submit" class="btn btn-primary" id="loginButton">
                    <span id="buttonText">MASUK</span>
                    <span id="buttonSpinner" style="display: none;"><div class="spinner"></div></span>
                </button>

                <a href="{{ route('register') }}" class="btn btn-secondary">DAFTAR</a>

                <div style="display: none;">
                    <input type="checkbox" id="remember_me" name="remember_me" {{ old('remember_me') ? 'checked' : '' }}>
                </div>
            </form>

            <div class="bottom-links">
                <p>Dengan masuk, Anda menyetujui <a href="/terms-conditions" target="_blank">Syarat & Ketentuan</a> dan <a href="/privacy-policy" target="_blank">Kebijakan Privasi</a> kami.</p>
                <p style="margin-top: 8px;">Butuh bantuan? Kunjungi <a href="/">Pusat Bantuan IwakMart</a></p>
            </div>
        </div>
    </div>

    <script>
        // Password toggle functionality
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const isPassword = password.getAttribute('type') === 'password';

            password.setAttribute('type', isPassword ? 'text' : 'password');
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Form submission - use API endpoint
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const button = document.getElementById('loginButton');
            const buttonText = document.getElementById('buttonText');
            const buttonSpinner = document.getElementById('buttonSpinner');

            button.disabled = true;
            buttonText.style.display = 'none';
            buttonSpinner.style.display = 'inline-flex';

            try {
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                const remember = document.getElementById('remember_me').checked;

                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        email,
                        password,
                        remember_me: remember
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Login successful
                    localShowAlert('Login berhasil! Mengarahkan ke dashboard...', 'success');

                    // Store token using auth.js functions
                    if (window.setAuthToken && data.data.access_token) {
                        window.setAuthToken(data.data.access_token, remember);
                    }

                    // Check if admin
                    const isAdmin = data.data.roles && data.data.roles.includes('admin');

                    // Redirect based on role
                    setTimeout(() => {
                        if (isAdmin) {
                            window.location.href = '/admin-panel';
                        } else {
                            window.location.href = '/fishmarket';
                        }
                    }, 1500);
                } else {
                    // Login failed
                    const errorMessage = data.message || 'Login gagal. Silakan periksa email dan password Anda.';
                    localShowAlert(errorMessage, 'error');

                    // Reset button state
                    button.disabled = false;
                    buttonText.style.display = 'inline';
                    buttonSpinner.style.display = 'none';
                }
            } catch (error) {
                console.error('Login error:', error);
                localShowAlert('Terjadi kesalahan. Silakan coba lagi.', 'error');

                // Reset button state
                button.disabled = false;
                buttonText.style.display = 'inline';
                buttonSpinner.style.display = 'none';
            }
        });

        // Show coming soon message for forgot password
        function showComingSoon(event) {
            event.preventDefault();

            // Create and show custom alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success';
            alertDiv.innerHTML = `
                <i class="fas fa-info-circle"></i>
                <span>Fitur lupa password segera hadir</span>
            `;

            const form = document.getElementById('loginForm');
            form.insertBefore(alertDiv, form.firstChild);

            // Remove alert after 3 seconds
            setTimeout(function() {
                alertDiv.remove();
            }, 3000);
        }

        // Universal alert function
        function localShowAlert(message, type = 'info') {
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'toast-container';
                document.body.appendChild(container);
            }

            const iconMap = {
                'success': 'fas fa-check-circle',
                'error': 'fas fa-exclamation-circle',
                'warning': 'fas fa-exclamation-triangle',
                'info': 'fas fa-info-circle'
            };
            const titleMap = {
                'success': 'Berhasil',
                'error': 'Oops! Terjadi Kesalahan',
                'warning': 'Peringatan',
                'info': 'Informasi'
            };

            const toast = document.createElement('div');
            toast.className = `iwak-toast ${type}`;
            toast.innerHTML = `
                <div class="toast-icon"><i class="${iconMap[type] || iconMap['info']}"></i></div>
                <div class="toast-content">
                    <div class="toast-title">${titleMap[type] || titleMap['info']}</div>
                    <div class="toast-message">${message}</div>
                </div>
            `;

            container.appendChild(toast);
            
            // Trigger reflow
            void toast.offsetWidth;
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 400);
            }, 4000);
        }

        // Email validation
        document.getElementById('email').addEventListener('blur', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (email && !emailRegex.test(email)) {
                this.style.borderColor = '#F44336';
                this.style.borderWidth = '2px';
            } else {
                this.style.borderColor = '';
                this.style.borderWidth = '';
            }
        });

        // Password validation
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;

            if (password.length > 0 && password.length < 6) {
                this.style.borderColor = '#F44336';
                this.style.borderWidth = '2px';
            } else {
                this.style.borderColor = '';
                this.style.borderWidth = '';
            }
        });

        // Keyboard accessibility
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const activeElement = document.activeElement;
                if (activeElement.tagName === 'INPUT' && !document.getElementById('loginButton').disabled) {
                    e.preventDefault();
                    document.getElementById('loginButton').click();
                }
            }
        });

        // Auto-focus on email field when page loads
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('email').focus();
            }, 1000); // Wait for animations
        });

        // Handle responsive keyboard on mobile
        window.addEventListener('resize', function() {
            if (window.innerHeight < 500) {
                document.querySelector('.wave-container').style.height = '15vh';
            }
        });

        // Token utility functions for use across the app
        function getAuthToken() {
            return localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');
        }

        function setAuthToken(token, remember = false) {
            if (remember) {
                localStorage.setItem('auth_token', token);
                sessionStorage.removeItem('auth_token');
            } else {
                sessionStorage.setItem('auth_token', token);
                localStorage.removeItem('auth_token');
            }
        }

        function clearAuthToken() {
            localStorage.removeItem('auth_token');
            sessionStorage.removeItem('auth_token');
            localStorage.removeItem('user_data');
            sessionStorage.removeItem('user_data');
        }

        function isAuthenticated() {
            return !!getAuthToken();
        }

        // Safe JSON parsing utility
        function safeJsonParse(jsonString, fallback = null) {
            try {
                return JSON.parse(jsonString);
            } catch (error) {
                console.warn('JSON parsing failed:', error);
                return fallback;
            }
        }

        function getUserData() {
            const userData = localStorage.getItem('user_data') || sessionStorage.getItem('user_data');
            return userData ? safeJsonParse(userData, null) : null;
        }

        // Make token functions globally available
        window.getAuthToken = getAuthToken;
        window.setAuthToken = setAuthToken;
        window.clearAuthToken = clearAuthToken;
        window.isAuthenticated = isAuthenticated;
        window.getUserData = getUserData;
        window.localShowAlert = localShowAlert;
    </script>
</body>
</html>
