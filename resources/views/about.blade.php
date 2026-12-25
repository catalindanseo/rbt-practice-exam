@php
    $title = 'About Us | ' . config('site.name');
    $description = 'Who makes ' . config('site.name') . ', where the practice questions come from, how they are checked and how to report a mistake.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" :breadcrumbs="['About us' => route('about')]">
    <h1 class="text-title">About us</h1>

    <p class="mt-5 text-lead max-w-prose">
        {{ config('site.name') }} is a free study website for people who prepare for the Registered Behavior Technician® exam. You don't need an account, and there is no limit on the questions.
    </p>

    <div class="mt-12 max-w-prose space-y-10">
        <section>
            <h2 class="text-heading">Where the questions come from</h2>

            <p class="mt-3">
                We write the questions for this website. They follow the six content areas of the RBT Test Content Outline (3rd ed.), in the same proportions as the official exam. They are not real exam questions, and we never ask people to share those.
            </p>
        </section>

        <section>
            <h2 class="text-heading">How we check them</h2>

            <p class="mt-3">
                We compare the questions, the study guide and the facts about the exam with the documents that the BACB publishes. Each guide shows the date of the last check and links to those documents. The BACB has not reviewed or approved this website.
            </p>

            <p class="mt-3">
                We can still make mistakes. If something looks wrong, select "Report a problem" under the explanation of a question. At work, always follow your supervisor and the written plan of your client.
            </p>
        </section>

        <section>
            <h2 class="text-heading">What a score means</h2>

            <p class="mt-3">
                A score here shows which areas you know and which need more practice. It is not an official score and can't promise that you will pass.
            </p>
        </section>

        @if(config('site.owner') || config('site.email'))
            <section>
                <h2 class="text-heading">Contact</h2>

                <p class="mt-3">
                    @if(config('site.owner'))
                        The website is run by {{ config('site.owner') }}.
                    @endif

                    @if(config('site.email'))
                        Write to us at <a href="mailto:{{ config('site.email') }}" class="link">{{ config('site.email') }}</a>.
                    @endif
                </p>
            </section>
        @endif
    </div>
</x-layout>
