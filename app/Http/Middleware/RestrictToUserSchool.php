<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictToUserSchool
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            return $next($request);
        }

        // Super admins can manage all schools
        if (method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
            return $next($request);
        }

        $school = $user->school;
        if (!$school) {
            abort(403, 'No school assigned to this account.');
        }

        // If a school_slug is present in query or route, enforce it matches user's school
        $routeParameters = $request->route()?->parameters() ?? [];
        $routeSchoolSlug = $routeParameters['school_slug'] ?? null;
        $querySchoolSlug = $request->query('school_slug');

        if ($routeSchoolSlug && $routeSchoolSlug !== $school->slug) {
            abort(403, 'You are not allowed to access this school.');
        }

        if ($querySchoolSlug && $querySchoolSlug !== $school->slug) {
            abort(403, 'You are not allowed to access this school.');
        }

        // Ensure downstream gets the user's school_slug if not explicitly provided
        if (!$querySchoolSlug) {
            $request->merge(['school_slug' => $school->slug]);
        }

        return $next($request);
    }
}


