@use('App\Enums\ExamDomain')
@use('App\Support\Schema')
@use('App\Support\StudyGuide')
@php
    $title = 'RBT Study Guide ' . config('site.exam_year') . ': All 43 Tasks of the 3rd Edition';
    $description = 'Free RBT study guide for the 3rd edition outline: all 43 tasks in plain English, with tables, examples, practice questions and a 14-day study plan.';
    $mockExam = $exams->firstWhere('duration_minutes', '!=', null);
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" :breadcrumbs="['Study guide' => route('study-guide')]" :schema="[Schema::article('RBT study guide', $description)]">
    <h1 class="text-title">RBT study guide</h1>

    <p class="mt-5 text-lead max-w-prose">
        The RBT® exam follows the BACB Test Content Outline (3rd ed.). It has 43 tasks in six content areas. Here every task is explained in plain English, with an example.
    </p>

    {{--- --- Content areas -----------------------------------------------------------------------------------------}}
    <div class="mt-10 grid gap-x-14 gap-y-12 lg:grid-cols-2">
        @foreach(ExamDomain::cases() as $domain)
            <section data-area="{{ $domain->value }}">
                <div class="flex items-center gap-4">
                    <x-area-icon :domain="$domain" />

                    <div>
                        <h2 class="text-heading"><a href="{{ route('study-guide.area', $domain) }}" class="underline-offset-4 hover:underline">{{ $domain->getLabel() }}</a></h2>

                        <p class="text-small text-ink-muted">{{ $domain->officialQuestions() }} questions, {{ $domain->officialPercent() }}% of the exam</p>
                    </div>
                </div>

                <ol class="mt-3">
                    @foreach(StudyGuide::area($domain)['tasks'] as $code => $task)
                        <li><a href="{{ StudyGuide::task($code)['url'] }}" class="flex gap-3 py-1.5 leading-snug hover:text-(--area)"><b class="w-11 flex-none text-(--area)">{{ $code }}</b> {{ $task['name'] }}</a></li>
                    @endforeach
                </ol>
            </section>
        @endforeach
    </div>

    {{--- --- Study plan --------------------------------------------------------------------------------------------}}
    <section id="plan" class="mt-16 scroll-mt-6">
        <h2 class="text-title">A 14-day study plan</h2>

        <p class="mt-4 max-w-prose">About an hour a day. The big areas get more days. This is our suggestion, so move the days to fit your week.</p>

        <x-table class="mt-6"
                 :head="['Day', 'Study', 'Practice']"
                 :rows="[
                     ['Day 1', 'Nothing yet', 'Take the mock exam to see where you start'],
                     ['Days 2 and 3', 'Data Collection and Graphing', 'All the questions of the area, then the ones you missed'],
                     ['Day 4', 'Behavior Assessment', 'Questions and flashcards of the area'],
                     ['Days 5 to 7', 'Behavior Acquisition', 'A third of the tasks each day, then the questions'],
                     ['Days 8 and 9', 'Behavior Reduction', 'Learn the DRO, DRA, DRI and DRL table by heart'],
                     ['Day 10', 'Documentation and Reporting', 'Rewrite three subjective sentences as objective notes'],
                     ['Days 11 and 12', 'Ethics', 'Questions, then explain each rule out loud'],
                     ['Day 13', 'Your weakest area', 'Take the mock exam again with the clock on'],
                     ['Day 14', 'Flashcards only', 'Prepare your ID and go to bed early'],
                 ]"
        />

        <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            @if($mockExam)
                <a href="{{ route('exam.show', $mockExam->slug) }}" class="btn btn-primary">Take the mock exam <x-heroicon-o-arrow-right aria-hidden="true" /></a>
            @endif

            <a href="{{ route('exam-guide') }}" class="btn btn-secondary">Read about the exam day</a>
        </div>
    </section>

    <x-checked :sources="['outline', 'handbook', 'ethics']" class="mt-14 max-w-prose" />
</x-layout>
