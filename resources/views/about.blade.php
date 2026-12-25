@php
    $title = 'About Us | ' . config('site.name');
    $description = 'Learn about ' . config('site.name') . ', a free website with online practice questions for the Registered Behavior Technician certification exam.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams">
    <h1 class="text-4xl font-extrabold md:text-5xl">About Us</h1>

    <p class="mt-6 text-lg max-w-prose">
        This is a free website that is dedicated to RBT test prep. We provide online practice questions that can be used to study for the Registered Behavior Technician certification exam. We are not affiliated with, or endorsed by, the Behavior Analyst Certification Board, Inc.® (BACB®)
    </p>

    <p class="mt-6 text-lg max-w-prose">
        Our free practice tests focus on the important topics and skills that behavior technicians must know in order to pass their exam. The questions are scored instantly, and thorough explanations are provided for each of the answers.
    </p>

    <p class="mt-6 text-lg max-w-prose">
        If you have any suggestions for improving our RBT test prep resources, please contact us. Thanks for visiting our website and good luck with your exam!
    </p>
</x-layout>
