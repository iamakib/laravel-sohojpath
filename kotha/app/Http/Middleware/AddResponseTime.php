<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddResponseTime
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);              // কন্ট্রোলারের আগে

        $response = $next($request);           // সামনে এগিয়ে দাও

        $ms = round((microtime(true) - $start) * 1000);
        $response->headers->set('X-Response-Time', $ms . 'ms');   // পরে

        return $response;
    }
}
