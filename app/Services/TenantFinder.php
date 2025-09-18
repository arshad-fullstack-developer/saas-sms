<?php

namespace App\Services;

use App\Models\Landlord\Tenant;
use Spatie\Multitenancy\TenantFinder\TenantFinder as BaseTenantFinder;
use Illuminate\Http\Request;

class TenantFinder extends BaseTenantFinder
{
    public function findForRequest(Request $request): ?Tenant
    {
        // Get the domain from the request
        $host = $request->getHost();
        
        // Remove 'www.' prefix if present
        $domain = preg_replace('/^www\./', '', $host);
        
        // Find tenant by domain
        $tenant = Tenant::where('domain', $domain)->first();
        
        if ($tenant) {
            return $tenant;
        }
        
        // If no tenant found by exact domain, try to find by subdomain
        // For example: school1.yourdomain.com -> school1
        $subdomain = $this->extractSubdomain($host);
        if ($subdomain) {
            $tenant = Tenant::where('domain', $subdomain)->first();
            if ($tenant) {
                return $tenant;
            }
        }
        
        return null;
    }
    
    /**
     * Extract subdomain from host
     */
    private function extractSubdomain(string $host): ?string
    {
        $parts = explode('.', $host);
        
        // If we have at least 3 parts (subdomain.domain.tld), return the subdomain
        if (count($parts) >= 3) {
            return $parts[0];
        }
        
        return null;
    }
}
