<?php

namespace App\Http\Controllers\Pages;

class PeerReviewGuidelinesController extends BasePageController
{
    public function index()
    {
        return $this->render(
            'guidelines-for-author',  // page slug
            'pages.cms-page',          // blade view
            [
                'title'           => 'Guidelines for Authors | Oman Medical Journal',
                'pageTitle'       => 'Guidelines for Author',
                'metaDescription' => 'Guidelines for Authors submitting to Oman Medical Journal',
            ]
        );
    }
}
