<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-Frame-Options" content="DENY">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-XSS-Protection" content="1; mode=block">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title>Masuk - {{ config('app.name') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #fafafa;
            color: #202124;
            line-height: 1.5;
        }

        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 24px;
        }

        .login-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 448px;
            padding: 48px 40px 36px;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 24px;
        }

        .logo {
            font-family: 'Google Sans', sans-serif;
            font-size: 24px;
            font-weight: 400;
            color: #5f6368;
            letter-spacing: -0.5px;
        }

        .welcome-text {
            font-size: 24px;
            font-weight: 400;
            color: #202124;
            margin-bottom: 8px;
            text-align: center;
        }

        .subtitle {
            font-size: 16px;
            color: #5f6368;
            text-align: center;
            margin-bottom: 36px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dadce0;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.2s ease;
            outline: none;
            background: transparent;
        }

        .form-input:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 1px #1a73e8;
        }

        .form-input:invalid {
            border-color: #d93025;
        }

        .input-wrapper {
            position: relative;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #5f6368;
            cursor: pointer;
            padding: 4px;
            font-size: 14px;
        }

        .show-password:hover {
            color: #202124;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 36px;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
        }

        .checkbox {
            margin-right: 8px;
        }

        .checkbox-label {
            font-size: 14px;
            color: #5f6368;
            cursor: pointer;
        }

        .btn-primary {
            background: #1a73e8;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s ease;
            min-width: 80px;
        }

        .btn-primary:hover:not(:disabled) {
            background: #1557b0;
        }

        .btn-primary:disabled {
            background: #f1f3f4;
            color: #5f6368;
            cursor: not-allowed;
        }

        .btn-secondary {
            background: transparent;
            color: #1a73e8;
            border: 1px solid #dadce0;
            border-radius: 4px;
            padding: 9px 23px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background: #f8f9fa;
            border-color: #c4c7c5;
        }

        .button-row {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 36px;
        }

        .error-message {
            color: #d93025;
            font-size: 14px;
            margin-top: 8px;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .security-notice {
            background: #e8f0fe;
            border-left: 4px solid #1a73e8;
            padding: 12px 16px;
            margin-top: 24px;
            border-radius: 0 4px 4px 0;
        }

        .security-notice-title {
            font-size: 14px;
            font-weight: 500;
            color: #1a73e8;
            margin-bottom: 4px;
        }

        .security-notice-text {
            font-size: 13px;
            color: #5f6368;
            line-height: 1.4;
        }

        .lockout-alert {
            background: #fce8e6;
            border: 1px solid #fcad9b;
            border-radius: 4px;
            padding: 16px;
            margin-bottom: 24px;
            text-align: center;
        }

        .lockout-title {
            color: #d93025;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .lockout-timer {
            color: #d93025;
            font-family: 'Roboto Mono', monospace;
            font-weight: 500;
        }

        .demo-hint {
            background: #f1f3f4;
            border-radius: 4px;
            padding: 16px;
            margin-top: 24px;
            text-align: center;
        }

        .demo-title {
            font-size: 14px;
            font-weight: 500;
            color: #5f6368;
            margin-bottom: 8px;
        }

        .demo-credentials {
            font-size: 13px;
            color: #5f6368;
            margin-bottom: 12px;
        }

        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #ffffff40;
            border-top: 2px solid #ffffff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .honeypot {
            position: absolute !important;
            left: -9999px !important;
            width: 1px !important;
            height: 1px !important;
            overflow: hidden !important;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
                margin: 16px;
            }
            
            .button-row {
                flex-direction: column-reverse;
            }
            
            .btn-primary, .btn-secondary {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <!-- Logo -->
            <div class="logo-container">
                <div class="logo">{{ config('app.name') }}</div>
            </div>

            <!-- Welcome Text -->
            <h1 class="welcome-text">Masuk</h1>
            <p class="subtitle">ke panel administrasi</p>

            <!-- Lockout Alert -->
            @if(isset($lockoutTime) && $lockoutTime > 0)
            <div class="lockout-alert">
                <div class="lockout-title">Akun terkunci sementara</div>
                <div class="lockout-timer">
                    Coba lagi dalam <span id="lockout-countdown">{{ $lockoutTime }}</span> detik
                </div>
            </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('admin.login') }}" id="loginForm" novalidate>
                @csrf
                
                <!-- Honeypot -->
                <input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off">

                <!-- Email -->
                <div class="form-group">
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="form-input"
                        placeholder="Email"
                        value="{{ old('email', $demoEmail ?? '') }}"
                        autocomplete="username"
                        required
                        maxlength="255"
                    >
                    @error('email')
                        <div class="error-message">
                            <span>⚠</span>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-input"
                            placeholder="Kata sandi"
                            autocomplete="current-password"
                            required
                            minlength="6"
                            maxlength="255"
                        >
                        <button type="button" class="show-password" onclick="togglePassword()" tabindex="-1">
                            <span id="password-toggle-text">Tampilkan</span>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <span>⚠</span>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="remember-row">
                    <div class="checkbox-wrapper">
                        <input type="checkbox" id="remember" name="remember" class="checkbox">
                        <label for="remember" class="checkbox-label">Tetap masuk</label>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="button-row">
                    <button 
                        type="button" 
                        class="btn-secondary" 
                        onclick="fillDemoAccount()"
                        @if(!isset($demoEmail)) style="display: none;" @endif
                    >
                        Akun demo
                    </button>
                    <button 
                        type="submit" 
                        class="btn-primary" 
                        id="submitBtn"
                        @if(isset($lockoutTime) && $lockoutTime > 0) disabled @endif
                    >
                        <span id="submitBtnText">Berikutnya</span>
                        <span id="submitBtnLoading" style="display: none;">
                            <span class="spinner"></span>
                        </span>
                    </button>
                </div>
            </form>

            <!-- Security Notice -->
            <div class="security-notice">
                <div class="security-notice-title">Keamanan akun</div>
                <div class="security-notice-text">
                    Login dibatasi 5 percobaan per menit. IP akan diblokir setelah 10 kali gagal.
                </div>
            </div>

            <!-- Demo Account Info -->
            @if(isset($demoEmail))
            <div class="demo-hint">
                <div class="demo-title">Akun Demo</div>
                <div class="demo-credentials">
                    Email: {{ $demoEmail }}<br>
                    Password: password123
                </div>
            </div>
            @endif
        </div>
    </div>

    <script>
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email').focus();
            
            @if(isset($lockoutTime) && $lockoutTime > 0)
            startLockoutCountdown({{ $lockoutTime }});
            @endif
            
            setupFormSecurity();
        });

        // Demo account fill
        function fillDemoAccount() {
            document.getElementById('email').value = '{{ $demoEmail ?? "admin@example.com" }}';
            document.getElementById('password').value = 'password123';
            document.getElementById('password').focus();
        }

        // Password visibility toggle
        function togglePassword() {
            const input = document.getElementById('password');
            const text = document.getElementById('password-toggle-text');
            
            if (input.type === 'password') {
                input.type = 'text';
                text.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                text.textContent = 'Tampilkan';
            }
        }

        // Lockout countdown
        function startLockoutCountdown(seconds) {
            const element = document.getElementById('lockout-countdown');
            const submitBtn = document.getElementById('submitBtn');
            
            const timer = setInterval(() => {
                if (seconds <= 0) {
                    clearInterval(timer);
                    location.reload();
                    return;
                }
                element.textContent = seconds;
                seconds--;
            }, 1000);
        }

        // Form security setup
        function setupFormSecurity() {
            const form = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitBtnText = document.getElementById('submitBtnText');
            const submitBtnLoading = document.getElementById('submitBtnLoading');
            
            form.addEventListener('submit', function(e) {
                if (submitBtn.disabled) {
                    e.preventDefault();
                    return false;
                }
                
                // Show loading state
                submitBtn.disabled = true;
                submitBtnText.style.display = 'none';
                submitBtnLoading.style.display = 'inline-flex';
                
                // Fallback timeout
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtnText.style.display = 'inline';
                    submitBtnLoading.style.display = 'none';
                }, 10000);
            });
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'd') {
                e.preventDefault();
                fillDemoAccount();
            }
        });

        // Basic security monitoring
        let attempts = 0;
        document.getElementById('loginForm').addEventListener('submit', function() {
            attempts++;
            if (attempts > 3) {
                console.log('Multiple login attempts detected');
            }
        });
    </script>
</body>
</html>
