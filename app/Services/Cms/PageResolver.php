<?php

namespace App\Services\Cms;

use App\Models\Tenant;
use App\Models\Website;
use App\Models\WebsiteHasPage;
use App\Models\WebsitePageHasContentBlock;
use App\Models\WebsitePageContentType;
use App\Models\DepartmentData;
use Illuminate\Support\Str;

class PageResolver
{
    /**
     * Resolve a page by slug and normalize all content blocks
     */
    public function resolve(string $pageSlug): array
    {
        $tenant = Tenant::with('domains')->find('omj');
        abort_if(!$tenant, 404);

        return $tenant->run(function () use ($tenant, $pageSlug) {

            $website = Website::with([
                'organization', 'accessPolicy', 'metrics', 'images', 'department'
            ])
                ->whereHas('organization', fn($q) => $q->where('abbreviation', 'OMSB'))
                ->firstOrFail();

            $tenantDomain = $tenant->domains->first()->domain;

            $tenantMediaUrl = function ($identifier) use ($website, $tenantDomain) {
                $media = $website->images
                    ->where('identifier', $identifier)
                    ->first()?->getFirstMedia('logos');

                if (!$media) return null;

                $relativePath = parse_url($media->getUrl(), PHP_URL_PATH);
                return "http://{$tenantDomain}:8000{$relativePath}";
            };

            // Metrics
            $metrics = [];
            foreach ($website->metrics ?? [] as $metric) {
                $metrics[Str::slug($metric->name)] = [
                    'name'  => $metric->name,
                    'value' => $metric->value,
                    'unit'  => $metric->unit,
                ];
            }

            // Shared OMJ data
            $omj = [
                'organization_name' => $website->organization->name ?? '',
                'department_name'   => $website->department
                    ? DepartmentData::find($website->department->department_data_id)?->name
                    : '',
                'access_policy' => $website->accessPolicy->name ?? '',
                'metrics'       => $metrics,
                'logo2040'      => $tenantMediaUrl('vision_logo_light'),
                'company_logo'  => $tenantMediaUrl('company_logo_dark'),
            ];

            // Page
            $page = WebsiteHasPage::where('website_id', $website->id)
                ->where('slug', $pageSlug)
                ->with([
                    'sections' => fn($q) => $q->where('is_visible', true)->orderBy('position'),
                    'sections.contents' => fn($q) => $q->orderBy('position'),
                    'sections.contents.children' => fn($q) => $q->orderBy('position'),
                ])
                ->firstOrFail();

            $pageArray = $page->toArray();

            // Remove empty sections
            $pageArray['sections'] = array_filter($pageArray['sections'] ?? [], fn($section) => !empty($section['contents']));

            // Add slugs for sidebar links
            foreach ($pageArray['sections'] as &$section) {
                $section['slug'] = Str::slug($section['name'] ?? 'section');
            }

            $this->normalizeSections($pageArray['sections']);

            // Direct content blocks (outside sections)
            $directContentBlocks = WebsitePageHasContentBlock::where('website_has_page_id', $page->id)
                ->orderBy('position')
                ->get()
                ->map(fn($b) => $this->normalizeBlock($b->toArray()))
                ->toArray();

            return compact('pageArray', 'directContentBlocks', 'omj');
        });
    }

    /* ----------------------------
       Normalize sections & blocks
    ----------------------------- */
    private function normalizeSections(array &$sections): void
    {
        foreach ($sections as &$section) {
            foreach ($section['contents'] ?? [] as &$block) {
                $block = $this->normalizeBlock((array)$block);

                // Recursively normalize children
                if (!empty($block['children'])) {
                    $block['children'] = array_filter($block['children'], fn($c) => !empty($c['content']));
                    $this->normalizeSections($block['children']);
                }
            }
        }
    }

    private function normalizeBlock(array $block): array
    {
        $contentData = $block['content'][0] ?? [];
        $type = WebsitePageContentType::find($contentData['website_page_content_type_id'] ?? null);
        $slug = $type?->slug ?? 'paragraph';

        $block['content_type_slug'] = $slug;
        $block['content'] = [$contentData];

        return match($slug) {
            'title' => $block + ['title' => $contentData['title'] ?? ''],
            'subtitle' => $block + ['subtitle' => $contentData['subtitle'] ?? ''],
            'paragraph' => $block + ['paragraph' => $contentData['paragraph'] ?? ''],
            'list-item' => $block + [
                    'items' => $contentData['items'] ?? [],
                    'ordered' => $contentData['ordered'] ?? false,
                ],
            'link' => $block + [
                    'url' => $contentData['url'] ?? '#',
                    'text' => $contentData['text'] ?? 'Link',
                    'target' => $contentData['target'] ?? '_blank',
                ],
            'media' => $block + [
                    'media_url' => $contentData['url'] ?? '',
                    'alt' => $contentData['alt'] ?? 'Image',
                ],
            default => $block,
        };
    }
}
