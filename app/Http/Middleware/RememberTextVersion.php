<?php

namespace App\Http\Middleware;

use App\Services\TextDrafts;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RememberTextVersion
{
    /**
     * @param  Closure(Request):Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        TextDrafts::remember($request);

        return $next($request);
    }
}
