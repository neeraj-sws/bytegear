<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Authenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$guards): Response
    {

        if ($this->isAdminRoute($request) && !Auth::guard('admin')->check()) {
            return redirect('/admin/login');
        }

        if ($this->isErpRoute($request) && !Auth::guard('erp')->check()) {
            return redirect('/erp/login');
        }

        if (!Auth::guard('web')->check() && !$this->isAdminRoute($request) && !$this->isErpRoute($request)) {
            return redirect('/login');
        }

        return $next($request);
    }


    /**
     * Check if the request is for admin routes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    private function isAdminRoute(Request $request): bool
    {
        return $request->is('admin') || $request->is('admin/*');
    }

    /**
     * Check if the request is for vendor routes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    private function isErpRoute(Request $request): bool
    {
        return $request->is('erp') || $request->is('erp/*');
    }

}
