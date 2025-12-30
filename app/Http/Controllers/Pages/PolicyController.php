<?php

namespace App\Http\Controllers\Pages;

class PolicyController extends BasePageController
{
    public function index()
    {
        return $this->render(
            'policy',  // page slug
            'pages.cms-page',          // blade view
            [
                'title'           => 'Policy | Oman Medical Journal',
                'pageTitle'       => 'Policy',
                'metaDescription' => 'Oman Medical Journal Editorial Policy: Guided by ICMJE recommendations and COPE ethics. Details on publication standards, peer review, conflicts of interest, and open access publishing.',
            ]
        );
    }
}
