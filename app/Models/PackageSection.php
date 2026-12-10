<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PackageSection extends Model
{
    use ModelTrait;

    protected $fillable = ['package_id', 'category_id', 'target_count', 'sort_order'];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function packageQuestions(): HasMany
    {
        return $this->hasMany(PackageQuestion::class)->orderBy('position');
    }
}
