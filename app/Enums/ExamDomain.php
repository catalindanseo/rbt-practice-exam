<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Content areas of the BACB RBT Test Content Outline (3rd ed.), valid from January 1, 2026.
 */
enum ExamDomain: string implements HasLabel
{
    case DataCollection = 'data-collection';
    case BehaviorAssessment = 'behavior-assessment';
    case BehaviorAcquisition = 'behavior-acquisition';
    case BehaviorReduction = 'behavior-reduction';
    case DocumentationReporting = 'documentation-reporting';
    case Ethics = 'ethics';

    public function getLabel(): string
    {
        return match ($this) {
            self::DataCollection => 'Data Collection and Graphing',
            self::BehaviorAssessment => 'Behavior Assessment',
            self::BehaviorAcquisition => 'Behavior Acquisition',
            self::BehaviorReduction => 'Behavior Reduction',
            self::DocumentationReporting => 'Documentation and Reporting',
            self::Ethics => 'Ethics',
        };
    }

    /**
     * Number of scored questions from this area on the official exam.
     */
    public function officialQuestions(): int
    {
        return match ($this) {
            self::DataCollection => 13,
            self::BehaviorAssessment => 8,
            self::BehaviorAcquisition => 19,
            self::BehaviorReduction => 14,
            self::DocumentationReporting => 10,
            self::Ethics => 11,
        };
    }

    /**
     * Share of the scored questions on the official exam.
     */
    public function officialPercent(): int
    {
        return (int) round($this->officialQuestions() * 100 / 75);
    }

    /**
     * Letter of this area in the outline. The tasks are numbered with it, such as "C.5".
     */
    public function letter(): string
    {
        return chr(65 + array_search($this, self::cases(), true));
    }

    public function description(): string
    {
        return match ($this) {
            self::DataCollection => 'Measuring behavior, interval recording, calculating rates and percentages, and reading graphs.',
            self::BehaviorAssessment => 'Preference assessments, skill assessments and the parts of a functional assessment.',
            self::BehaviorAcquisition => 'Reinforcement, discrete trials, chaining, prompting, shaping, generalization and token economies.',
            self::BehaviorReduction => 'Functions of behavior, antecedent interventions, differential reinforcement, extinction and crisis procedures.',
            self::DocumentationReporting => 'Objective session notes, reporting to the supervisor and variables that affect the client.',
            self::Ethics => 'Competence, supervision, confidentiality, multiple relationships, gifts and cultural humility.',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::DataCollection => 'heroicon-o-chart-bar',
            self::BehaviorAssessment => 'heroicon-o-magnifying-glass',
            self::BehaviorAcquisition => 'heroicon-o-academic-cap',
            self::BehaviorReduction => 'heroicon-o-arrow-trending-down',
            self::DocumentationReporting => 'heroicon-o-document-text',
            self::Ethics => 'heroicon-o-scale',
        };
    }
}
