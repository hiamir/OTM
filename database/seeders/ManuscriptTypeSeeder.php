<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManuscriptTypeSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        DB::table('manuscript_types')->delete();

        DB::table('manuscript_types')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Case Report',
                'prefix' => 'CR',
            'description' => '<p>Observations of diseases, clinical findings, or treatment. Text should be arranged as follows:&nbsp;<br>Abstract; Introduction; Case Report; Discussion; Conclusion; Acknowledgements; References. <br>Maximum length:&nbsp; 1000 words (not including abstract, figures and references), with no more than three figures and 20 references.</p>',
                'is_abstract'=>true,
                'heroicon' => 'heroicon-s-document-magnifying-glass',
                'created_at' => '2024-03-24 07:34:18',
                'updated_at' => '2024-03-24 07:39:08',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'Original Study',
                'prefix' => 'OS',
            'description' => '<p>These reports typically include randomized trials, intervention studies, cohort studies, case-control studies, epidemiologic assessments, other observational studies, surveys with high response rates, cost-effectiveness analyses and decision analyses, and studies of screening and diagnostic tests. Each manuscript should clearly state an objective or hypothesis; the design and methods (including the study setting and dates, patients or participants with inclusion and exclusion criteria and/or participation or response rates, or data sources, and how these were selected for the study); the essential features of any interventions; the main outcome measures; the main results of the study; a comment section placing the results in context with the published literature and addressing study limitations; and the conclusions. Data included in research reports must be original and should be as timely and current as possible. A structured abstract is required; for more information, see instructions for preparing structured Abstracts.<br><br><em>Maximum length: </em>4000 words of text (not including abstract, tables, figures, and references) with no more than a total of six tables and/or figures and 50 references.</p>',
                'is_abstract'=>true,
                'heroicon' => 'heroicon-s-beaker',
                'created_at' => '2024-03-24 07:40:35',
                'updated_at' => '2024-03-24 07:41:19',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'Editorial',
                'prefix' => 'ED',
            'description' => '<p>An editorial should address an issue in medicine/science that is topical and of interest to the readership. Editorials should promote critical thinking and should express the opinion of the author(s), which should be based on an interpretation of facts that are supported by references. Also, Editorials should have a sequence of logical sections related to their content and purpose. Editorials are welcomed by the journal and are generally solicited by the Editor-in-Chief; however, authors wishing to submit an unsolicited editorial are invited to contact the Editor-in-Chief prior to submission to screen the proposed topic for relevance. <br><br><em>Maximum length:</em> 1000 words and up to 15 references. Editorials contain no figures or tables.</p>',
                'is_abstract'=>false,
                'heroicon' => 'heroicon-s-document-text',
                'created_at' => '2024-03-24 07:45:21',
                'updated_at' => '2024-03-24 07:45:49',
            ),
            3 =>
            array (
                'id' => 4,
                'name' => 'Review Article',
                'prefix' => 'RW',
            'description' => '<p>Comprehensive analyses of specific topics. These manuscripts are systematic, critical assessments of literature and data sources pertaining to clinical topics, emphasizing factors such as cause, diagnosis, prognosis, therapy, or prevention. All articles or data sources should be searched and critically evaluated, and the search and selection process should be described in the manuscript. The specific type of study or analysis, population, intervention, exposure, and tests or outcomes should be described for each article or data source. The data sources should be as current as possible, ideally with the search having been conducted within several months of manuscript submission.</p><p><em>Maximum length: </em>4000 words of text (not including abstract, tables, figures, and references), with no more than a total of four tables and/or figures and no more than 75 references.</p>',
                'is_abstract'=>true,
                'heroicon' => 'heroicon-s-book-open',
                'created_at' => '2024-03-24 07:47:12',
                'updated_at' => '2024-03-24 07:47:12',
            ),
            4 =>
            array (
                'id' => 5,
                'name' => 'Clinical Quiz',
                'prefix' => 'CQ',
                'description' => '<p>Short quiz made up of real-life clinical case providing some background and enough information to answer questions relating to the diagnosis and pathophysiology/management of the condition. Text should include Acknowledgements and References.</p><p>Maximum length: 750 words, with no more than three images and up to five references.</p>',
                'is_abstract'=>false,
                'heroicon' => 'heroicon-s-sparkles',
                'created_at' => '2024-03-24 07:48:19',
                'updated_at' => '2024-03-24 07:48:19',
            ),
            5 =>
            array (
                'id' => 6,
                'name' => 'Letter To Editor',
                'prefix' => 'LE',
                'description' => '<p>Letters discussing a recent Oman Medical Journal article should be submitted within 12 weeks of the article’s publication in print. Letters received after this time will rarely be considered. They should be double-spaced and a word count should be provided. Letters may have no more than three authors. The text should include the full name, and institutional affiliation for each author and the e-mail address for the corresponding author. Letters must not duplicate other material published or submitted for publication and should not include unpublished data. Letters not meeting these specifications are generally not considered. Letters being considered for publication ordinarily will be sent to the authors of the Oman Medical Journal article, who will be given the opportunity to reply. Letters will be published at the discretion of the editors and are subject to abridgement and editing for style and content.</p><p>Maximum words: Letters should not exceed 400 words of text and five references, one of which should be to the recent Oman Medical Journal article.</p>',
                'is_abstract'=>false,
                'heroicon' => 'heroicon-s-bars-2',
                'created_at' => '2024-03-24 07:49:11',
                'updated_at' => '2024-03-24 07:53:53',
            ),
            6 =>
            array (
                'id' => 7,
                'name' => 'Letter In Reply',
                'prefix' => 'LR',
                'description' => '<p>Letters discussing a recent Oman Medical Journal article should be submitted within 12 weeks of the article’s publication in print. Letters received after this time will rarely be considered. They should be double-spaced and a word count should be provided. Letters may have no more than three authors. The text should include the full name, and institutional affiliation for each author and the e-mail address for the corresponding author. Letters must not duplicate other material published or submitted for publication and should not include unpublished data. Letters not meeting these specifications are generally not considered. Letters being considered for publication ordinarily will be sent to the authors of the Oman Medical Journal article, who will be given the opportunity to reply. Letters will be published at the discretion of the editors and are subject to abridgement and editing for style and content.</p><p><em>Maximum words:</em> Letters should not exceed 400 words of text and five references, one of which should be to the recent Oman Medical Journal article.</p>',
                'is_abstract'=>false,
                'heroicon' => 'heroicon-s-bars-3',
                'created_at' => '2024-03-24 07:49:46',
                'updated_at' => '2024-03-24 07:54:07',
            ),
            7 =>
            array (
                'id' => 8,
                'name' => 'Clinical Note',
                'prefix' => 'CN',
                'is_abstract'=>false,
                'description' => '<p>Narratives describing an important issue in clinical medicine, public health, health policy, or medical research in a scholarly, thorough, well-referenced, systematic or evidence-based manner.</p><p><em>Maximum length: </em>&nbsp;1000 words, with no more than one table/figure and 10 references.</p>',
                'heroicon' => 'heroicon-s-ticket',
                'created_at' => '2024-03-24 07:50:18',
                'updated_at' => '2024-03-24 07:57:40',
            ),
            8 =>
            array (
                'id' => 9,
                'name' => 'Breief Communication',
                'prefix' => 'BC',
            'description' => '<p>These manuscripts are short reports of original studies or evaluations or unique, first-time reports of clinical case series. A structured abstract is required; for more information, see instructions for preparing structured Abstracts.</p><p><em>Recommended length:</em> 1000 words maximum (not including abstract, tables, figures, and references) with no more than a total of two tables and/or figures and 25 references.</p>',
                'is_abstract'=>true,
                'heroicon' => 'heroicon-s-speaker-wave',
                'created_at' => '2024-03-24 07:55:50',
                'updated_at' => '2024-03-24 07:55:50',
            ),
        ));


    }
}
