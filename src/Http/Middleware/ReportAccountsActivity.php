<?php

namespace LuisML\AccountsClient\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @deprecated Activity is no longer reported to Accounts (it cost an HTTP call inside the person's
 *             own request). The alias stays only so existing route groups keep working; remove it from them.
 */
class ReportAccountsActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }
}
