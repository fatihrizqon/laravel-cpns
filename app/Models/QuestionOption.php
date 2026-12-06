<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Laravel\Scout\Searchable;
use Illuminate\Validation\Rule;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionOption extends Model
{
    use Searchable, ModelTrait, ValidatableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'question_id',
        'label',
        'body',
        'image',
        'score',
        'explanation',
        'sort_order',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function labels(): array
    {
        return [
            'question_id' => 'Soal',
            'label' => 'Label Opsi',
            'body' => 'Isi Opsi',
            'image' => 'Gambar',
            'score' => 'Skor',
            'explanation' => 'Penjelasan',
            'sort_order' => 'Urutan',
        ];
    }

    public function rules($scenario = null)
    {
        $scenarios = [
            null => [
                'question_id' => ['required', 'integer', Rule::exists('questions', 'id')],
                'label' => ['required', 'string', 'max:2'],
                'body' => ['nullable', 'string'],
                'image' => ['nullable', 'string', 'max:255'],
                'score' => ['nullable', 'integer', 'min:0', 'max:255'],
                'explanation' => ['nullable', 'string'],
                'sort_order' => ['nullable', 'integer', 'min:0', 'max:255'],
            ],
            'update' => [
                'question_id' => ['nullable', 'integer', Rule::exists('questions', 'id')],
                'label' => ['nullable', 'string', 'max:2'],
                'body' => ['nullable', 'string'],
                'image' => ['nullable', 'string', 'max:255'],
                'score' => ['nullable', 'integer', 'min:0', 'max:255'],
                'explanation' => ['nullable', 'string'],
                'sort_order' => ['nullable', 'integer', 'min:0', 'max:255'],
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
            'label' => $this->label,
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
