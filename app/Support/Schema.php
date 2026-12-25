<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * Structured data for the search engines (schema.org). Only describe what the visitor can also see on the page.
 */
class Schema
{
    /**
     * Name of the website and of its publisher, for the home page.
     */
    public static function website(): array
    {
        return [
            '@context'  => 'https://schema.org',
            '@type'     => 'WebSite',
            'name'      => config('site.name'),
            'url'       => route('home'),
            'publisher' => self::publisher(),
        ];
    }

    /**
     * @param array<string, string> $links address by label, from the home page to the current page
     */
    public static function breadcrumbs(array $links): array
    {
        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => collect($links)->map(fn (string $url, string $label) => ['name' => $label, 'item' => $url])->values()
                ->map(fn (array $link, int $index) => ['@type' => 'ListItem', 'position' => $index + 1, ...$link])
                ->all(),
        ];
    }

    public static function article(string $title, string $description): array
    {
        return [
            '@context'         => 'https://schema.org',
            '@type'            => 'Article',
            'headline'         => $title,
            'description'      => $description,
            'image'            => asset('images/share.png'),
            'dateModified'     => config('site.checked_at'),
            'mainEntityOfPage' => url()->current(),
            'author'           => self::publisher(),
            'publisher'        => self::publisher(),
        ];
    }

    /**
     * Google shows flashcards in its education Q&A results. Multiple-choice questions are not allowed there.
     *
     * @param array<string, string> $cards meaning by term
     */
    public static function flashcards(array $cards): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type'    => 'Quiz',
            'about'    => ['@type' => 'Thing', 'name' => 'Registered Behavior Technician exam'],
            'hasPart'  => Arr::map(array_keys($cards), fn (string $term) => [
                '@type'           => 'Question',
                'eduQuestionType' => 'Flashcard',
                'text'            => 'What does "' . $term . '" mean?',
                'acceptedAnswer'  => ['@type' => 'Answer', 'text' => $cards[$term]],
            ]),
        ];
    }

    private static function publisher(): array
    {
        return [
            '@type' => 'Organization',
            'name'  => config('site.name'),
            'url'   => route('home'),
            'logo'  => asset('images/favicon.svg'),
        ];
    }

    /**
     * Text for a script tag. The "<" is escaped, so the data can't close the tag.
     */
    public static function toJson(array $schema): string
    {
        return json_encode($schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
}
