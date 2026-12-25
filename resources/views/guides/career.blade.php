@use('App\Support\Schema')
@php
    $title = 'How to Become an RBT in ' . config('site.exam_year') . ': 7 Steps, Costs and Time';
    $description = 'How to become a Registered Behavior Technician: requirements, 40-hour training, the 19-task competency assessment, fees, time limits and the exam.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" :breadcrumbs="['How to become an RBT' => route('career')]" :schema="[Schema::article('How to become an RBT', $description)]">
    <h1 class="text-title">How to become an RBT</h1>

    <p class="mt-5 text-lead max-w-prose">
        A Registered Behavior Technician® works directly with clients and carries out the plans of a behavior analyst. You don't need a college degree. You need a 40-hour training, a competency assessment and the exam.
    </p>

    {{--- --- Steps -------------------------------------------------------------------------------------------------}}
    <section class="mt-12">
        <h2 class="text-heading">The 7 steps</h2>

        <ol class="mt-6 max-w-3xl space-y-8">
            @foreach([
                ['Check that you can apply', 'You must be at least 18, have a high school diploma or an equivalent, and live in the United States or Canada. Residents of Ontario can\'t apply for the RBT certification, and residents of Australia can no longer apply from January 1, 2027.'],
                ['Pass the background checks', 'You need a criminal background check and an abuse registry check, done within 180 days before you pay for the application.'],
                ['Complete the 40-hour training', 'It must follow the 2026 training requirements of the BACB, and take at least 5 days and at most 180 days. The BACB doesn\'t teach it, so you choose a provider or your employer offers it. Keep the certificate.'],
                ['Pass the Initial Competency Assessment', 'A BCBA or BCaBA checks 19 skills after the training. It must be done in the 90 days before you apply.'],
                ['Apply in your BACB account', 'Use your name exactly as on your ID. A person who is certified by the BACB must confirm your age, education and checks. Upload the documents and pay $65. The review takes about two weeks.'],
                ['Take the exam', 'After the approval you book a date at Pearson VUE and pay $45. You have one year, and up to 8 attempts.'],
                ['Get a supervisor', 'After you pass, your certification becomes active only when a qualified supervisor adds you to their BACB account. From then on at least 5% of your service hours each month must be supervised.'],
            ] as $index => [$heading, $text])
                <li class="flex gap-4 md:gap-5">
                    <span class="grid h-10 w-10 flex-none place-items-center rounded-letter bg-brand text-lg font-extrabold text-white" aria-hidden="true">{{ $index + 1 }}</span>

                    <div>
                        <h3 class="pt-1 text-lg font-bold">{{ $heading }}</h3>
                        <p class="mt-1.5 max-w-prose">{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    {{--- --- Cost and time -----------------------------------------------------------------------------------------}}
    <section class="mt-14">
        <h2 class="text-heading">How much does it cost?</h2>

        <x-table class="mt-4 max-w-3xl"
                 :head="['Item', 'Cost']"
                 :rows="[
                     ['BACB application', '$65'],
                     ['Exam appointment at Pearson VUE', '$45 for each attempt'],
                     ['Renewal every two years', '$50'],
                     ['40-hour training and background checks', 'Set by the provider. Ask your employer, many of them pay for it'],
                 ]"
        />
    </section>

    <section class="mt-14">
        <h2 class="text-heading">How long does it take?</h2>

        <p class="mt-3 max-w-prose">
            The training takes at least 5 days and the BACB needs about two weeks for the application. With the competency assessment, study time and a free date at the test center, plan one to three months. That is our estimate and not a BACB rule.
        </p>
    </section>

    {{--- --- Competency assessment ---------------------------------------------------------------------------------}}
    <section id="competency-assessment" class="mt-14 scroll-mt-6">
        <h2 class="text-heading">What is in the RBT competency assessment?</h2>

        <p class="mt-3 max-w-prose">
            You show 19 skills to an assessor. Most of them can be done with a client or in a role-play, but at least three of the teaching and behavior reduction tasks must be done with a client.
        </p>

        <x-table class="mt-5 max-w-3xl"
                 :head="['Part', 'Tasks', 'How']"
                 :rows="[
                     ['Measurement', '1 to 3', 'With a client or role-play'],
                     ['Assessment', '4 and 5', 'With a client or role-play'],
                     ['Skill acquisition and behavior reduction', '6 to 14', 'With a client or role-play. Three of them with a client. Crisis procedures can also be an interview'],
                     ['Professionalism and requirements', '15 to 19', 'Interview. Session notes can also be shown with a client or in a role-play'],
                 ]"
        />

        <ul class="mt-5 max-w-prose list-disc space-y-2 pl-5 marker:text-brand">
            <li>It can be in person, live over the internet, or from a video recorded for this purpose.</li>
            <li>If you are not ready on a task, you get feedback and try it again on another day.</li>
            <li>The assessor can't be your relative or your employee.</li>
        </ul>
    </section>

    {{--- --- Keep the certification --------------------------------------------------------------------------------}}
    <section class="mt-14">
        <h2 class="text-heading">How do you keep the certification?</h2>

        <p class="mt-3 max-w-prose">
            From January 1, 2027, RBTs renew every two years. The renewal costs $50 and needs 12 professional development units in each cycle. You also need ongoing supervision every month and you must follow the RBT Ethics Code.
        </p>
    </section>

    <section class="mt-14 rounded-card bg-brand-subtle p-6 md:p-9">
        <h2 class="text-heading">Already done with the training?</h2>

        <p class="mt-2 max-w-prose">Read the exam guide, then see which areas you already know.</p>

        <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <a href="{{ route('exam-guide') }}" class="btn btn-primary">Read the exam guide <x-heroicon-o-arrow-right aria-hidden="true" /></a>
            <a href="{{ route('home') }}#areas" class="btn btn-secondary">Practice by topic</a>
        </div>
    </section>

    <x-checked :sources="['handbook', 'skills']" class="mt-10 max-w-prose" />
</x-layout>
