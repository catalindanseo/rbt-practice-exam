<?php

namespace App\Models;

use App\Observers\ExamObserver;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Description: Exam
 *
 * Table columns:
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string|null $description
 * @property int|null $duration_minutes Timed exam when set
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * Relationships:
 * @property-read Collection<Question> $questions
 *
 * Methods:
 * @method static Builder|Exam query()
 * @method static Builder|Exam findOrFail(int $id)
 */
#[ObservedBy([ExamObserver::class])]
class Exam extends Model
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
     * Questions assigned to this exam
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'exam_id');
    }
}
