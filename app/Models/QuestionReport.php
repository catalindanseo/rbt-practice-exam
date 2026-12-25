<?php

namespace App\Models;

use App\Enums\ReportReason;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Description: Problem that a visitor reported about a question
 *
 * Table columns:
 * @property int $id
 * @property int $question_id
 * @property ReportReason $reason
 * @property string|null $details
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Relationships:
 * @property-read Question $question
 *
 * Methods:
 * @method static Builder|QuestionReport query()
 */
class QuestionReport extends Model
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
    protected $casts = ['reason' => ReportReason::class];

    //--- Relationships -----------------------------------------------------------------------------------------------

    /**
     * The question with the problem
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
