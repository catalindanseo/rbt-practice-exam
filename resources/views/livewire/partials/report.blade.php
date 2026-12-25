{{-- Opened with the browser event "report-question" and the ID of the question --}}
<dialog class="dialog" wire:ignore wire:key="report" x-data="questionReport" x-on:report-question.window="open($event.detail)" aria-labelledby="report-title">
    <h2 id="report-title" class="text-heading">Report a problem with this question</h2>

    <form x-show="status !== 'sent'" x-on:submit.prevent="send()" class="mt-3">
        @foreach(App\Enums\ReportReason::cases() as $reason)
            <label class="choice">
                <input type="radio" name="reason" value="{{ $reason->value }}" x-model="reason" required> {{ $reason->getLabel() }}
            </label>
        @endforeach

        <label for="report-details" class="mt-3 mb-1.5 block font-semibold">What did you notice? (optional)</label>
        <textarea id="report-details" class="field" rows="3" maxlength="500" x-model="details" aria-describedby="report-help"></textarea>
        <p id="report-help" class="mt-1.5 text-small text-ink-muted">Please don't write names or details about clients.</p>

        <p x-show="status === 'failed'" x-cloak role="alert" class="mt-3 font-semibold text-danger">Your report was not sent. Please try again later.</p>

        <div class="mt-5 flex flex-wrap gap-3">
            <button type="submit" class="btn btn-primary" x-bind:disabled="status === 'sending'">Send report</button>
            <button type="button" class="btn btn-secondary" x-on:click="$root.close()">Cancel</button>
        </div>
    </form>

    <div x-show="status === 'sent'" x-cloak role="status" class="mt-3">
        <p>Thank you. We will check this question.</p>

        <button type="button" class="btn btn-primary mt-5" x-on:click="$root.close()">Close</button>
    </div>
</dialog>
