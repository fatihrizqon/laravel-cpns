<?php

namespace App\Models;

use App\Traits\ModelTrait;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\Rule;

class Package extends Model
{
    use ModelTrait, ValidatableTrait;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'title',
        'description',
        'duration_minutes',
        'status',
        'shuffle_questions',
        'shuffle_options',
        'published_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'shuffle_questions' => 'boolean',
            'shuffle_options' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PackageSection::class)->orderBy('sort_order');
    }

    public function packageQuestions(): HasMany
    {
        return $this->hasMany(PackageQuestion::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function labels(): array
    {
        return [
            'title' => 'Judul Paket',
            'description' => 'Deskripsi',
            'duration_minutes' => 'Durasi (menit)',
            'shuffle_questions' => 'Acak Urutan Soal',
            'shuffle_options' => 'Acak Urutan Opsi',
        ];
    }

    public function rules($scenario = null)
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'shuffle_questions' => ['nullable', 'boolean'],
            'shuffle_options' => ['nullable', 'boolean'],
            // Target per subtes (category_id => jumlah soal)
            'targets' => ['nullable', 'array'],
            'targets.*' => ['nullable', 'integer', 'min:0', 'max:500'],
        ];
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($search) . '%']);
    }

    public function scopeFilter(Builder $query, $filters)
    {
        foreach ((array) $filters as $column => $value) {
            if ($value === '' || $value === null) {
                continue;
            }
            if (in_array($column, ['status', 'shuffle_questions', 'shuffle_options'], true)) {
                $query->where($column, $value);
            }
        }

        return $query;
    }
}
