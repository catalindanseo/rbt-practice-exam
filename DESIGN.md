# Design

A calm place to study for the RBT exam. One step on the screen at a time, nothing lost by accident, and always a reason why an answer is right.

- **Tokens** (colours, type, shapes): `resources/css/tokens.css`. They become Tailwind classes, such as `bg-brand-subtle` or `text-title`.
- **Components** (button, answer, notice, timer and so on): `resources/css/components.css`. The markup is in `resources/views/livewire/partials` and `resources/views/components`.
- **Behaviour** (keyboard, timer, report, progress): `resources/js/practice.js`.

## Rules

1. One `btn-primary` on the screen, for the next step.
2. In practice a person chooses, then checks. In the timed exam an answer can change until the exam is submitted, after a page with the unanswered questions.
3. Explain the correct answers too.
4. Never use colour alone. Correct, wrong, marked and time also have a word or an icon.
5. Each content area has one colour and one icon everywhere (`data-area` and `ExamDomain::icon()`). Don't show the area during the timed exam, it is a hint.
6. Text has a contrast of at least 4.5:1, and the edges of buttons and answers at least 3:1.
7. No account, no limit on questions, no promise that a score means a pass.

## Text and search engines

1. The study guide is in `resources/content/study-guide`, one file for each content area. Every question has the code of its task, so an explanation can link to it.
2. Facts about the exam come from the BACB documents in `config/site.php`, and the page shows the date of the check (`<x-checked>`). Change `checked_at` and `exam_year` only after a new check.
3. Never say that an expert or the BACB reviewed the content.
4. Every page has one `h1`, its own title of about 60 characters and its own description of at most 160.
5. Tables use `<x-table>`. On a phone every row becomes a block.
6. Structured data (`App\Support\Schema`) only describes what the visitor can see.
