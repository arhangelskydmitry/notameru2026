<?php

namespace App\Http\Middleware;

use App\Support\SiteContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StagingNoIndex
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (SiteContext::shouldNoIndex($request)) {
            $response->headers->set('X-Robots-Tag', SiteContext::robotsDirective());
        }

        return $response;
    }
}
