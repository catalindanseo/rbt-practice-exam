<?php

namespace App\Models;

use App\Enums\ExamDomain;
use App\Support\StudyGuide;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Description: Question
 *
 * Table columns:
 * @property int $id
 * @property int $exam_id
 * @property ExamDomain|null $domain
 * @property string|null $task
 * @property string $title
 * @property string $explanation_correct
 * @property string $explanation_wrong
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Relationships:
 * @property-read Exam $exam
 * @property-read Collection<Answer> $answers
 * @property-read Collection<QuestionReport> $reports
 *
 * Methods:
 * @method static Builder|Question query()
 * @method static Builder|Question findOrFail(int $id)
 */
class Question extends Model
{
    //--- --- Attributes ----------------------------------------------------------------------------------------------

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = ['domain' => ExamDomain::class];

    //--- Helpers -----------------------------------------------------------------------------------------------------

    /**
     * Content areas that have at least one question, in the official order
     *
     * @return array<ExamDomain>
     */
    public static function practiceDomains(): array
    {
        $used = self::query()->whereNotNull('domain')->distinct()->pluck('domain')->all();

        return array_values(array_filter(ExamDomain::cases(), fn (ExamDomain $domain) => in_array($domain, $used, true)));
    }

    /**
     * The task of the outline that this question is about, with its place in the study guide
     *
     * @return array{code: string, name: string, url: string}|null
     */
    public function studyTask(): ?array
    {
        return $this->task ? StudyGuide::task($this->task) : null;
    }

    //--- Relationships -----------------------------------------------------------------------------------------------

    /**
     * Answers assigned to this question
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'question_id');
    }

    /**
     * Problems reported by the visitors
     */
    public function reports(): HasMany
    {
        return $this->hasMany(QuestionReport::class);
    }

    /**
     * The exam this question belongs to
     *
     * @return BelongsTo
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }
}
