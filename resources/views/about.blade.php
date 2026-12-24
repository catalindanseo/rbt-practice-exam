<html lang="{{ app()->getLocale() }}">
    <head>
        @include('components.meta', [
            'title' => 'About Us | RBT Practice Exam',
            'description' => 'Learn about RBT Practice Exam, a free website with online practice questions for the Registered Behavior Technician certification exam.',
        ])

        {{--- --- Styles --------------------------------------------------------------------------------------------}}
        @vite('resources/css/app.css')
    </head>

    <body class="flex flex-col min-h-screen">
        @include('components.nav')

        @include('components.navigation-bar')

        <main class="flex flex-col flex-grow max-w-screen-2xl mx-auto py-8 px-5 md:px-16 md:py-10">
            <h1 class="text-4xl text-gray-900">About Us</h1>

            <h2 class="mt-10 text-xl text-gray-700">
                This is a free website that is dedicated to RBT test prep. We provide online practice questions that can be used to study for the Registered Behavior Technician certification exam. We are not affiliated with, or endorsed by, the Behavior Analyst Certification Board, Inc.® (BACB®)
            </h2>

            <h2 class="mt-8 text-xl text-gray-700">
                Our free practice tests focus on the important topics and skills that behavior technicians must know in order to pass their exam. The questions are scored instantly, and thorough explanations are provided for each of the answers.
            </h2>

            <h2 class="mt-8 text-xl text-gray-700">
                If you have any suggestions for improving our RBT test prep resources, please contact us. Thanks for visiting our website and good luck with your exam!
            </h2>
        </main>

        @include('components.footer')
    </body>
</html>
