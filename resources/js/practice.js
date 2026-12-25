//Livewire and Alpine for the tests and for the visitor's results. They are part of this file, and not a separate script,
//so they don't delay the first paint. Run "npm run build" after every update of Livewire.
import { Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';

const RESULTS = 'practice-results';
const HIDE_TIME = 'hide-time';
const MAX_RESULTS = 20;

//--- --- Browser storage -----------------------------------------------------------------------------------------------

//the storage can be blocked or full, the tests must work without it
function read(key, fallback) {
    try {
        return JSON.parse(localStorage.getItem(key)) ?? fallback;
    } catch {
        return fallback;
    }
}

function write(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch {
        //nothing to do
    }
}

document.addEventListener('alpine:init', () => {
    //--- --- Test screen ------------------------------------------------------------------------------------------------

    //keyboard shortcuts, and keeping the question or the explanation in view
    window.Alpine.data('testScreen', () => ({
        press(event) {
            if (event.ctrlKey || event.metaKey || event.altKey || event.repeat) return;
            if (event.target.closest('input, textarea, select, dialog')) return;

            const find = selector => this.$root.querySelector(selector);
            const letter = event.key.length === 1 ? 'abcdefgh'.indexOf(event.key.toLowerCase()) : -1;
            let button = null;

            if (event.key === 'ArrowRight') button = find('[data-next]');
            else if (event.key === 'ArrowLeft') button = find('[data-previous]');
            else if (event.key === 'Enter' && !event.target.closest('a, button, summary')) button = find('[data-check]') ?? find('[data-next]');
            else if (letter >= 0) button = this.$root.querySelectorAll('[data-answer]')[letter];

            if (button && !button.disabled) button.click();
        },

        showQuestion() {
            setTimeout(() => {
                const question = this.$root.querySelector('[data-question]');

                if (!question) return;

                question.focus({ preventScroll: true });

                if (this.$root.getBoundingClientRect().top < 0) this.$root.scrollIntoView();
            }, 50);
        },

        showExplanation() {
            setTimeout(() => this.$root.querySelector('[data-explanation]')?.scrollIntoView({ block: 'nearest' }), 50);
        },
    }));

    //--- --- Timer ------------------------------------------------------------------------------------------------------

    window.Alpine.data('examTimer', secondsLeft => ({
        end: Date.now() + secondsLeft * 1000,
        left: secondsLeft,
        hidden: read(HIDE_TIME, false),

        init() {
            this.interval = setInterval(() => this.tick(), 1000);
        },

        destroy() {
            clearInterval(this.interval);
        },

        tick() {
            this.left = Math.max(0, Math.ceil((this.end - Date.now()) / 1000));

            if (this.left > 0) return;

            clearInterval(this.interval);
            this.$wire.finish();
        },

        toggle() {
            this.hidden = !this.hidden;
            write(HIDE_TIME, this.hidden);
        },

        //the last five minutes are always shown
        get ending() {
            return this.left <= 300;
        },

        get text() {
            if (this.hidden && !this.ending) return 'Time hidden';

            return Math.floor(this.left / 60) + ':' + String(this.left % 60).padStart(2, '0') + ' left';
        },
    }));

    //--- --- Report a problem -------------------------------------------------------------------------------------------

    window.Alpine.data('questionReport', () => ({
        questionID: null,
        reason: '',
        details: '',
        status: 'form',

        open(questionID) {
            Object.assign(this, { questionID, reason: '', details: '', status: 'form' });
            this.$root.showModal();
        },

        async send() {
            this.status = 'sending';
            this.status = await this.$wire.reportQuestion(this.questionID, this.reason, this.details) ? 'sent' : 'failed';
        },
    }));

    //--- --- Results of the visitor, kept only in this browser ------------------------------------------------------------

    window.Alpine.data('saveResult', result => ({
        init() {
            const results = read(RESULTS, []);

            //the results page can be opened again
            if (!results.some(({ id }) => id === result.id)) write(RESULTS, [result, ...results].slice(0, MAX_RESULTS));
        },
    }));

    window.Alpine.data('progress', () => ({
        results: read(RESULTS, []),

        percent: ({ correct, total }) => Math.round(correct * 100 / total),

        date: result => new Date(result.date * 1000).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }),

        //last score in a content area. A few random or missed questions say little about an area
        areaScore(area) {
            return this.results.find(({ id, areas }) => !/^practice-(quick|missed)-/.test(id) && area in areas)?.areas[area] ?? null;
        },

        clear() {
            this.results = [];
            write(RESULTS, []);
        },
    }));
});

Livewire.start();
