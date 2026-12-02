<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasQuester
// This check will be used to ensure that a user has a quester profile before being to access routes that require one.
// This stops the user from simply typing in a URL to bypass the quester creation page and will redirect them to the creation page.
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && !$request->user()->quester) {
            return redirect()->route('questers.create');
        }

        return $next($request);
    }
}
