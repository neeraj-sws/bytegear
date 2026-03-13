<?php 
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ErpMiddleware
{
    public function handle($request, Closure $next)
    { 
        if (!Auth::guard('erp')->check()) {
            return redirect()->route('erp.login');
        }

        return $next($request);
    }
}
