{{-- Attributes for the test screen: keyboard shortcuts, and keeping the question or the explanation in view. --}}
x-data="{
    press(event) {
        if (event.ctrlKey || event.metaKey || event.altKey || event.repeat) return;
        if (event.target.closest('input, textarea, select')) return;

        const letter = 'abcdefgh'.indexOf(event.key.toLowerCase());
        const button = event.key === 'ArrowRight' ? $root.querySelector('[data-next]')
            : event.key === 'ArrowLeft' ? $root.querySelector('[data-previous]')
            : event.key.length === 1 && letter >= 0 ? $root.querySelectorAll('[data-answer]')[letter]
            : null;

        if (button && !button.disabled) button.click();
    },
    showQuestion() {
        setTimeout(() => {
            const question = $root.querySelector('[data-question]');

            if (!question) return;

            question.focus({ preventScroll: true });

            if ($root.getBoundingClientRect().top < 0) $root.scrollIntoView();
        }, 50);
    },
}"
x-on:question-changed.window="showQuestion()"
x-on:answer-checked.window="setTimeout(() => $root.querySelector('[data-explanation]')?.scrollIntoView({ block: 'nearest' }), 50)"
