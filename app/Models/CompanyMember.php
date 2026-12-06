<?php

namespace App\Models;

use Carbon\Carbon;
use App\Enum\RolesEnum;
use App\Traits\ModelTrait;
use App\Traits\ValidatableTrait;
use App\Exceptions\BusinessRuleException;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompanyMember extends Model
{
    use ModelTrait, ValidatableTrait;

    protected $table = 'company_members';

    protected $fillable = [
        'company_id',
        'user_id',
        'invited_by',
        'joined_at',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
    ];

    /**
     * Temporary virtual attribute for role assignment
     */
    public ?string $role = null;

    /**
     * Temporary virtual attribute for user email when inviting
     */
    public ?string $email = null;

    public function getNameAttribute(): ?string
    {
        return $this->user?->name;
    }

    public function getEmailAttribute(): ?string
    {
        return $this->email ?? $this->user?->email;
    }

    public function roles(): HasMany
    {
        return $this->user ? $this->user->roles()->where('roles.company_id', $this->company_id) : $this->hasMany(Role::class, 'company_id')->whereRaw('1 = 0');
    }

    public function rules($scenario = null)
    {
        return $scenario === 'update' ? [
            'role' => ['required', 'string'],
        ] : [
            'email' => ['required', 'email', 'exists:users,email'],
            'role' => ['required', 'string'],
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    protected static function booted(): void
    {
        $assertCanManage = function (Company $company, string $action) {
            $user = Auth::user();

            setPermissionsTeamId($company->id);

            if ($company->owner_id !== $user->id && ! $user->hasRole(['admin', 'superadmin'])) {
                throw new BusinessRuleException('FORBIDDEN', __('Only Owner or Admin can :action.', ['action' => $action]));
            }
        };

        static::creating(function (self $member) use ($assertCanManage) {
            $company = Company::current()
                ?? throw new BusinessRuleException('NO_ACTIVE_COMPANY', __('No active company selected.'));

            $assertCanManage($company, __('add company members'));

            $user = User::where('email', $member->email)->first()
                ?? throw new BusinessRuleException(
                    'VALIDATION_ERROR',
                    __('User with this email is not registered yet. The user must register an account first.')
                );

            if (static::where('company_id', $company->id)->where('user_id', $user->id)->exists()) {
                throw new BusinessRuleException('VALIDATION_ERROR', __('This user is already a member of this company.'));
            }

            $member->company_id = $company->id;
            $member->user_id    = $user->id;
            $member->invited_by = Auth::id();
            $member->joined_at  = now();
        });

        static::updating(function (self $member) use ($assertCanManage) {
            $company = $member->company ?? Company::current();

            $assertCanManage($company, __('update member roles'));

            if ($member->user_id === $company->owner_id) {
                throw new BusinessRuleException('OWNER_PROTECTED', __('The Owner role cannot be changed here.'));
            }
        });

        static::deleting(function (self $member) use ($assertCanManage) {
            $company = $member->company ?? Company::current();

            $assertCanManage($company, __('remove members from the company'));

            if ($member->user_id === $company->owner_id) {
                throw new BusinessRuleException('OWNER_PROTECTED', __('The company owner cannot be removed from membership.'));
            }

            if ($member->user) {
                setPermissionsTeamId($member->company_id);
                $member->user->syncRoles([]);
            }
        });

        // Menggantikan created + updated; hanya jalan saat kolom role berubah.
        static::saved(function (self $member) {
            if (! $member->role || ! $member->user) {
                return;
            }

            setPermissionsTeamId($member->company_id);

            $member->user->syncRoles([
                Role::firstOrCreate(['name' => $member->role, 'company_id' => $member->company_id]),
            ]);
        });
    }

    public function scopeActiveCompany(Builder $query): Builder
    {
        $companyId = session('active_company_id');
        return $query->where('company_id', $companyId);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->whereHas('user', function (Builder $q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('username', 'like', "%{$search}%")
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

    public function getRoleEnum(): RolesEnum
    {
        // 1. Jika user adalah owner perusahaan
        if ($this->company && (int) $this->user_id === (int) $this->company->owner_id) {
            return RolesEnum::Owner;
        }

        // 2. Ambil role dari Spatie roles scoped by company_id
        $companyId = $this->company_id;
        $roleName = $this->user?->roles
            ?->first(fn ($r) => (int) $r->company_id === (int) $companyId)?->name;

        // Fallback jika belum di-eager load
        if (!$roleName && $this->user) {
            $roleName = $this->user->roles()
                ->where('roles.company_id', $companyId)
                ->value('name');
        }

        return RolesEnum::tryFrom($roleName ?? '') ?? RolesEnum::Staff;
    }

    public function getRole(): string
    {
        return $this->getRoleEnum()->value;
    }
}
