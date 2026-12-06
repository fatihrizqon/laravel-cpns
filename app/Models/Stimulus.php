<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Laravel\Scout\Searchable;
use Illuminate\Validation\Rule;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stimulus extends Model
{
    use Searchable, ModelTrait, ValidatableTrait;

    protected $table = 'stimuli';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        's_key',
        'title',
        'body',
        'body_format',
        'image',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'stimulus_id');
    }

    public function labels(): array
    {
        return [
            's_key' => 'Kunci Stimulus',
            'title' => 'Judul',
            'body' => 'Isi Bacaan',
            'body_format' => 'Format Isi',
            'image' => 'Gambar',
        ];
    }

    public function rules($scenario = null)
    {
        $scenarios = [
            null => [
                's_key' => ['required', 'string', 'max:100', Rule::unique($this->getTable())->ignore($this)],
                'title' => ['nullable', 'string', 'max:255'],
                'body' => ['nullable', 'string'],
                'body_format' => ['nullable', 'string', Rule::in(['text', 'html', 'latex'])],
                'image' => ['nullable', 'string', 'max:255'],
            ],
            'update' => [
                's_key' => ['nullable', 'string', 'max:100', Rule::unique($this->getTable())->ignore($this)],
                'title' => ['nullable', 'string', 'max:255'],
                'body' => ['nullable', 'string'],
                'body_format' => ['nullable', 'string', Rule::in(['text', 'html', 'latex'])],
                'image' => ['nullable', 'string', 'max:255'],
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
            's_key' => $this->s_key,
            'title' => $this->title,
            'body' => $this->body,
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
