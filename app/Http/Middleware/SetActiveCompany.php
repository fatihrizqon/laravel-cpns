<?php

namespace App\Http\Middleware;

use App\Exceptions\BusinessRuleException;
use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class SetActiveCompany
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        $activeCompanyId = session('active_company_id');

        // Jika belum ada di session, fallback ke user->last_company_id atau company pertama user
        if (!$activeCompanyId) {
            $company = null;
            if ($user->last_company_id) {
                $company = $user->companies()->where('companies.id', $user->last_company_id)->where('status', 1)->first()
                    ?? ($user->hasRole('superadmin') ? Company::where('id', $user->last_company_id)->where('status', 1)->first() : null);
            }

            if (!$company) {
                $company = $user->companies()->where('status', 1)->first();
            }

            if ($company) {
                $activeCompanyId = $company->id;
                session(['active_company_id' => $activeCompanyId]);
                if ($user->last_company_id !== $activeCompanyId) {
                    $user->updateQuietly(['last_company_id' => $activeCompanyId]);
                }
            }
        }

        // Jika ada activeCompanyId, validasi keanggotaan dan set permissions team id
        if ($activeCompanyId) {
            $isMember = $user->hasRole('superadmin') || $user->companies()->where('companies.id', $activeCompanyId)->exists();

            if (!$isMember) {
                session()->forget('active_company_id');
                throw new BusinessRuleException('FORBIDDEN', __('You are not registered as a member of this company.'), 403);
            }

            // Atur Spatie Teams ID untuk permission resolver
            setPermissionsTeamId($activeCompanyId);
            app(PermissionRegistrar::class)->setPermissionsTeamId($activeCompanyId);
        }

        return $next($request);
    }
}
