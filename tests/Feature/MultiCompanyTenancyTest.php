<?php

namespace Tests\Feature;

use App\Enum\PermissionsEnum;
use App\Enum\RolesEnum;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MultiCompanyTenancyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_switch_active_company_if_member()
    {
        $user = User::factory()->create();
        $company1 = Company::create([
            'name' => 'Company A',
            'currency' => 'IDR',
            'owner_id' => $user->id,
            'status' => 1,
        ]);
        $company2 = Company::create([
            'name' => 'Company B',
            'currency' => 'IDR',
            'owner_id' => $user->id,
            'status' => 1,
        ]);

        $company1->members()->attach($user->id);
        $company2->members()->attach($user->id);

        $response = $this->actingAs($user)
            ->post(route('company.switch'), [
                'company_id' => $company2->id,
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertEquals($company2->id, session('active_company_id'));
    }

    public function test_user_cannot_switch_to_company_they_do_not_belong_to()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $company = Company::create([
            'name' => 'Private Company',
            'currency' => 'IDR',
            'owner_id' => $otherUser->id,
            'status' => 1,
        ]);

        $response = $this->actingAs($user)
            ->post(route('company.switch'), [
                'company_id' => $company->id,
            ]);

        // Expect 403 / BusinessRuleException FORBIDDEN
        $this->assertTrue(session('active_company_id') !== $company->id);
    }

    public function test_audit_log_is_recorded_when_company_is_created()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        session(['active_company_id' => 999]); // simulate session

        $company = Company::create([
            'name' => 'Audit Test Company',
            'currency' => 'IDR',
            'owner_id' => $user->id,
            'status' => 1,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => Company::class,
            'auditable_id' => $company->id,
            'event' => 'created',
        ]);
    }
}
