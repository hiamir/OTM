<?php

namespace App\Traits;


use App\Models\Tenant;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

trait Routing
{
    //      GET TENANT FROM URL
    //                                                                                        //
    public static function getSubdomain($tenant): ?string
    {
        $hostname = Request::getHttpHost();

        $parts = explode('.', $hostname);
        if (in_array($tenant, $parts, true)) {
            $isLocalhost = count($parts) === 1;
            $isIpAddress = count(array_filter($parts, 'is_numeric')) === count($parts);

            // If we're on localhost or an IP address, then we're not visiting a subdomain.
            $isACentralDomain = in_array($hostname, config('tenancy.central_domains'), true);
            $notADomain = $isLocalhost || $isIpAddress;
            $thirdPartyDomain = !Str::endsWith($hostname, config('tenancy.central_domains'));

            if ($isACentralDomain || $notADomain || $thirdPartyDomain) {
                return null;
            }
            $tenant = Tenant::with('domains')->where('id', $tenant)->first();
            $domains = $tenant->domains->pluck('domain')->toArray();

            return (in_array($parts[1], $domains, true)) ? $parts[1] : null;
        }

//            Notification::make()->danger()->title('Tenant not found!');

        return null;

    }

//       GET SUBDOMAIN FROM URL                                                                  //

    public static function attach_tenant_domain(): array
    {
        return [
            'tenant' => self::tenant(),
            'domain' => self::domain()
        ];
    }


//      GET TENANT FROM ROUTE                                                                                         //

    public static function tenant()
    {
        return Request::route()->originalParameters()['tenant'] ?? null;
    }

//      GET TENANT FROM ROUTE                                                                                         //

    public static function domain()
    {
        return Request::route()->originalParameters()['domain'] ?? null;
    }

//      ATTACH TENANT AND DOMAIN AS ARRAY                                                                             //

    public static function isTenant(): bool
    {
        if(Schema::hasTable('tenants')) {
            $tenant = Tenant::find(self::tenant_from_url());

            return $tenant !== null;
        }
        return false;

    }

    public static function tenant_from_url()
    {
        $hostname = Request::getHost();
        $parts = explode('.', $hostname);
        return $parts[0];
    }

    public static function is_tenant_in_url(): bool
    {
        $hostname = Request::getHost();
        return (str_contains($hostname, "."));
    }
}
