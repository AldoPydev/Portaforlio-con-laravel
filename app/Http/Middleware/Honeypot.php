<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Honeypot
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Condicional, si el input Honeypot no esta vacio, envia un error 401
        if($request->has(key: 'honeypot') && ! empty($request->honeypot))
        {

            abort(code:401);
        }

        return $next($request);
    }
}
