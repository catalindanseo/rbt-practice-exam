<div class="timer" role="timer" wire:ignore wire:key="timer-{{ $startedAt }}" x-data="examTimer({{ $this->secondsLeft }})" x-bind:data-tone="ending ? 'warning' : null">
    <x-heroicon-o-clock aria-hidden="true" />

    <span x-text="text">{{ intdiv($this->secondsLeft, 60) }}:{{ sprintf('%02d', $this->secondsLeft % 60) }} left</span>

    <button type="button" x-on:click="toggle()" x-bind:class="ending && 'invisible'" x-bind:aria-label="hidden ? 'Show the time' : 'Hide the time'" x-bind:title="hidden ? 'Show the time' : 'Hide the time'">
        <x-heroicon-o-eye-slash x-show="!hidden" aria-hidden="true" />
        <x-heroicon-o-eye x-show="hidden" x-cloak aria-hidden="true" />
    </button>
</div>
