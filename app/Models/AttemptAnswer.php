<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttemptAnswer extends Model
{
    use ModelTrait;

    protected $fillable = [
        'attempt_id', 'question_id', 'scored_root_id', 'position', 'option_order',
        'option_id', 'option_scores', 'is_flagged', 'answered_at', 'score_obtained',
    ];

    protected function casts(): array
    {
        return [
            'option_order' => 'array',
            'option_scores' => 'array',
            'is_flagged' => 'boolean',
            'answered_at' => 'datetime',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(QuestionOption::class, 'option_id');
    }

    public function scoredRoot(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'scored_root_id');
    }
}
