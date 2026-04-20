<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {
        // Track visitor if not a bot
        $userAgent = $request->userAgent();
        $isBot = preg_match('/bot|crawler|spider|scraper/i', $userAgent);
        
        if (!$isBot) {
            // Check if visitor already tracked in last 30 minutes
            $recentVisitor = Visitor::where('ip_address', $request->ip())
                ->where('visited_at', '>=', now()->subMinutes(30))
                ->first();
            
            if (!$recentVisitor) {
                Visitor::create([
                    'ip_address' => $request->ip(),
                    'user_agent' => $userAgent,
                    'visited_at' => now(),
                    'page_url' => $request->fullUrl(),
                    'referrer' => $request->headers->get('referer')
                ]);
            }
        }
        
        return $next($request);
    }
}