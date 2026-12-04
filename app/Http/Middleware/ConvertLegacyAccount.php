<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Closure;
use Illuminate\Support\Facades\Auth;

class ConvertLegacyAccount
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next): mixed
    {
        if ($this->shouldCheckForLegacyAccount($request)) {
            if ($this->isLegacyAccount($request)) {
                return redirect('/auth/convert');
            }
        }
        return $next($request);
    }

    protected function shouldCheckForLegacyAccount(Request $request): bool
    {
        return Auth::check()
            && !$request->isXmlHttpRequest()
            && $request->method() == 'GET'
            && !$request->is('auth/*')
            && !$request->is('api/*')
            && !$request->is('ban/*')
            && !$request->is('wiki/page/TWHL:_Site_Rules')
            && !$request->is('wiki/page/TWHL:_Site_Policies');
    }

    protected function isLegacyAccount(Request $request): bool
    {
        $user = Auth::user();
        return $user && !!$user->legacy_password;
    }
}
