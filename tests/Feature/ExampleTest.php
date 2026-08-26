<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_displayed(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_health_endpoint(): void
    {
        $this->get('/health')->assertOk()->assertJsonStructure(['status', 'database', 'version']);
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_dashboard(): void
    {
        $company = Company::query()->create([
            'name' => 'Test Co',
            'slug' => 'test-co',
            'status' => 'ACTIVE',
            'timezone' => 'UTC',
        ]);
        $user = User::factory()->create([
            'company_id' => $company->id,
            'role' => 'OWNER',
        ]);

        $this->actingAs($user)->get('/')->assertOk();
    }
}
