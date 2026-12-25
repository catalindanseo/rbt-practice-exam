<?php

namespace App\Support;

use App\Enums\ExamDomain;
use Illuminate\Support\Str;

/**
 * The study guide in resources/content/study-guide, one file for each content area.
 */
class StudyGuide
{
    /**
     * Guide to one content area.
     *
     * @return array{description: string, intro: string, tasks: array<string, array>, mixups: array<string, string>}
     */
    public static function area(ExamDomain $domain): array
    {
        return require resource_path('content/study-guide/' . $domain->value . '.php');
    }

    /**
     * A task of the outline and its place in the study guide.
     *
     * @return array{code: string, name: string, url: string}|null
     */
    public static function task(string $code): ?array
    {
        $domain = collect(ExamDomain::cases())->first(fn (ExamDomain $domain) => $domain->letter() === Str::before($code, '.'));
        $task = $domain ? self::area($domain)['tasks'][$code] ?? null : null;

        if (!$task) return null;

        return ['code' => $code, 'name' => $task['name'], 'url' => route('study-guide.area', $domain) . '#' . self::anchor($code)];
    }

    /**
     * All the tasks, grouped by content area, for a select in the admin panel.
     *
     * @return array<string, array<string, string>>
     */
    public static function taskOptions(): array
    {
        return collect(ExamDomain::cases())->mapWithKeys(fn (ExamDomain $domain) => [
            $domain->getLabel() => collect(self::area($domain)['tasks'])->map(fn (array $task, string $code) => $code . ' ' . $task['name'])->all(),
        ])->all();
    }

    /**
     * ID of a task on the page of its content area.
     */
    public static function anchor(string $code): string
    {
        return Str::lower(str_replace('.', '-', $code));
    }
}
