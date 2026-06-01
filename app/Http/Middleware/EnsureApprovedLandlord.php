<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedLandlord
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->role === 'landlord' && $user->status === 'pending' && ! $request->routeIs('filament.landlord.pages.dashboard')) {
            return redirect('/landlord');
        }

        return $next($request);
    }
}
