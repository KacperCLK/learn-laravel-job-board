<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Employer
{
    public function handle(Request $request, Closure $next)
    {
        // Konieczne jest dodaneie tego middleware do Karnel.php do protected $routeMiddleware
        if (null === $request->user() || null === $request->user()->employer) {
            return redirect()->Route("employer.create")
                ->with('error', 'You need to register as an employer first');
        }

        return $next($request); //run next middleware in de queue
    }
}
