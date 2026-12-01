<?php

namespace App\Http\Middleware;

use App\Models\Location;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocation
{
    public function handle(Request $request, Closure $next): Response
    {
        $location = $request->route('location');

        if (! $location instanceof Location) {
            $location = Location::where('slug', $location)->firstOrFail();
        }

        session(['location' => $location->slug]);
        View::share('location', $location);

        return $next($request);
    }
}