<html lang="{{ app()->getLocale() }}">
    <head>
        @include('components.meta', [
            'title' => 'RBT Practice Exam - Free Practice Questions',
            'description' => 'Free RBT practice exam for 2026: an 85-question timed mock exam, practice by content area, flashcards and explanations. No account needed.',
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

            <p class="mt-8 text-lg text-gray-700">
                Prepare for the Registered Behavior Technician (RBT) exam with free practice questions based on the 2026 test content outline. Every question comes with an explanation, and you don't need an account.
            </p>

            {{--- --- Practice tests --------------------------------------------------------------------------------}}
            <h2 class="mt-10 text-3xl text-gray-900">Free RBT practice tests</h2>

            <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach($exams->sortByDesc('duration_minutes') as $exam)
                    <a href="{{ route('exam.show', $exam->slug) }}" class="block border rounded-md p-5 hover:bg-blue-50 {{ $exam->duration_minutes ? 'border-blue-500 bg-blue-50' : 'border-gray-300' }}">
                        <span class="block text-xl font-medium text-blue-700">{{ $exam->title }}</span>

                        <span class="block mt-2 text-gray-700">
                            {{ $exam->questions_count }} {{ Str::plural('question', $exam->questions_count) }}, {{ $exam->duration_minutes ? $exam->duration_minutes . '-minute timer, score at the end' : 'answers explained as you go' }}
                        </span>
                    </a>
                @endforeach
            </div>

            {{--- --- Content areas ---------------------------------------------------------------------------------}}
            <h2 class="mt-10 text-3xl text-gray-900">What is on the RBT exam?</h2>

            <p class="mt-6 text-lg text-gray-700">
                The exam has 85 multiple-choice questions with four answer choices, and you have 90 minutes. 75 questions are scored. The other 10 are being tried out for future exams and do not count. The scored questions come from six content areas:
            </p>

            <ul class="mt-5 space-y-4">
                @foreach(App\Enums\ExamDomain::cases() as $domain)
                    <li>
                        <div class="text-lg font-medium text-gray-900">{{ $domain->getLabel() }} – {{ $domain->officialQuestions() }} questions</div>

                        <div class="text-gray-700">
                            {{ $domain->description() }}

                            @if(in_array($domain, $practiceDomains, true))
                                <a href="{{ route('practice.domain', $domain) }}" class="text-blue-700 underline">Practice {{ $domain->getLabel() }}</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            <p class="mt-6 text-lg text-gray-700">
                Learn the key terms with our free <a href="{{ route('flashcards') }}" class="text-blue-700 underline">RBT flashcards</a>.
            </p>

            {{--- --- 2027 changes ----------------------------------------------------------------------------------}}
            <h2 class="mt-10 text-3xl text-gray-900">What changes in 2027?</h2>

            <p class="mt-6 text-lg text-gray-700">
                From January 1, 2027, RBTs renew their certification every two years instead of every year. They need 12 professional development units in each two-year cycle. Supervision and ethics requirements still apply. From the same date, residents of Australia can no longer apply for BACB certification.
            </p>

            {{--- --- FAQ -------------------------------------------------------------------------------------------}}
            <h2 class="mt-10 text-3xl text-gray-900">RBT exam FAQ</h2>

            <div class="mt-6 space-y-6 text-lg text-gray-700">
                <div>
                    <h3 class="font-medium text-gray-900">What score do I need to pass?</h3>
                    <p class="mt-1">The result is pass or fail. The BACB sets the passing score with a panel of experts and does not publish a percentage.</p>
                </div>

                <div>
                    <h3 class="font-medium text-gray-900">How much does the exam cost?</h3>
                    <p class="mt-1">The BACB application costs $65 and the Pearson VUE exam appointment costs $45.</p>
                </div>

                <div>
                    <h3 class="font-medium text-gray-900">Who can take the exam?</h3>
                    <p class="mt-1">You must be at least 18, have a high school diploma or equivalent, pass a background check, complete a 40-hour training and pass the Initial Competency Assessment. The BACB must then approve your application.</p>
                </div>

                <div>
                    <h3 class="font-medium text-gray-900">What happens if I fail?</h3>
                    <p class="mt-1">You can try again after 7 days. You have up to 8 attempts in the 12 months after your application is approved.</p>
                </div>

                <div>
                    <h3 class="font-medium text-gray-900">Are these the real exam questions?</h3>
                    <p class="mt-1">No. Our questions are unofficial and only help you practice the same topics.</p>
                </div>
            </div>

            <p class="mt-8 text-gray-700">
                Exam information checked in December 2026 against the <a href="https://www.bacb.com/wp-content/uploads/2026/10/RBTHandbook_261016-a.pdf" class="text-blue-700 underline">BACB RBT Handbook</a>. Check the BACB website before you apply.
            </p>
        </main>

        @include('components.footer')
    </body>
</html>
