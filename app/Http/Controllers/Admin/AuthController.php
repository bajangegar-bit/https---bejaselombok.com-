<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        // Redirect to dashboard if already authenticated
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        // Check if IP is temporarily blocked
        $this->checkIPBlocking(request());

        $demoUser = \App\Models\User::where('email', 'admin@example.com')->first();
        $demoEmail = $demoUser ? $demoUser->email : 'admin@example.com';

        // Get remaining lockout time if any
        $lockoutTime = $this->getLockoutTime(request());

        return view('admin.auth.login', compact('demoEmail', 'lockoutTime'));
    }

    /**
     * Handle admin login attempt.
     */
    public function login(Request $request)
    {
        // Security headers
        $this->addSecurityHeaders();
        
        // Check rate limiting and IP blocking first
        $this->checkRateLimit($request);
        $this->checkIPBlocking($request);
        
        // Log login attempt
        $this->logLoginAttempt($request);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        // Add additional security checks
        $this->validateSecurityChecks($request);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            // Clear failed attempts on successful login
            $this->clearFailedAttempts($request);
            
            // Log successful login
            Log::info('Admin login successful', [
                'email' => $credentials['email'],
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'timestamp' => now()
            ]);

            return redirect()->intended(route('admin.dashboard'));
        }

        // Handle failed login
        $this->handleFailedLogin($request, $credentials['email']);

        throw ValidationException::withMessages([
            'email' => __('Email atau password yang Anda masukkan salah. Silakan coba lagi.'),
        ]);
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Log logout
        Log::info('Admin logout', [
            'email' => $user->email ?? 'unknown',
            'ip' => $request->ip(),
            'timestamp' => now()
        ]);

        return redirect()->route('admin.login');
    }

    /**
     * Check rate limiting for login attempts
     */
    protected function checkRateLimit(Request $request)
    {
        $key = 'login_attempts_' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) { // 5 attempts per minute
            $seconds = RateLimiter::availableIn($key);
            
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }
    }

    /**
     * Check if IP is blocked due to suspicious activity
     */
    protected function checkIPBlocking(Request $request)
    {
        $ip = $request->ip();
        $blockKey = 'blocked_ip_' . $ip;
        
        if (Cache::has($blockKey)) {
            $blockedUntil = Cache::get($blockKey);
            $remainingTime = Carbon::parse($blockedUntil)->diffInMinutes(now());
            
            if ($remainingTime > 0) {
                abort(429, "IP Anda diblokir selama {$remainingTime} menit karena aktivitas mencurigakan.");
            } else {
                Cache::forget($blockKey);
            }
        }
    }

    /**
     * Get remaining lockout time
     */
    protected function getLockoutTime(Request $request)
    {
        $key = 'login_attempts_' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return RateLimiter::availableIn($key);
        }
        
        return null;
    }

    /**
     * Handle failed login attempts
     */
    protected function handleFailedLogin(Request $request, string $email)
    {
        $ip = $request->ip();
        $key = 'login_attempts_' . $ip;
        $failedKey = 'failed_login_' . $ip;
        
        // Increment rate limiter
        RateLimiter::hit($key, 60); // 1 minute decay
        
        // Track failed attempts for IP blocking
        $failedAttempts = Cache::get($failedKey, 0) + 1;
        Cache::put($failedKey, $failedAttempts, 3600); // 1 hour
        
        // Block IP after 10 failed attempts
        if ($failedAttempts >= 10) {
            $blockDuration = min(60 * pow(2, floor($failedAttempts / 10)), 1440); // Exponential backoff, max 24 hours
            Cache::put('blocked_ip_' . $ip, now()->addMinutes($blockDuration), $blockDuration * 60);
            
            Log::warning('IP blocked due to excessive failed login attempts', [
                'ip' => $ip,
                'attempts' => $failedAttempts,
                'block_duration_minutes' => $blockDuration,
                'timestamp' => now()
            ]);
        }

        // Log failed attempt
        Log::warning('Failed admin login attempt', [
            'email' => $email,
            'ip' => $ip,
            'user_agent' => $request->userAgent(),
            'failed_attempts' => $failedAttempts,
            'timestamp' => now()
        ]);
    }

    /**
     * Clear failed attempts on successful login
     */
    protected function clearFailedAttempts(Request $request)
    {
        $ip = $request->ip();
        Cache::forget('login_attempts_' . $ip);
        Cache::forget('failed_login_' . $ip);
        RateLimiter::clear('login_attempts_' . $ip);
    }

    /**
     * Log login attempts for monitoring
     */
    protected function logLoginAttempt(Request $request)
    {
        $logData = [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now(),
            'referer' => $request->header('referer'),
            'email_provided' => $request->filled('email')
        ];

        // Check for suspicious patterns
        if ($this->isSuspiciousRequest($request)) {
            Log::warning('Suspicious login attempt detected', $logData);
        } else {
            Log::info('Login attempt', $logData);
        }
    }

    /**
     * Check for suspicious request patterns
     */
    protected function isSuspiciousRequest(Request $request): bool
    {
        $userAgent = $request->userAgent();
        $suspiciousPatterns = [
            'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget', 'python', 'php'
        ];

        foreach ($suspiciousPatterns as $pattern) {
            if (stripos($userAgent, $pattern) !== false) {
                return true;
            }
        }

        // Check if request is coming without proper headers
        if (empty($userAgent) || empty($request->header('accept'))) {
            return true;
        }

        return false;
    }

    /**
     * Validate additional security checks
     */
    protected function validateSecurityChecks(Request $request)
    {
        // Check for SQL injection patterns
        $inputs = $request->all();
        foreach ($inputs as $input) {
            if (is_string($input) && $this->containsSQLInjection($input)) {
                Log::critical('SQL injection attempt detected', [
                    'ip' => $request->ip(),
                    'input' => $input,
                    'timestamp' => now()
                ]);
                abort(403, 'Permintaan tidak valid.');
            }
        }

        // Check for XSS patterns
        foreach ($inputs as $input) {
            if (is_string($input) && $this->containsXSS($input)) {
                Log::critical('XSS attempt detected', [
                    'ip' => $request->ip(),
                    'input' => $input,
                    'timestamp' => now()
                ]);
                abort(403, 'Permintaan tidak valid.');
            }
        }
    }

    /**
     * Check for SQL injection patterns
     */
    protected function containsSQLInjection(string $input): bool
    {
        $sqlPatterns = [
            '/(\b(SELECT|INSERT|UPDATE|DELETE|DROP|CREATE|ALTER|EXEC|UNION|SCRIPT)\b)/i',
            '/(\b(OR|AND)\s+\d+\s*=\s*\d+)/i',
            '/(\'\s*(OR|AND)\s*\'\s*=\s*\')/i',
            '/(\-\-|\#|\/\*|\*\/)/i'
        ];

        foreach ($sqlPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check for XSS patterns
     */
    protected function containsXSS(string $input): bool
    {
        $xssPatterns = [
            '/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi',
            '/javascript:/i',
            '/on\w+\s*=/i',
            '/<iframe\b/i',
            '/<object\b/i',
            '/<embed\b/i'
        ];

        foreach ($xssPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Add security headers
     */
    protected function addSecurityHeaders()
    {
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }
}
