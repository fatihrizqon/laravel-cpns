<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageQuestion extends Model
{
    use ModelTrait;

    protected $fillable = ['package_id', 'package_section_id', 'question_id', 'position'];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(PackageSection::class, 'package_section_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
