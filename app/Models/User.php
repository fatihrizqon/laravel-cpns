<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\ModelTrait;
use Illuminate\Support\Arr;
use Laravel\Scout\Searchable;
use Illuminate\Validation\Rule;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, Searchable, ModelTrait, ValidatableTrait, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company_id',
        'username',
        'name',
        'email',
        'password',
        'status',
        'last_company_id',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function ownedCompanies(): HasMany
    {
        return $this->hasMany(Company::class, 'owner_id');
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_members')
            ->withPivot(['invited_by', 'joined_at'])
            ->withTimestamps();
    }

    public function lastCompany(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'last_company_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function labels(): array
    {
        return [
            'username' => 'Username',
            'name' => 'Nama',
            'email' => 'Email',
            'password' => 'Kata Sandi',
            'status' => 'Status',
        ];
    }

    public function rules($scenario = null)
    {
        $scenarios = [
            null => [
                'username' => ['required', 'lowercase', Rule::unique($this->getTable())->ignore($this)],
                'name' => ['required'],
                'email' => ['required', 'lowercase', Rule::unique($this->getTable())->ignore($this)],
                'password' => ['required', 'min:5', 'confirmed'],
                'password_confirmation' => ['required'],
                'status' => ['nullable'],
            ],
            'update' => [
                'username' => ['nullable', 'lowercase', Rule::unique($this->getTable())->ignore($this)],
                'name' => ['nullable'],
                'email' => ['nullable', 'lowercase', Rule::unique($this->getTable())->ignore($this)],
                'status' => ['nullable'],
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
            'username' => $this->username,
            'name' => $this->name,
            'email' => $this->email,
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
