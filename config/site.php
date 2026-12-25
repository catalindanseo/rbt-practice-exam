<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site Name
    |--------------------------------------------------------------------------
    |
    | Public name of the website, shown in the header, the footer and the page
    | titles. Change SITE_NAME in the .env file when the website is renamed.
    |
    */

    'name' => env('SITE_NAME', 'RBT Practice Exam'),

    /*
    |--------------------------------------------------------------------------
    | Site Address
    |--------------------------------------------------------------------------
    |
    | The one address that search engines should know, such as
    | https://example.com. It is used in every link, in the sitemap and in the
    | canonical address. When it is empty, the address of the request is used.
    |
    */

    'url' => rtrim((string) env('SITE_URL', ''), '/'),

    /*
    |--------------------------------------------------------------------------
    | Owner and Contact
    |--------------------------------------------------------------------------
    |
    | Shown on the About and Privacy pages. A line is left out while its value
    | is empty.
    |
    */

    'owner' => env('SITE_OWNER'),

    'email' => env('SITE_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Google Search Console
    |--------------------------------------------------------------------------
    |
    | The code from the "HTML tag" verification method.
    |
    */

    'google_verification' => env('GOOGLE_SITE_VERIFICATION'),

    /*
    |--------------------------------------------------------------------------
    | Official Exam Information
    |--------------------------------------------------------------------------
    |
    | The year in the page titles and the day on which the facts were last
    | compared with the BACB documents below. Change them only after a new check.
    |
    */

    'exam_year' => 2027,

    'checked_at' => '2026-12-25',

    'sources' => [
        'handbook' => ['RBT Handbook, October 2026', 'https://www.bacb.com/wp-content/uploads/2026/10/RBTHandbook_261016-a.pdf'],
        'outline'  => ['RBT Test Content Outline (3rd ed.)', 'https://www.bacb.com/wp-content/uploads/2023/12/RBT-3rd-Edition-Test-Content-Outline-240903-a.pdf'],
        'ethics'   => ['RBT Ethics Code (2.0)', 'https://www.bacb.com/wp-content/uploads/2022/01/RBT-Ethics-Code-240830-a.pdf'],
        'skills'   => ['2026 RBT Initial Competency Assessment', 'https://www.bacb.com/wp-content/uploads/2025/09/2026-RBT_Initial_Competency_Assessment-261110-2-a.pdf'],
        'results'  => ['BACB Examination Information', 'https://www.bacb.com/examination-information/'],
    ],

];
