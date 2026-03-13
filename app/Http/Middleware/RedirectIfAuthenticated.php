<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (($request->is('admin') || $request->is('admin/*')) && Auth::guard('admin')->check()) {
            return redirect('/admin/dashboard');
        }

        if (($request->is('erp') || $request->is('erp/*')) && Auth::guard('erp')->check()) {
            return redirect('/erp/dashboard');
        }

        if (Auth::guard('web')->check() && !$this->isAdminOrErpRoute($request)) {
            return redirect('/dashboard');
        }

        return $next($request);
    }

     /**
     * Check if the request is for admin or vendor routes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    private function isAdminOrErpRoute(Request $request): bool
    {
        return $request->is('admin/*') || $request->is('erp/*') || $request->is('admin') || $request->is('erp');
    }
}
