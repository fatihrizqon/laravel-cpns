<?php

namespace App\Http\Controllers\Dashboard;

use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Company;
use App\Traits\ControllerTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompanyController extends Controller
{
    use ControllerTrait;

    public function index(Request $request): View
    {
        $models = Company::accessible()
                         ->filter($request->get('filters'))
                         ->search($request->get('search'))
                         ->orderBy('id')
                         ->paginate($request->get('per-page', 10))
                         ->appends('query', null)
                         ->withQueryString();

        return view('dashboard.companies.index', compact('models'));
    }

    public function form(string $id = null)
    {
        $model = empty($id) ? new Company : $this->findModel(['id' => $id]);

        return view('dashboard.companies.form', compact('model'));
    }

    public function view(string $id)
    {
        $model = $this->findModel(['id' => $id]);

        return view('dashboard.companies.show', compact('model'));
    }

    public function save(Request $request, string $id = null)
    {
        $model = empty($id) ? new Company : $this->findModel(['id' => $id]);

        $params = $request->all();

        $model->rules(empty($id) ? null : 'update');

        $model->validator($params, empty($id) ? null : 'update')->validate();

        if ($request->ajax()) {
            return;
        }

        $model->autoFill($params);

        $model->saveOrFail();

        return back()->with('success', __('Previous action has been saved.'));
    }

    public function findModel(array $params)
    {
        return Company::where($params)->firstOrFail();
    }

    public function switch(Request $request): RedirectResponse
    {
        $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
        ]);

        $companyId = (int) $request->company_id;
        $user = Auth::user();

        $isMember = $user->hasRole('superadmin') || $user->companies()->where('companies.id', $companyId)->exists();

        if (!$isMember) {
            throw new BusinessRuleException('FORBIDDEN', __('You are not registered as a member of this company.'));
        }

        session(['active_company_id' => $companyId]);
        $user->updateQuietly(['last_company_id' => $companyId]);

        return redirect()->route('dashboard')->with('success', __('Successfully switched active company.'));
    }

    public function transferOwnership(Request $request, string $id)
    {
        $company = Company::findOrFail($id);
        $user = Auth::user();

        // Hanya owner saat ini atau superadmin yang boleh transfer ownership
        if ($company->owner_id !== $user->id && !$user->hasRole('superadmin')) {
            throw new BusinessRuleException('FORBIDDEN', __('Only the owner can transfer company ownership.'));
        }

        $request->validate([
            'new_owner_id' => ['required', 'exists:users,id'],
        ]);

        $newOwnerId = (int) $request->new_owner_id;

        // Pastikan new owner sudah jadi member
        if (!$company->members()->where('users.id', $newOwnerId)->exists()) {
            throw new BusinessRuleException('VALIDATION_ERROR', __('The prospective owner must be a member of this company first.'));
        }

        $company->owner_id = $newOwnerId;
        $company->save();

        // Update Spatie Roles di scope company ini
        setPermissionsTeamId($company->id);
        $ownerRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => \App\Enum\RolesEnum::Owner->value, 'company_id' => $company->id]);
        $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => \App\Enum\RolesEnum::Admin->value, 'company_id' => $company->id]);

        $newOwner = User::find($newOwnerId);
        $newOwner->assignRole($ownerRole);

        // Turunkan owner lama menjadi admin di company ini
        if ($user->id !== $newOwnerId && !$user->hasRole('superadmin')) {
            $user->removeRole($ownerRole);
            $user->assignRole($adminRole);
        }

        if ($request->ajax()) {
            return;
        }

        return back()->with('success', __('Ownership has been transfered.'));
    }
}
