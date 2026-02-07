<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Organization;

class EnsureOrganization
{
    /**
     * Handle an incoming request.
     * 
     * This middleware resolves the current organization from the subdomain
     * and makes it available to the application.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        // Superadmin can access without organization
        if ($user && $user->isSuperadmin()) {
            // Check if superadmin is viewing a specific organization
            $orgId = session('superadmin_viewing_org');
            if ($orgId) {
                $organization = Organization::find($orgId);
                if ($organization) {
                    app()->instance('current_organization', $organization);
                    view()->share('currentOrganization', $organization);
                }
            }
            return $next($request);
        }
        
        // For regular users, get organization from subdomain or user
        $organization = null;
        
        // Try to get from subdomain
        $host = $request->getHost();
        $parts = explode('.', $host);
        if (count($parts) >= 2) {
            $subdomain = $parts[0];
            // Skip if it's www, localhost, or the main domain
            if (!in_array($subdomain, ['www', 'localhost', '127'])) {
                $organization = Organization::where('domain', $subdomain)->first();
            }
        }
        
        // Fallback to user's organization
        if (!$organization && $user && $user->organization_id) {
            $organization = $user->organization;
        }
        
        // If we have an organization, bind it
        if ($organization) {
            if (!$organization->isActive()) {
                abort(403, 'This organization has been suspended.');
            }
            
            app()->instance('current_organization', $organization);
            view()->share('currentOrganization', $organization);
        }
        
        return $next($request);
    }
}
