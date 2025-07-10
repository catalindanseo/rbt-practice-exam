<?php

namespace App\Models;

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
 * @property string $title
 * @property string $explanation_correct
 * @property string $explanation_wrong
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Relationships:
 * @property-read Exam $exam
 * @property-read Collection<Answer> $answers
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

    //--- Relationships -----------------------------------------------------------------------------------------------

    /**
     * Answers assigned to this question
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'question_id');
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
