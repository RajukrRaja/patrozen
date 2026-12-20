<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_filters_search_company_role_and_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $match = User::factory()->create(['name' => 'Matching client', 'company_name' => 'Unique Workspace', 'role' => 'client', 'status' => 'active']);
        User::factory()->create(['name' => 'Inactive contact', 'company_name' => 'Unique Workspace', 'role' => 'client', 'status' => 'inactive']);
        User::factory()->create(['name' => 'Manager contact', 'company_name' => 'Unique Workspace', 'role' => 'manager', 'status' => 'active']);

        $this->actingAs($admin)->get(route('admin.users.index', [
            'search' => 'Unique Workspace',
            'role' => 'client',
            'status' => 'active',
        ]))
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->total() === 1 && $users->first()->is($match))
            ->assertSee('data-crm-dataset="users"', false)
            ->assertSee('Matching client')
            ->assertDontSee('Inactive contact')
            ->assertDontSee('Manager contact');
    }

    public function test_directory_remains_restricted_to_admins(): void
    {
        $client = User::factory()->create(['role' => 'client', 'status' => 'active']);

        $this->actingAs($client)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_core_lists_render_integrated_data_workspaces(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $this->actingAs($admin);

        foreach (['projects', 'invoices', 'tasks', 'leads'] as $module) {
            $this->get(route('admin.'.$module.'.index'))
                ->assertOk()
                ->assertSee('data-crm-dataset="'.$module.'"', false)
                ->assertSee('data-grid-table', false)
                ->assertSee('crm-data-workspace.css', false)
                ->assertSee('crm-data-footer', false)
                ->assertDontSee('More filters');
        }
    }
}
