<html lang="{{ app()->getLocale() }}">
    <head>
        @include('components.meta', [
            'title' => 'RBT Practice Exam - Free Practice Questions',
            'description' => 'Prepare for the Registered Behavior Technician (RBT) exam with free online practice tests, instant scoring and detailed explanations.',
        ])

        {{--- --- Styles --------------------------------------------------------------------------------------------}}
        @vite('resources/css/app.css')
    </head>

    <body>
        @include('components.nav')

        @include('components.navigation-bar')

        <main class="max-w-screen-2xl mx-auto py-8 px-5 md:px-16 md:py-10">
            <h1 class="text-4xl text-gray-900">
                RBT Practice Exam
            </h1>

            <h2 class="mt-8 text-lg text-gray-700">
                Our free RBT practice questions will help you prepare for your Registered Behavior Technician certification exam. Our website offers 4 online practice tests. They feature challenging questions along with detailed explanations. Click any of the RBT practice exams listed below to start studying right now!
            </h2>

            <div class="mt-8 space-y-4 text-white text-xl">
                @foreach($exams as $exam)
                    <a href="{{ route('exam.show', $exam->slug) }}" class="block bg-blue-500 rounded-full px-4 p-2 max-w-max">
                        {{ $exam->title }}
                    </a>
                @endforeach
            </div>

            <h2 class="mt-10 text-3xl text-gray-900">
                RBT Exam
            </h2>

            <h3 class="mt-6 text-lg text-gray-700">
                The Registered Behavior Technician (RBT) exam is a critical step in obtaining RBT certification. After meeting the eligibility requirements and completing 40 hours of training, candidates must take and pass this exam to be certified.
            </h3>

            <h3 class="mt-5 text-lg text-gray-700">
                The official test is 90 minutes long with 85 questions, but only 75 questions are scored. The other 10 questions are being pre-tested for future exams and will not count towards the final score. The test can be broken down into six content areas, each taking up a specific amount of the exam:
            </h3>

            <ul class="mt-5 lg:ml-10">
                <li class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-gray-900 rounded-full"></div>

                    <span class="text-lg text-gray-800">Data Collection and Graphing – 13 questions</span>
                </li>

                <li class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-gray-900 rounded-full"></div>

                    <span class="text-lg text-gray-800">Behavior Assessment – 8 questions</span>
                </li>

                <li class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-gray-900 rounded-full"></div>

                    <span class="text-lg text-gray-800">Behavior Acquisition – 19 questions</span>
                </li>

                <li class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-gray-900 rounded-full"></div>

                    <span class="text-lg text-gray-800">Behavior Reduction – 14 questions</span>
                </li>

                <li class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-gray-900 rounded-full"></div>

                    <span class="text-lg text-gray-800">Documentation and Reporting – 10 questions</span>
                </li>

                <li class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-gray-900 rounded-full"></div>

                    <span class="text-lg text-gray-800">Ethics – 11 questions</span>
                </li>
            </ul>

            <h3 class="mt-5 text-lg text-gray-700">
                All of the questions are multiple choice, with four answer choices. The best way to prepare for the RBT is to practice with a mock exam. Start your test prep now by taking our RBT exam practice test!
            </h3>
        </main>

        @include('components.footer')
    </body>
</html>
