<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - IwakMart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="/js/auth.js"></script>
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
            overflow-y: auto;
        }

        .logo-center {
            width: 180px;
            max-width: 80%;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.05));
        }

        .form-container {
            width: 100%;
            max-width: 420px;
            margin: auto;
            padding: 20px 0;
        }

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

        /* Select dropdown styling */
        select.form-input {
            appearance: none;
            background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 4 5"><path fill="%23666" d="M2 0L0 2h4zm0 5L0 3h4z"/></svg>');
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 12px;
            cursor: pointer;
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

        /* Location fields styling */
        .location-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .location-btn {
            padding: 10px 16px;
            background: #ffffff;
            color: #1565C0;
            border: 1px solid #1565C0;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .location-btn:hover {
            background: #f8f9fa;
        }

        #locationFields.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; max-height: 0; }
            to { opacity: 1; max-height: 300px; }
        }

        /* Checkbox and Button */
        .checkbox-container {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            margin-top: 10px;
        }

        .checkbox-label {
            font-size: 13px;
            color: #6c757d;
            margin-left: 8px;
            line-height: 1.4;
        }

        .checkbox-label a {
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
            .split-right { padding: 30px 20px; overflow-y: visible; }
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

            <h2 class="form-title">Daftar ke Akun Anda</h2>
            
            <div id="toast-container" class="toast-container"></div>
            
            <form id="registerForm" novalidate autocomplete="off">
                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <input type="text" id="name" name="name" class="form-input" value="" required autocomplete="new-password" placeholder="Masukkan nama lengkap Anda">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" class="form-input" value="" required autocomplete="new-password" placeholder="name@email.com">
                    </div>
                </div>
                
                <!-- Phone, Role, and Location fields removed to match Flutter app -->

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" class="form-input" required autocomplete="new-password" placeholder="••••••••">
                        <i class="fas fa-eye-slash password-toggle" onclick="togglePassword('password')"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required autocomplete="new-password" placeholder="••••••••">
                        <i class="fas fa-eye-slash password-toggle" onclick="togglePassword('password_confirmation')"></i>
                    </div>
                </div>
                
                <div class="checkbox-container">
                    <input type="checkbox" id="terms" name="terms" required style="margin-top: 2px;">
                    <label for="terms" class="checkbox-label">
                        Saya menyetujui <a href="/terms-conditions" target="_blank">Syarat & Ketentuan</a> dan <a href="/privacy-policy" target="_blank">Kebijakan Privasi</a>
                    </label>
                </div>

                <button type="submit" id="registerButton" class="btn btn-primary submit-btn" style="text-transform: uppercase;">DAFTAR</button>
                
                <a href="{{ route('login') }}" class="btn btn-secondary" style="text-transform: uppercase;">MASUK SEKARANG</a>
            </form>
        </div>
    </div>
    
    <script src="/js/auth.js"></script>
    <script>
        // Password toggle functionality
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const toggleIcon = event.currentTarget.querySelector('i');
            
            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.className = "far fa-eye-slash";
            } else {
                passwordField.type = "password";
                toggleIcon.className = "far fa-eye";
            }
        }

        // Show Alert Function
        window.localShowAlert = function(message, type = 'info') {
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
        };

        // Form validation and submission
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Basic form validation
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            const terms = document.getElementById('terms').checked;
            
            // Reset all input borders
            document.querySelectorAll('.form-input').forEach(input => {
                input.style.borderColor = '';
                input.style.borderWidth = '';
            });
            
            // Validate name
            if (!name) {
                document.getElementById('name').style.borderColor = '#F44336';
                document.getElementById('name').style.borderWidth = '2px';
                localShowAlert('Nama tidak boleh kosong', 'error');
                return;
            }
            
            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email || !emailRegex.test(email)) {
                document.getElementById('email').style.borderColor = '#F44336';
                document.getElementById('email').style.borderWidth = '2px';
                localShowAlert('Email tidak valid', 'error');
                return;
            }
            
            // Validation for phone and role removed
            
            // Validate password length
            if (password.length < 8) {
                document.getElementById('password').style.borderColor = '#F44336';
                document.getElementById('password').style.borderWidth = '2px';
                localShowAlert('Password minimal 8 karakter', 'error');
                return;
            }
            
            // Validate password match
            if (password !== passwordConfirmation) {
                document.getElementById('password_confirmation').style.borderColor = '#F44336';
                document.getElementById('password_confirmation').style.borderWidth = '2px';
                localShowAlert('Konfirmasi password tidak sesuai', 'error');
                return;
            }
            
            // Validate terms
            if (!terms) {
                localShowAlert('Anda harus menyetujui syarat dan ketentuan', 'error');
                return;
            }

            // Get location data if provided (null since fields removed)
            const latitude = null;
            const longitude = null;
            
            try {
                // Show loading state
                const submitBtn = document.querySelector('.submit-btn');
                const originalText = submitBtn.innerText;
                submitBtn.innerText = 'MENDAFTAR...';
                submitBtn.disabled = true;
                
                // Prepare registration data
                const registrationData = {
                    name,
                    email,
                    password,
                    password_confirmation: passwordConfirmation,
                    role: 'pembeli' // Default role
                };

                // Add coordinates if provided
                if (latitude && longitude) {
                    registrationData.latitude = parseFloat(latitude);
                    registrationData.longitude = parseFloat(longitude);
                }
                
                // Send registration request
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(registrationData)
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    // Registration successful
                    localShowAlert('Pendaftaran berhasil! Silakan login dengan akun Anda.', 'success');
                    
                    // Reset form
                    document.getElementById('registerForm').reset();
                    
                    // Redirect to login page after a delay
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 2000);
                } else {
                    // Registration failed
                    const errorMessage = data.message || 'Pendaftaran gagal. Silakan coba lagi.';
                    
                    // Check for validation errors
                    if (data.errors) {
                        const firstError = Object.values(data.errors)[0];
                        localShowAlert(firstError[0] || errorMessage, 'error');
                        
                        // Highlight error fields
                        for (const field in data.errors) {
                            const element = document.getElementById(field);
                            if (element) {
                                element.style.borderColor = '#F44336';
                                element.style.borderWidth = '2px';
                            }
                        }
                    } else {
                        localShowAlert(errorMessage, 'error');
                    }
                }
                
                // Reset button state
                submitBtn.innerText = originalText;
                submitBtn.disabled = false;
                
            } catch (error) {
                console.error('Registration error:', error);
                localShowAlert('Terjadi kesalahan saat mendaftar. Silakan coba lagi.', 'error');
                
                // Reset button state
                document.querySelector('.submit-btn').innerText = 'DAFTAR';
                document.querySelector('.submit-btn').disabled = false;
            }
        });
        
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
        document.getElementById('password').addEventListener('blur', function() {
            const password = this.value;
            
            if (password && password.length < 8) {
                this.style.borderColor = '#F44336';
                this.style.borderWidth = '2px';
            } else {
                this.style.borderColor = '';
                this.style.borderWidth = '';
            }
        });
        
        // Password confirmation validation
        document.getElementById('password_confirmation').addEventListener('blur', function() {
            const password = document.getElementById('password').value;
            const passwordConfirmation = this.value;
            
            if (passwordConfirmation && password !== passwordConfirmation) {
                this.style.borderColor = '#F44336';
                this.style.borderWidth = '2px';
            } else {
                this.style.borderColor = '';
                this.style.borderWidth = '';
            }
        });
        
        // Role selection handler removed

        // Location functionality removed
        
        // Keyboard accessibility (Enter to submit)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const activeElement = document.activeElement;
                if (activeElement.tagName === 'INPUT' && !document.querySelector('.submit-btn').disabled) {
                    e.preventDefault();
                    document.getElementById('registerButton').click();
                }
            }
        });

        // Focus first input on page load
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.getElementById('name').focus();
            }, 500);
        });
    </script>
</body>
</html>
