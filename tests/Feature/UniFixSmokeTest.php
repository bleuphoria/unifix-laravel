<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UniFixSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('UniFix');
        $this->get('/register')->assertOk()->assertSee('Create Reporter Account');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_can_access_dashboard_and_management_pages(): void
    {
        $admin = User::where('email', 'admin@campus.edu')->firstOrFail();

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Facility Operations Dashboard');
        $this->actingAs($admin)->get('/reports')->assertOk()->assertSee('FIX-0001');
        $this->actingAs($admin)->get('/admin/buildings')->assertOk()->assertSee('Engineering Complex');
        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('Plumbing');
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('Jane Doe');
        $this->actingAs($admin)->get('/profile')->assertOk()->assertSee('Account Profile');
    }

    public function test_role_middleware_blocks_reporter_from_admin_and_maintenance_modules(): void
    {
        $reporter = User::where('email', 'student.jane@campus.edu')->firstOrFail();

        $this->actingAs($reporter)->get('/dashboard')->assertOk()->assertSee('My Facility Reports');
        $this->actingAs($reporter)->get('/admin/buildings')->assertForbidden();
        $this->actingAs($reporter)->get('/maintenance')->assertForbidden();
    }

    public function test_maintenance_technician_can_view_assigned_work_order_and_is_blocked_from_others(): void
    {
        $tech = User::where('email', 'maint.alex@campus.edu')->firstOrFail();
        $assignedReport = Report::where('ticket_code', 'FIX-0002')->firstOrFail();
        $otherReport = Report::where('ticket_code', 'FIX-0003')->firstOrFail();

        $this->actingAs($tech)->get('/dashboard')->assertOk()->assertSee('Technician Workbench');
        $this->actingAs($tech)->get('/maintenance/work-orders/' . $assignedReport->id)->assertOk()->assertSee('FIX-0002');
        $this->actingAs($tech)->get('/maintenance/work-orders/' . $otherReport->id)->assertForbidden();
    }
}
