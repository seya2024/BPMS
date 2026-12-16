<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->must_change_password) {
            $route = $request->route()?->getName() ?? '';
            if (!str_contains($route, 'logout') && !str_contains($route, 'profile') && !str_contains($route, 'password')) {
                try {
                    return redirect()->to(filament()->getProfileUrl());
                } catch (\Throwable $e) {
                    // no profile page configured
                }
            }
        }
        return $next($request);
    }
}
