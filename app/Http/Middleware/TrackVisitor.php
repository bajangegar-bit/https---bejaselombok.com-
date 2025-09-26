<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\WebsiteVisitor;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip tracking untuk admin routes dan API
        if ($request->is('admin/*') || $request->is('api/*')) {
            return $next($request);
        }

        // Skip tracking untuk assets dan file statis
        if ($request->is('*.js') || $request->is('*.css') || $request->is('*.jpg') || 
            $request->is('*.png') || $request->is('*.gif') || $request->is('*.ico') ||
            $request->is('*.svg') || $request->is('*.woff*') || $request->is('*.ttf')) {
            return $next($request);
        }

        // Skip untuk bot/crawler
        $userAgent = $request->userAgent();
        $bots = ['bot', 'crawler', 'spider', 'scraper', 'facebook', 'whatsapp'];
        foreach ($bots as $bot) {
            if (stripos($userAgent, $bot) !== false) {
                return $next($request);
            }
        }

        // Record visitor jika belum mengunjungi hari ini
        try {
            WebsiteVisitor::recordVisit($request);
        } catch (\Exception $e) {
            // Log error tapi jangan stop request
            Log::error('Failed to track visitor: ' . $e->getMessage());
        }

        return $next($request);
    }
}
