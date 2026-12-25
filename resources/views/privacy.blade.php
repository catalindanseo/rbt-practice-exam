@php
    $title = 'Privacy Policy | ' . config('site.name');
    $description = 'The ' . config('site.name') . ' privacy policy: which cookies we use, what is saved when you practice or report a question, and for how long.';
    $sessionMinutes = config('session.lifetime');
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" :breadcrumbs="['Privacy policy' => route('privacy')]">
    <h1 class="text-title">Privacy policy</h1>

    <p class="mt-5 text-lead max-w-prose">
        You can use everything on this website without an account and without your name or email address. We don't show ads, we don't use analytics and we don't sell data.
    </p>

    <p class="mt-3 text-small text-ink-muted">Last changed on December 25, 2026.</p>

    <div class="mt-10 max-w-prose space-y-10">
        @if(config('site.owner'))
            <section>
                <h2 class="text-heading">Who is responsible</h2>

                <p class="mt-3">{{ config('site.owner') }} runs this website and is responsible for the data described here.</p>
            </section>
        @endif

        <section>
            <h2 class="text-heading">Cookies</h2>

            <p class="mt-3">
                We use two cookies that the website can't work without. One remembers your test, so a page refresh doesn't lose your answers. The other protects the forms from abuse. Both expire {{ $sessionMinutes }} minutes after your last visit to a page. There are no cookies for ads or for tracking.
            </p>
        </section>

        <section>
            <h2 class="text-heading">Your answers and your test</h2>

            <p class="mt-3">
                While you practice, our server keeps your answers together with your IP address and the type of your browser. This is how the test continues when you come back. The record can't be used after {{ $sessionMinutes }} minutes without activity, and it is then deleted automatically.
            </p>
        </section>

        <section>
            <h2 class="text-heading">Your progress</h2>

            <p class="mt-3">
                The scores under "Your progress" are saved only in your own browser. They are not sent to us. You can clear them on the home page at any time.
            </p>
        </section>

        <section>
            <h2 class="text-heading">Reported questions</h2>

            <p class="mt-3">
                When you report a problem, we save the question, the reason and the text that you write, without your name, email or IP address. Please don't write personal information or anything about a client there. We keep a report until the question is corrected. For one hour we also count the reports from your IP address, to stop spam.
            </p>
        </section>

        <section>
            <h2 class="text-heading">Who can see the data</h2>

            <p class="mt-3">
                We don't share it with other companies, except the hosting company that runs our server. Like any server, it can keep technical logs with IP addresses for security.
            </p>
        </section>

        <section>
            <h2 class="text-heading">Your rights</h2>

            <p class="mt-3">
                Depending on where you live, you can ask to see, correct or delete the data about you, and you can complain to your data protection authority.
                @if(config('site.email'))
                    Write to <a href="mailto:{{ config('site.email') }}" class="link">{{ config('site.email') }}</a>.
                @endif
            </p>
        </section>
    </div>
</x-layout>
