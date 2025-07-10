<html lang="{{ app()->getLocale() }}">
    <head>
        {{--- --- Meta Data -----------------------------------------------------------------------------------------}}
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="author" content="RBT Practice Exam - {{ config('app.url') }}">
        <meta name="keywords" content="rbt, practice, exam, questions, answers, quiz, test, certification, resources, study, guide">
        <meta name="description" content="">

        <meta property="og:title" content="RBT Practice Exam">
        <meta property="og:description" content="">
        <meta property="og:url" content="{{ url()->full() }}">
        <meta property="og:type" content="website">

        <link rel="canonical" href="{{ url()->full() }}">

        <link rel="icon" href="{{ asset('images/world.svg') }}" type="image/x-icon">

        {{-- --- Title ----------------------------------------------------------------------------------------------}}
        <title>RBT Practice Exam</title>

        {{--- --- Styles --------------------------------------------------------------------------------------------}}
        @vite('resources/css/app.css')
    </head>

    <body>
        @include('components.nav')

        @include('components.navigation-bar')

        <main class="max-w-screen-2xl mx-auto py-8 px-5 md:px-16 md:py-10">
            <h1 class="text-4xl text-gray-900">Privacy Policy</h1>

            <h2 class="mt-6 text-2xl text-gray-900">Who we are</h2>

            <p class="mt-4 text-gray-700">
                Our website address is: https://rbtpracticeexam.com. We provide free online practice questions for the RBT Certification exam. For more information, be sure to read <a href="{{ route('about') }}" class="text-blue-500 underline">about us.</a>
            </p>

            <h2 class="mt-6 text-2xl text-gray-900">What personal data we collect and why</h2>

            {{--- --- Comments --------------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">Comments</h3>

            <p class="mt-3 text-gray-700">
                When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor’s IP address and browser user agent string to help spam detection.
            </p>

            {{--- --- Media -----------------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">Media</h3>

            <p class="mt-3 text-gray-700">
                If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.
            </p>

            {{--- --- Contact forms ---------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">Contact forms</h3>

            <p class="mt-3 text-gray-700">
                If you submit information via our contact form, we keep this submission for one year for customer service purposes, but we do not use the information submitted for marketing purposes.
            </p>

            {{--- --- Cookies ---------------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">Cookies</h3>

            <p class="mt-3 text-gray-700">
                A cookie is a string of information that a website stores on a visitor’s computer, and that the visitor’s browser provides to the website each time the visitor returns. We use cookies to help identify and track visitors, their usage of our website, and their website access preferences. Visitors who do not wish to have cookies placed on their computers should set their browsers to refuse cookies before using our website.
            </p>

            {{--- --- Embedded content ------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">Embedded content from other websites</h3>

            <p class="mt-3 text-gray-700">
                Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website. These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.
            </p>

            {{--- --- Google Analytics ------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">Analytics</h3>

            <p class="mt-3 text-gray-700">
                We use Google Analytics, which is a web analytics service offered by Google that tracks and reports website traffic. Google uses the data collected to track and monitor the use of our website. This data is shared with other Google services. Google may use the collected data to contextualize and personalize the ads of its own advertising network. You can opt-out of having your activity on the website made available to Google Analytics by installing the Google Analytics opt-out browser add-on for your web browser. This add-on provides visitors with the ability to prevent their data from being collected and used by Google Analytics, and prevents the Google Analytics JavaScript (ga.js, analytics.js, and dc.js) from sharing information with Google Analytics about visits activity. For more information on the privacy practices of Google, please visit their Privacy & Terms web page.
            </p>

            {{--- --- Data sharing ----------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">Who we share your data with</h3>

            <p class="mt-3 text-gray-700">
                Except as noted above, we do not share any of your personal data with anyone.
            </p>

            {{--- --- Retain data -----------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">How long we retain your data</h3>

            <p class="mt-3 text-gray-700">
                If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue. For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.
            </p>

            {{--- --- Rights ----------------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">What rights you have over your data</h3>

            <p class="mt-3 text-gray-700">
                If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.
            </p>

            {{--- --- Data send -------------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">Where we send your data</h3>

            <p class="mt-3 text-gray-700">
                Visitor comments may be checked through an automated spam detection service.
            </p>

            {{--- --- Contact information ---------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">Contact</h3>

            <p class="mt-3 text-gray-700">
                If you have any questions about this Privacy Policy or the practices of this site, please contact us at info1@besttestreview.com.
            </p>

            {{--- --- Data protection -------------------------------------------------------------------------------}}
            <h3 class="mt-5 text-xl text-gray-900">How we protect your data</h3>

            <p class="mt-3 text-gray-700">
                We use reasonable administrative and managerial measures to safeguard your personal information against loss, theft and unauthorized access, use and modification.
            </p>
        </main>

        @include('components.footer')
    </body>
</html>
