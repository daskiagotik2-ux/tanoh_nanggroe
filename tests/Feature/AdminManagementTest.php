<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_disable_enable_and_delete_other_admin_accounts(): void
    {
        $currentAdmin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $otherAdmin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($currentAdmin, 'admin')
            ->get(route('admin.admins.index'))
            ->assertOk()
            ->assertSee('Kelola Admin')
            ->assertSee($currentAdmin->email)
            ->assertSee($otherAdmin->email)
            ->assertSee(route('admin.admins.store'), false);

        $this->post(route('admin.admins.store'), [
            'name' => 'Admin Baru',
            'email' => 'admin.baru@example.test',
            'password' => 'SecureAdminPass!2026',
            'password_confirmation' => 'SecureAdminPass!2026',
        ])->assertRedirect(route('admin.admins.index'));

        $createdAdmin = User::where('email', 'admin.baru@example.test')->firstOrFail();
        $this->assertSame('admin', $createdAdmin->role);
        $this->assertTrue((bool) $createdAdmin->is_active);
        $this->assertTrue(Hash::check('SecureAdminPass!2026', $createdAdmin->password));

        $this->put(route('admin.admins.update', $otherAdmin), [
            'name' => 'Nama Diperbarui',
            'email' => 'admin.updated@example.test',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $otherAdmin->id,
            'name' => 'Nama Diperbarui',
            'email' => 'admin.updated@example.test',
            'role' => 'admin',
        ]);

        $this->from(route('admin.admins.index'))
            ->patch(route('admin.admins.status', $otherAdmin), ['is_active' => 0])
            ->assertRedirect(route('admin.admins.index'));
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id, 'is_active' => false]);

        $this->from(route('admin.admins.index'))
            ->patch(route('admin.admins.status', $otherAdmin), ['is_active' => 1])
            ->assertRedirect(route('admin.admins.index'));
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id, 'is_active' => true]);

        $this->delete(route('admin.admins.destroy', $otherAdmin))
            ->assertRedirect(route('admin.admins.index'));
        $this->assertDatabaseMissing('users', ['id' => $otherAdmin->id]);
    }

    public function test_current_admin_cannot_disable_or_delete_themselves(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.admins.index'))
            ->patch(route('admin.admins.status', $admin), ['is_active' => 0])
            ->assertSessionHasErrors('admin');

        $this->from(route('admin.admins.index'))
            ->delete(route('admin.admins.destroy', $admin))
            ->assertSessionHasErrors('admin');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_their_profile_and_change_password_with_current_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.account.edit'))
            ->assertOk()
            ->assertSee('Informasi profil')
            ->assertSee('Ganti password')
            ->assertSee($admin->email);

        $this->put(route('admin.account.profile'), [
            'name' => 'Admin Profil Baru',
            'email' => 'profil.admin@example.test',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Admin Profil Baru',
            'email' => 'profil.admin@example.test',
        ]);

        $this->put(route('admin.account.password'), [
            'current_password' => 'password',
            'password' => 'AnotherSecurePass!2026',
            'password_confirmation' => 'AnotherSecurePass!2026',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('AnotherSecurePass!2026', $admin->fresh()->password));
    }

    public function test_admin_management_cannot_modify_a_non_admin_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.admins.update', $seller), [
                'name' => 'Not Allowed',
                'email' => $seller->email,
            ])
            ->assertNotFound();
    }
}
