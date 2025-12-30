<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Services\Cms\PageResolver;

class BasePageController extends Controller
{
    protected PageResolver $pageResolver;

    public function __construct(PageResolver $pageResolver)
    {
        $this->pageResolver = $pageResolver;
    }

    protected function render(string $pageSlug, string $bladeView, array $extraData = [])
    {
        $data = $this->pageResolver->resolve($pageSlug);

        // Merge extra data (metadata like title, pageTitle, metaDescription)
        $data = array_merge($data, $extraData);

        return view($bladeView, [
            'page'               => $data['pageArray'],
            'directContentBlocks'=> $data['directContentBlocks'],
            'omj'                => $data['omj'],
            'title'              => $data['title'] ?? 'CMS Page',
            'pageTitle'          => $data['pageTitle'] ?? '',
            'metaDescription'    => $data['metaDescription'] ?? '',
            'htmlId'             => $data['htmlId'] ?? 'cms-page',
            'htmlClass'          => $data['htmlClass'] ?? 'internal-page scroll-smooth',
            'bodyClass'          => $data['bodyClass'] ?? 'cms-body bg-gray-50',
        ]);
    }
}
