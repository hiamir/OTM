<?php

namespace App\Http\Controllers\Pages;

class AboutOmjController extends BasePageController
{
    public function index()
    {
        return $this->render(
            'about-oman-medical-journal',  // page slug
            'pages.cms-page',          // blade view
            [
                'title'           => 'About Oman Medical Journal | Oman Medical Journal',
                'pageTitle'       => 'About Oman Medical Journal',
                'metaDescription' => 'About Oman Medical Journal',
            ]
        );
    }
}
