<?php

namespace App\Traits;

use App\Models\AuditLog;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            $model->recordAuditLog('created', null, $model->getAuditAttributes());
        });

        static::updated(function ($model) {
            $oldValues = array_intersect_key($model->getOriginal(), $model->getDirty());
            $newValues = $model->getDirty();
            $model->recordAuditLog('updated', $oldValues, $newValues);
        });

        static::deleted(function ($model) {
            $model->recordAuditLog('deleted', $model->getAuditAttributes(), null);
        });
    }

    public function recordAuditLog(string $event, ?array $oldValues = null, ?array $newValues = null): void
    {
        $companyId = ($this instanceof Company) ? $this->id : ($this->company_id ?? session('active_company_id'));

        if (!$companyId) {
            return;
        }

        AuditLog::create([
            'company_id' => $companyId,
            'user_id' => Auth::id(),
            'event' => $event,
            'auditable_type' => static::class,
            'auditable_id' => $this->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function getAuditAttributes(): array
    {
        $hidden = array_flip($this->getHidden());
        return array_diff_key($this->attributesToArray(), $hidden);
    }
}
