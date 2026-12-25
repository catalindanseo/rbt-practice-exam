@php
    $title = 'Privacy Policy | ' . config('site.name');
    $description = 'Read the ' . config('site.name') . ' privacy policy: what personal data we collect, why we collect it and how we protect it.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams">
    <h1 class="text-title">Privacy Policy</h1>

    <h2 class="mt-6 text-heading">Who we are</h2>

    <p class="mt-4 max-w-prose">
        Our website address is: {{ url('/') }}. We provide free online practice questions for the RBT Certification exam. For more information, be sure to read <a href="{{ route('about') }}" class="link">about us.</a>
    </p>

    <h2 class="mt-6 text-heading">What personal data we collect and why</h2>

    {{--- --- Comments --------------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Comments</h3>

    <p class="mt-3 max-w-prose">
        When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor’s IP address and browser user agent string to help spam detection.
    </p>

    {{--- --- Media -----------------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Media</h3>

    <p class="mt-3 max-w-prose">
        If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.
    </p>

    {{--- --- Practice results -------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Practice results and reported questions</h3>

    <p class="mt-3 max-w-prose">
        The scores under "Your progress" are saved only in your own browser and are not sent to us. You can clear them on the home page at any time. If you report a problem with a question, we save the question, the reason and the text you write, without your name or email address.
    </p>

    {{--- --- Contact forms ---------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Contact forms</h3>

    <p class="mt-3 max-w-prose">
        If you submit information via our contact form, we keep this submission for one year for customer service purposes, but we do not use the information submitted for marketing purposes.
    </p>

    {{--- --- Cookies ---------------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Cookies</h3>

    <p class="mt-3 max-w-prose">
        A cookie is a string of information that a website stores on a visitor’s computer, and that the visitor’s browser provides to the website each time the visitor returns. We use cookies to help identify and track visitors, their usage of our website, and their website access preferences. Visitors who do not wish to have cookies placed on their computers should set their browsers to refuse cookies before using our website.
    </p>

    {{--- --- Embedded content ------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Embedded content from other websites</h3>

    <p class="mt-3 max-w-prose">
        Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website. These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.
    </p>

    {{--- --- Google Analytics ------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Analytics</h3>

    <p class="mt-3 max-w-prose">
        We use Google Analytics, which is a web analytics service offered by Google that tracks and reports website traffic. Google uses the data collected to track and monitor the use of our website. This data is shared with other Google services. Google may use the collected data to contextualize and personalize the ads of its own advertising network. You can opt-out of having your activity on the website made available to Google Analytics by installing the Google Analytics opt-out browser add-on for your web browser. This add-on provides visitors with the ability to prevent their data from being collected and used by Google Analytics, and prevents the Google Analytics JavaScript (ga.js, analytics.js, and dc.js) from sharing information with Google Analytics about visits activity. For more information on the privacy practices of Google, please visit their Privacy & Terms web page.
    </p>

    {{--- --- Data sharing ----------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Who we share your data with</h3>

    <p class="mt-3 max-w-prose">
        Except as noted above, we do not share any of your personal data with anyone.
    </p>

    {{--- --- Retain data -----------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">How long we retain your data</h3>

    <p class="mt-3 max-w-prose">
        If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue. For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.
    </p>

    {{--- --- Rights ----------------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">What rights you have over your data</h3>

    <p class="mt-3 max-w-prose">
        If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.
    </p>

    {{--- --- Data send -------------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Where we send your data</h3>

    <p class="mt-3 max-w-prose">
        Visitor comments may be checked through an automated spam detection service.
    </p>

    {{--- --- Contact information ---------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">Contact</h3>

    <p class="mt-3 max-w-prose">
        If you have any questions about this Privacy Policy or the practices of this site, please contact us at info1@besttestreview.com.
    </p>

    {{--- --- Data protection -------------------------------------------------------------------------------}}
    <h3 class="mt-5 text-lg font-bold">How we protect your data</h3>

    <p class="mt-3 max-w-prose">
        We use reasonable administrative and managerial measures to safeguard your personal information against loss, theft and unauthorized access, use and modification.
    </p>
</x-layout>
