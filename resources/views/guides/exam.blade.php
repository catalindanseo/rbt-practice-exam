@use('App\Enums\ExamDomain')
@use('App\Support\Schema')
@php
    $title = 'RBT Exam ' . config('site.exam_year') . ': Format, Cost, Passing Score and Retakes';
    $description = 'RBT exam facts from the BACB handbook: 85 questions in 90 minutes, six content areas, $65 + $45 in fees, pass rates, exam day rules and retakes.';
    $mockExam = $exams->firstWhere('duration_minutes', '!=', null);
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" :breadcrumbs="['Exam guide' => route('exam-guide')]" :schema="[Schema::article('RBT exam guide', $description)]">
    <h1 class="text-title">RBT exam guide</h1>

    <p class="mt-5 text-lead max-w-prose">
        The Registered Behavior Technician® exam has 85 multiple-choice questions and lasts 90 minutes. You take it at a Pearson VUE test center, after the BACB approves your application.
    </p>

    {{--- --- At a glance -------------------------------------------------------------------------------------------}}
    <section class="mt-12">
        <h2 class="text-heading">The RBT exam at a glance</h2>

        <x-table class="mt-4 max-w-3xl"
                 :head="['Topic', 'Rule']"
                 :rows="[
                     ['Questions', '85 with four answers each. 75 are scored and 10 are unscored, and you can\'t tell which'],
                     ['Time', '90 minutes, about one minute for each question'],
                     ['Outline', 'RBT Test Content Outline, 3rd edition, in use since January 1, 2026'],
                     ['Cost', '$65 for the BACB application and $45 for each Pearson VUE appointment'],
                     ['Place', 'On a computer at a Pearson VUE test center. There is no online exam from home'],
                     ['Language', 'English'],
                     ['Result', 'Pass or fail, shown at the test center'],
                     ['Time to take it', 'One year from the approval of your application'],
                     ['Retakes', 'After 7 days, up to 8 attempts in that year'],
                 ]"
        />
    </section>

    {{--- --- Content -----------------------------------------------------------------------------------------------}}
    <section class="mt-14">
        <h2 class="text-heading">What is on the exam?</h2>

        <p class="mt-3 max-w-prose">The questions come from six content areas. Behavior Acquisition is the largest, with a quarter of the score.</p>

        <div class="exam-bar mt-5" aria-hidden="true">
            @foreach(ExamDomain::cases() as $domain)
                <span data-area="{{ $domain->value }}" style="--share: {{ $domain->officialQuestions() }}">{{ $domain->officialQuestions() }}</span>
            @endforeach
        </div>

        <ul class="mt-5 grid gap-x-14 md:grid-cols-2">
            @foreach(ExamDomain::cases() as $domain)
                <li class="flex items-center gap-3 border-b border-line py-3" data-area="{{ $domain->value }}">
                    <x-area-icon :domain="$domain" small />

                    <a href="{{ route('study-guide.area', $domain) }}" class="font-bold underline-offset-4 hover:underline">{{ $domain->getLabel() }}</a>

                    <span class="ml-auto text-right text-small">{{ $domain->officialQuestions() }} questions, {{ $domain->officialPercent() }}%</span>
                </li>
            @endforeach
        </ul>
    </section>

    {{--- --- Score -------------------------------------------------------------------------------------------------}}
    <section class="mt-14">
        <h2 class="text-heading">What score do you need to pass?</h2>

        <p class="mt-3 max-w-prose">
            The BACB does not publish a percentage. A panel of certified experts sets the passing score, and you only learn if you passed. If a website promises that 80% is a pass, it is guessing. When you fail, you get a list of the tasks that you answered incorrectly, so you know what to study.
        </p>
    </section>

    <section class="mt-14">
        <h2 class="text-heading">How hard is it? RBT pass rates by year</h2>

        <p class="mt-3 max-w-prose">In 2025, three out of four people passed the first time. On a retake it was fewer than four out of ten, so it pays to be ready for the first attempt.</p>

        <x-table class="mt-4 max-w-3xl"
                 :head="['Year', 'First attempt', 'Retakes']"
                 :rows="[
                     ['2025', '75% of 109,341 passed', '38% of 54,674 passed'],
                     ['2024', '73% of 90,741 passed', '36% of 46,988 passed'],
                     ['2023', '74% of 73,690 passed', '41% of 30,573 passed'],
                     ['2022', '77% of 58,322 passed', '44% of 20,362 passed'],
                 ]"
        />
    </section>

    {{--- --- Exam day ----------------------------------------------------------------------------------------------}}
    <section class="mt-14">
        <h2 class="text-heading">What happens on the exam day?</h2>

        <ul class="mt-3 max-w-prose list-disc space-y-2 pl-5 marker:text-brand">
            <li>Come about 30 minutes early. If you are more than 30 minutes late, you lose the appointment and the fee.</li>
            <li>Bring one valid, original photo ID issued by the government, with your signature. The name must be the same as in your BACB account. Photocopies and digital IDs are not accepted.</li>
            <li>They check your ID, take a photo and scan the veins in your palm.</li>
            <li>Phones, watches, notes, calculators, food and drinks stay outside. You get an erasable board and earplugs.</li>
            <li>You can take a break, but the clock doesn't stop.</li>
        </ul>

        <p class="mt-4 max-w-prose">If you have a disability, ask the BACB for accommodations before you schedule. The review usually takes 10 to 14 days.</p>
    </section>

    <section class="mt-14">
        <h2 class="text-heading">Can you cancel or change the date?</h2>

        <x-table class="mt-4 max-w-3xl"
                 :head="['When', 'Fee']"
                 :rows="[
                     ['31 days or more before', 'Free'],
                     ['30 to 5 days before', '$27'],
                     ['5 days to 48 hours before', '$32'],
                     ['Less than 48 hours before', 'Not possible, and the fee is lost'],
                 ]"
        />
    </section>

    {{--- --- Retakes -----------------------------------------------------------------------------------------------}}
    <section class="mt-14">
        <h2 class="text-heading">What happens if you fail the RBT exam?</h2>

        <p class="mt-3 max-w-prose">
            You apply for a retake in your BACB account and wait 7 days between attempts. Pearson VUE charges $45 for each appointment. You can try up to 8 times in the 12 months after your application was approved. When those 12 months are over, you need a new application.
        </p>
    </section>

    {{--- --- After the exam ----------------------------------------------------------------------------------------}}
    <section class="mt-14">
        <h2 class="text-heading">What is new in 2027?</h2>

        <ul class="mt-3 max-w-prose list-disc space-y-2 pl-5 marker:text-brand">
            <li>From January 1, 2027, RBTs renew every two years. It used to be every year.</li>
            <li>For each two-year cycle they need 12 professional development units.</li>
            <li>Residents of Australia can no longer apply. The BACB accepts applications from the United States and Canada, except Ontario.</li>
            <li>The exam itself stays the same. It still follows the 3rd edition of the outline.</li>
        </ul>
    </section>

    <section class="mt-14 rounded-card bg-brand-subtle p-6 md:p-9">
        <h2 class="text-heading">Ready to try?</h2>

        <p class="mt-2 max-w-prose">See how 85 questions in 90 minutes feel, or start with the study guide.</p>

        <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            @if($mockExam)
                <a href="{{ route('exam.show', $mockExam->slug) }}" class="btn btn-primary">Take the mock exam <x-heroicon-o-arrow-right aria-hidden="true" /></a>
            @endif

            <a href="{{ route('study-guide') }}" class="btn btn-secondary">Open the study guide</a>
        </div>
    </section>

    <x-checked :sources="['handbook', 'outline', 'results']" class="mt-10 max-w-prose" />
</x-layout>
