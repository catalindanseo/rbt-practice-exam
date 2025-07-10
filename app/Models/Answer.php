<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Description: Answer
 *
 * Table columns:
 * @property int $id
 * @property int $question_id
 * @property string $title
 * @propery bool $is_correct
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Relationships:
 * @property-read Question $question
 *
 * Methods:
 * @method static Builder|Answer query()
 * @method static Builder|Answer findOrFail(int $id)
 */
class Answer extends Model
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
     * The question this answer belongs to
     *
     * @return BelongsTo
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
