<?php

namespace App\Http\Controllers\Dashboard;

use App\Enum\RolesEnum;
use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyMember;
use App\Models\User;
use App\Traits\ControllerTrait;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class CompanyMemberController extends Controller
{
    use ControllerTrait;

    protected ?Company $company = null;

    protected function company(?string $companyId = null): Company
    {
        if ($this->company) {
            return $this->company;
        }

        $companyId ??= request()->route('company');
        $this->company = $companyId ? Company::findOrFail($companyId) : Company::current();

        if (!$this->company) {
            throw new BusinessRuleException('NO_ACTIVE_COMPANY', __('No active company selected.'));
        }

        return $this->company;
    }

    public function index(Request $request, string $company): View
    {
        $company = $this->company($company);
        $models = CompanyMember::where('company_id', $company->id)
                               ->with(['user.roles', 'company'])
                               ->filter($request->get('filters'))
                               ->search($request->get('search'))
                               ->orderBy('id')
                               ->paginate($request->get('per-page', 10))
                               ->appends('query', null)
                               ->withQueryString();

        return view('dashboard.companies.members.index', compact('models', 'company'));
    }

    public function form(string $company, string $id = null): View
    {
        $company = $this->company($company);
        $model = empty($id) ? new CompanyMember() : $this->findModel(['id' => $id]);

        return view('dashboard.companies.members.form', [
            'company' => $company,
            'model' => $model,
            'roles' => RolesEnum::assignableRoles(),
        ]);
    }

    public function save(Request $request, string $company, string $id = null)
    {
        $this->company($company);
        $model = empty($id) ? new CompanyMember() : $this->findModel(['id' => $id]);

        $params = $request->all();

        $model->rules(empty($id) ? null : 'update');

        $model->validator($params, empty($id) ? null : 'update')->validate();

        if ($request->ajax()) {
            return;
        }

        $model->autoFill($params, ['email', 'role']);

        $model->saveOrFail();

        return back()->with('success', __('Previous action has been saved.'));
    }

    public function create(string $company): View
    {
        return $this->form($company);
    }

    public function edit(string $company, string $member): View
    {
        return $this->form($company, $member);
    }

    public function store(Request $request, string $company)
    {
        return $this->save($request, $company);
    }

    public function update(Request $request, string $company, string $member)
    {
        return $this->save($request, $company, $member);
    }

    public function destroy(string $company, string $member)
    {
        $this->company($company);
        return $this->delete($member, request());
    }

    public function findModel(array $params)
    {
        return CompanyMember::where('company_id', $this->company()->id)
            ->where($params)
            ->firstOrFail();
    }
}
