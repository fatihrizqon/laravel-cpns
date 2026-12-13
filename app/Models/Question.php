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
use Illuminate\Database\Eloquent\Relations\HasOne;

class Question extends Model
{
    use Searchable, ModelTrait, ValidatableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'q_key',
        'category_id',
        'scored_root_id',
        'stimulus_id',
        'body',
        'body_format',
        'image',
        'explanation',
        'difficulty',
        'status',
        'review_note',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function scoredRoot(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'scored_root_id');
    }

    public function stimulus(): BelongsTo
    {
        return $this->belongsTo(Stimulus::class, 'stimulus_id');
    }

    public function option(): HasOne
    {
        return $this->hasOne(QuestionOption::class, 'question_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class, 'question_id');
    }

    public function packageQuestions(): HasMany
    {
        return $this->hasMany(PackageQuestion::class, 'question_id');
    }

    public function labels(): array
    {
        return [
            'q_key' => 'Kunci Soal',
            'category_id' => 'Kategori',
            'scored_root_id' => 'Akar Subtes',
            'stimulus_id' => 'Stimulus',
            'body' => 'Isi Soal',
            'body_format' => 'Format Isi',
            'image' => 'Gambar',
            'explanation' => 'Pembahasan',
            'difficulty' => 'Tingkat Kesulitan',
            'status' => 'Status',
            'review_note' => 'Catatan Review',
        ];
    }

    public function rules($scenario = null)
    {
        $scenarios = [
            null => [
                'q_key' => ['required', 'string', 'max:100', Rule::unique($this->getTable())->ignore($this)],
                'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
                'scored_root_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
                'stimulus_id' => ['nullable', 'integer', Rule::exists('stimuli', 'id')],
                'body' => ['nullable', 'string'],
                'body_format' => ['nullable', 'string', Rule::in(['text', 'html', 'latex'])],
                'image' => ['nullable', 'string', 'max:255'],
                'explanation' => ['nullable', 'string'],
                'difficulty' => ['nullable', 'string', 'max:20'],
                'status' => ['nullable', 'string', Rule::in(['draft', 'needs_review', 'published'])],
                'review_note' => ['nullable', 'string'],
            ],
            'update' => [
                'q_key' => ['nullable', 'string', 'max:100', Rule::unique($this->getTable())->ignore($this)],
                'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
                'scored_root_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
                'stimulus_id' => ['nullable', 'integer', Rule::exists('stimuli', 'id')],
                'body' => ['nullable', 'string'],
                'body_format' => ['nullable', 'string', Rule::in(['text', 'html', 'latex'])],
                'image' => ['nullable', 'string', 'max:255'],
                'explanation' => ['nullable', 'string'],
                'difficulty' => ['nullable', 'string', 'max:20'],
                'status' => ['nullable', 'string', Rule::in(['draft', 'needs_review', 'published'])],
                'review_note' => ['nullable', 'string'],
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
            'q_key' => $this->q_key,
            'body' => $this->body,
            'difficulty' => $this->difficulty,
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
