{{-- Attributes of the element around a test. No Blade conditions here: Livewire puts comments around them --}}
x-data="testScreen"
x-on:keydown.window="press($event)"
x-on:question-changed.window="showQuestion()"
x-on:answer-checked.window="showExplanation()"
