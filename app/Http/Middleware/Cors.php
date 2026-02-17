<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Cors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // header('Access-Control-Allow-Origin: *');
        // header('Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE');
        // header('Access-Control-Allow-Headers: Origin, Content-Type, Accept, Authorization, X-Request-With');
        // header('Access-Control-Allow-Credentials: true');
        // $response->header('Access-Control-Allow-Origin', '*');
        // return $response;
        return $next($request)
        ->header('Access-Control-Allow-Origin', "*")
        ->header('Access-Control-Allow-Methods', "GET, POST, PUT, DELETE, OPTIONS")
        ->header('Access-Control-Allow-Headers', "Content-Type, Origin, Accept, Authorization, X-Requested-With, Application");
    }
}
