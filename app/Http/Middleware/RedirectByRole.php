<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectByRole
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            return match (auth()->user()->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'agent' => redirect()->route('agent.dashboard'),
                'client' => redirect()->route('client.dashboard'),
                default => redirect()->route('home'),
            };
        }

        return $next($request);
    }
}