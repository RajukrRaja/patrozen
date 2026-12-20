<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_workspace_exposes_tabbed_analytics_and_work_queue(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('crm-studio.css')
            ->assertSee('data-studio-tabs="insights"', false)
            ->assertSee('data-studio-panel="revenue"', false)
            ->assertSee('data-studio-panel="acquisition"', false)
            ->assertSee('data-studio-panel="distribution"', false)
            ->assertSee('data-studio-tabs="queue"', false)
            ->assertSee('data-studio-panel="tasks"', false)
            ->assertSee('data-studio-panel="invoices"', false)
            ->assertSee('data-nav-dismiss', false);
    }

    public function test_directory_sorting_is_applied_before_pagination(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        for ($index = 29; $index >= 0; $index--) {
            User::factory()->create([
                'name' => 'Sort contact '.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'role' => 'client',
                'status' => 'active',
            ]);
        }

        $this->actingAs($admin)->get(route('admin.users.index', [
            'search' => 'Sort contact',
            'sort' => 'name',
            'direction' => 'asc',
        ]))
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->total() === 30
                && $users->first()->name === 'Sort contact 00'
                && $users->last()->name === 'Sort contact 24')
            ->assertSee('aria-sort="ascending"', false);

        $this->get(route('admin.users.index', ['search' => 'Sort contact', 'sort' => 'name', 'direction' => 'asc', 'page' => 2]))
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->count() === 5 && $users->first()->name === 'Sort contact 25');

        $this->get(route('admin.users.index', ['search' => 'Sort contact', 'sort' => 'name', 'direction' => 'desc']))
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->first()->name === 'Sort contact 29');
    }

    public function test_invalid_sort_parameters_fall_back_to_default_ordering(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $this->actingAs($admin)->get(route('admin.users.index', ['sort' => 'unknown_column', 'direction' => 'invalid']))
            ->assertOk();

        $this->get(route('admin.users.index', ['sort' => ['name'], 'direction' => ['desc']]))
            ->assertOk();
    }
}
