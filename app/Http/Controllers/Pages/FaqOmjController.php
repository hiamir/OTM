<?php

namespace App\Http\Controllers\Pages;

class FaqOmjController extends BasePageController
{
    public function index()
    {
        return $this->render(
            'frequently-asked-questions',  // page slug
            'pages.cms-page',          // blade view
            [
                'title'           => 'Frequently Asked Questions | Oman Medical Journal',
                'pageTitle'       => 'Frequently Asked Questions',
                'metaDescription' => 'Oman Medical Journal FAQ: Answers to common questions on manuscript submissions, author guidelines, open access publishing, peer review, and no-fee policies. Submit with confidence!',
            ]
        );
    }
}
