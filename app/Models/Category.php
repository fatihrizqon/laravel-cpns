<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Laravel\Scout\Searchable;
use Illuminate\Validation\Rule;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use Searchable, ModelTrait, ValidatableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'parent_id',
        'code',
        'number',
        'name',
        'sort_order',
        'depth',
        'path',
        'is_scored_root',
        'passing_grade',
        'points_per_correct',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_scored_root' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function labels(): array
    {
        return [
            'parent_id' => 'Induk Kategori',
            'code' => 'Kode',
            'number' => 'Nomor',
            'name' => 'Nama',
            'sort_order' => 'Urutan',
            'depth' => 'Kedalaman',
            'path' => 'Path',
            'is_scored_root' => 'Subtes Bernilai',
            'passing_grade' => 'Passing Grade',
            'points_per_correct' => 'Poin per Benar',
        ];
    }

    public function rules($scenario = null)
    {
        $scenarios = [
            null => [
                'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
                'code' => ['required', 'string', 'max:50', Rule::unique($this->getTable())->ignore($this)],
                'number' => ['nullable', 'string', 'max:20'],
                'name' => ['required', 'string', 'max:255'],
                'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
                'depth' => ['nullable', 'integer', 'min:0', 'max:255'],
                'path' => ['nullable', 'string', 'max:255'],
                'is_scored_root' => ['nullable', 'boolean'],
                'passing_grade' => ['nullable', 'integer', 'min:0', 'max:65535'],
                'points_per_correct' => ['nullable', 'integer', 'min:0', 'max:255'],
            ],
            'update' => [
                'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
                'code' => ['nullable', 'string', 'max:50', Rule::unique($this->getTable())->ignore($this)],
                'number' => ['nullable', 'string', 'max:20'],
                'name' => ['nullable', 'string', 'max:255'],
                'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
                'depth' => ['nullable', 'integer', 'min:0', 'max:255'],
                'path' => ['nullable', 'string', 'max:255'],
                'is_scored_root' => ['nullable', 'boolean'],
                'passing_grade' => ['nullable', 'integer', 'min:0', 'max:65535'],
                'points_per_correct' => ['nullable', 'integer', 'min:0', 'max:255'],
            ],
        ];

        return $scenarios[$scenario] ?? $scenarios[null];
    }

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'code' => $this->code,
            'number' => $this->number,
            'name' => $this->name,
        ];
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!$search) {
            return $query;
        }

        $ids = static::search($search)
                     ->take(1000)
                     ->keys();

        return $query->whereIn('id', $ids);
    }

    public function scopeFilter(Builder $query, $filters)
    {
        if (!$filters) {
            return $query;
        }

        foreach ($filters as $column => $value) {
            if ($value === '' || $value === null) {
                continue;
            }

            if ($value === 'true') {
                $query->whereNotNull($column);
            }
            elseif ($value === 'false') {
                $query->whereNull($column);
            }
            else {
                $query->where($column, $value);
            }
        }

        return $query;
    }
}
