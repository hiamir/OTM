<?php

namespace App\Http\Controllers;

use App\Models\DepartmentData;
use App\Models\Tenant;
use App\Models\Website;
use App\Traits\Eloquent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StartController extends Controller // Extend the base Controller class
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tenant = Tenant::with('domains')->find('omj');
        if (!$tenant) abort(404);

        tenancy()->initialize($tenant);

        $website = Website::with(['organization','accessPolicy','metrics','images','department'])
            ->whereHas('organization', fn ($q) => $q->where('abbreviation', 'OMSB'))
            ->first();

        if (!$website) {
            tenancy()->end();
            abort(404);
        }

        $tenantDomain = $tenant->domains->first()->domain;

        $tenantMediaUrl = function ($identifier) use ($website, $tenantDomain) {
            $media = $website->images
                ->where('identifier', $identifier)
                ->first()?->getFirstMedia('logos');

            if (!$media) {
                return null;
            }

            // ✅ Get absolute URL from Spatie
            $absoluteUrl = $media->getUrl();

            // ✅ Extract relative path safely
            $relativePath = parse_url($absoluteUrl, PHP_URL_PATH);

            // ✅ Prepend tenant domain
            return "http://{$tenantDomain}:8000{$relativePath}";
        };

        $metric_names = [];
        foreach ($website->metrics ?? [] as $metric) {
            $metric_names[Str::slug($metric->name)] = [
                'name'  => $metric->name,
                'value' => $metric->value,
                'unit'  => $metric->unit,
            ];
        }

        $omj = [
            'organization_name' => $website->organization->name ?? '',
            'department_name'   => $website->department
                ? DepartmentData::find($website->department->department_data_id)?->name
                : '',
            'access_policy' => $website->accessPolicy->name ?? '',
            'metrics'       => $metric_names,

            // ✅ Correct tenant URLs
            'logo2040'     => $tenantMediaUrl('vision_logo_light'),
            'company_logo' => $tenantMediaUrl('company_logo_dark'),
        ];

        tenancy()->end();

        return view('pages.home', compact('omj'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('omj.create'); // Return a view for creating a website
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:255',
            // Add other validation rules as needed
        ]);

        Website::create($validated); // Create a new website in the tenant's database
        return redirect()->route('start.index')->with('success', 'Website created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Website $website)
    {
        return view('omj.show', compact('website')); // Return a view to display the website
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Website $website)
    {
        return view('omj.edit', compact('website')); // Return a view to edit the website
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Website $website)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:255',
            // Add other validation rules as needed
        ]);

        $website->update($validated); // Update the website in the tenant's database
        return redirect()->route('start.index')->with('success', 'Website updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Website $website)
    {
        $website->delete(); // Delete the website from the tenant's database
        return redirect()->route('start.index')->with('success', 'Website deleted successfully.');
    }
}
