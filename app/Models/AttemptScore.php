<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttemptScore extends Model
{
    use ModelTrait;

    protected $fillable = ['attempt_id', 'category_id', 'score', 'max_score', 'passing_grade', 'passed'];

    protected function casts(): array
    {
        return ['passed' => 'boolean'];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
