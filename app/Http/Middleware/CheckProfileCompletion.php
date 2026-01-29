<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckProfileCompletion
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'patient') {
            // If patient doesn't have a patient record yet or profile is incomplete
            if (!$user->patient || !$user->patient->is_profile_complete) {
                // Allow access to logout and profile edit/update routes
                if (!$request->routeIs('patient.profile.*') && !$request->routeIs('logout')) {
                    return redirect()->route('patient.profile.edit')
                        ->with('warning', 'Please complete your profile before accessing other features.');
                }
            }
        }

        return $next($request);
    }
}
