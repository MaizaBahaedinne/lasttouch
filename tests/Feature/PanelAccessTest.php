<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PanelAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(UserRole $role, array $extra = []): User
    {
        return User::factory()->create(['role' => $role, ...$extra]);
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_only_admin_manages_users(): void
    {
        $this->actingAs($this->user(UserRole::Admin))->get('/admin/users')->assertOk();

        foreach ([UserRole::Office, UserRole::Technician] as $role) {
            $user = $this->user($role);
            $this->actingAs($user)->get('/admin')->assertOk()->assertSee('/en/brand');
            $this->actingAs($user)->get('/admin/users')->assertForbidden();
        }
    }

    public function test_inactive_user_is_blocked(): void
    {
        $this->actingAs($this->user(UserRole::Admin, ['is_active' => false]))->get('/admin')->assertForbidden();
    }

    public function test_panel_uses_the_user_language(): void
    {
        $this->actingAs($this->user(UserRole::Admin, ['locale' => 'ar']))->get('/admin/users')
            ->assertSee('dir="rtl"', false)->assertSee('المستخدمون');
    }

    public function test_admin_creates_a_user(): void
    {
        $this->actingAs($this->user(UserRole::Admin));

        Livewire::test(ManageUsers::class)->callAction('create', [
            'name' => 'Tech', 'email' => 'tech@example.com', 'password' => 'long-password',
            'role' => UserRole::Technician->value, 'locale' => 'en', 'is_active' => true,
        ])->assertHasNoFormErrors();

        $this->assertSame(UserRole::Technician, User::firstWhere('email', 'tech@example.com')->role);
    }

    public function test_admin_cannot_demote_or_delete_themselves(): void
    {
        $admin = $this->user(UserRole::Admin);
        $this->actingAs($admin);

        Livewire::test(ManageUsers::class)
            ->assertActionHidden(TestAction::make('delete')->table($admin))
            ->callAction(TestAction::make('edit')->table($admin), [
                'name' => 'Renamed', 'role' => UserRole::Technician->value, 'is_active' => false,
            ]);

        $admin->refresh();
        $this->assertSame('Renamed', $admin->name);
        $this->assertTrue($admin->isAdmin() && $admin->is_active);
    }
}
