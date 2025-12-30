<?php

namespace App\Http\Controllers\Pages;

class GuidelinesForReviewerController extends BasePageController
{
    public function index()
    {
        return $this->render(
            'guidelines-for-reviewer',  // page slug
            'pages.cms-page',          // blade view
            [
                'title'           => 'Guidelines For Reviewer | Oman Medical Journal',
                'pageTitle'       => 'Guidelines For Reviewer',
                'metaDescription' => 'Become a reviewer for Oman Medical Journal. Access our comprehensive guidelines on ethical peer review, manuscript assessment, and editorial process. Contribute today!',
            ]
        );
    }
}
