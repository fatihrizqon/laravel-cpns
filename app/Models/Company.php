<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\ModelTrait;
use App\Traits\ValidatableTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class Company extends Model
{
    use HasFactory, SoftDeletes, ModelTrait, ValidatableTrait, Auditable;

    protected $fillable = [
        'name',
        'legal_name',
        'tax_id',
        'address',
        'phone',
        'email',
        'industry',
        'currency',
        'logo_path',
        'owner_id',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    public static function current(): ?self
    {
        static $currentCompany = null;

        $companyId = session('active_company_id');

        if (!$companyId) {
            return null;
        }

        if ($currentCompany && $currentCompany->id === (int) $companyId) {
            return $currentCompany;
        }

        $currentCompany = static::find($companyId);

        return $currentCompany;
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'company_members')
            ->withPivot(['invited_by', 'joined_at'])
            ->withTimestamps();
    }

    public function companyMembers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CompanyMember::class);
    }

    public function rules($scenario = null)
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'legal_name' => ['required', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:30'],
            'currency' => ['nullable', 'string', 'size:3'],
            'status' => ['nullable', 'integer'],
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Company $company) {
            $user = Auth::user();

            if ($user) {
                $company->owner_id ??= $user->id;
                $company->created_by ??= $user->id;
            }

            $company->status ??= 1;
        });

        static::created(function (Company $company) {
            $user = Auth::user();

            if ($user && $company->owner_id === $user->id) {
                $company->members()->syncWithoutDetaching([
                    $user->id => ['joined_at' => now()],
                ]);

                if (!session('active_company_id')) {
                    session(['active_company_id' => $company->id]);
                    $user->updateQuietly(['last_company_id' => $company->id]);
                }
            }
        });

        static::updating(function (Company $company) {
            if ($user = Auth::user()) {
                $company->updated_by = $user->id;
            }
        });
    }

    public function scopeAccessible(Builder $query): Builder
    {
        $user = Auth::user();

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->hasRole('superadmin')) {
            return $query;
        }

        return $query->whereHas('members', function (Builder $query) use ($user) {
            $query->where('users.id', $user->id);
        });
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('legal_name', 'like', "%{$search}%")
              ->orWhere('tax_id', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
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
            } elseif ($value === 'false') {
                $query->whereNull($column);
            } else {
                $query->where($column, $value);
            }
        }

        return $query;
    }

    public function addMember(User $user, string $roleName, ?User $inviter = null): void
    {
        $this->members()->attach($user->id, [
            'invited_by' => $inviter?->id ?? Auth::id(),
            'joined_at' => now(),
        ]);

        setPermissionsTeamId($this->id);
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleName, 'company_id' => $this->id]);
        $user->assignRole($role);
    }

    public function updateMemberRole(User $member, string $roleName): void
    {
        if ($member->id === $this->owner_id) {
            throw new \App\Exceptions\BusinessRuleException('OWNER_PROTECTED', __('The Owner role cannot be changed here.'));
        }

        setPermissionsTeamId($this->id);

        $oldRoles = $member->roles()->where('roles.company_id', $this->id)->get();
        foreach ($oldRoles as $oldRole) {
            $member->removeRole($oldRole);
        }

        $newRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleName, 'company_id' => $this->id]);
        $member->assignRole($newRole);
    }

    public function removeMember(User $member): void
    {
        if ($member->id === $this->owner_id) {
            throw new \App\Exceptions\BusinessRuleException('OWNER_PROTECTED', __('The company owner cannot be removed from membership.'));
        }

        setPermissionsTeamId($this->id);

        $roles = $member->roles()->where('roles.company_id', $this->id)->get();
        foreach ($roles as $r) {
            $member->removeRole($r);
        }

        $this->members()->detach($member->id);
    }
}
