<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembina_can_filter_and_search_students(): void
    {
        $pembina = User::factory()->pembina()->create();
        $pplg = SchoolClass::factory()->create(['name' => 'PPLG XI-3']);
        $tkj = SchoolClass::factory()->create(['name' => 'TKJ XI-1']);

        User::factory()->siswa()->create([
            'name' => 'Moh. Khanapi',
            'username' => 'mohkhanap12',
            'class_id' => $pplg->id,
        ]);
        User::factory()->siswa()->create([
            'name' => 'Johar Makarim',
            'username' => 'joharmk67',
            'class_id' => $tkj->id,
        ]);

        $response = $this->actingAs($pembina)->get(route('students.index', [
            'class_id' => $pplg->id,
            'search' => 'Khanapi',
        ]));

        $response->assertOk()
            ->assertSee('Moh. Khanapi')
            ->assertSee('mohkhanap12')
            ->assertDontSee('Johar Makarim');
    }

    public function test_pembina_can_create_student_with_default_password(): void
    {
        $pembina = User::factory()->pembina()->create();
        $class = SchoolClass::factory()->create(['name' => 'PPLG XI-3']);

        $this->actingAs($pembina)
            ->post(route('students.store'), [
                'name' => 'Moh. Khanapi',
                'username' => 'mohkhanap12',
                'class_id' => $class->id,
            ])
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'password123'));

        $student = User::where('username', 'mohkhanap12')->firstOrFail();

        $this->assertSame('siswa', $student->role);
        $this->assertTrue(Hash::check('password123', $student->password));
    }

    public function test_pembina_can_reset_student_password_from_confirmation_modal(): void
    {
        $pembina = User::factory()->pembina()->create();
        $class = SchoolClass::factory()->create();
        $student = User::factory()->siswa()->create([
            'name' => 'Aulia Rahma',
            'username' => 'aulia.rahma',
            'class_id' => $class->id,
        ]);

        $response = $this->actingAs($pembina)
            ->get(route('students.reset-password.confirm', $student));

        $response->assertOk()
            ->assertSee('Reset password Aulia Rahma ke default?')
            ->assertViewHas('newPassword');

        $newPassword = $response->viewData('newPassword');

        $this->actingAs($pembina)
            ->post(route('students.reset-password', $student), ['password' => $newPassword])
            ->assertRedirect(route('students.index'));

        $this->assertTrue(Hash::check($newPassword, $student->fresh()->password));
    }

    public function test_pembina_can_update_student(): void
    {
        $pembina = User::factory()->pembina()->create();
        $class = SchoolClass::factory()->create(['name' => 'PPLG XI-3']);
        $student = User::factory()->siswa()->create(['class_id' => $class->id]);

        $this->actingAs($pembina)
            ->get(route('students.edit', $student))
            ->assertOk();

        $this->actingAs($pembina)
            ->put(route('students.update', $student), [
                'name' => 'Dimas Hadi Syananda',
                'username' => 'dimashadi11',
                'class_id' => $class->id,
            ])
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'name' => 'Dimas Hadi Syananda',
            'username' => 'dimashadi11',
            'role' => 'siswa',
        ]);
    }

    public function test_pembina_can_manage_classes(): void
    {
        $pembina = User::factory()->pembina()->create();

        $this->actingAs($pembina)->get(route('classes.index'))->assertOk();
        $this->actingAs($pembina)->get(route('classes.create'))->assertRedirect(route('classes.index'));

        $this->actingAs($pembina)
            ->post(route('classes.store'), ['name' => 'PPLG XI-3'])
            ->assertRedirect(route('classes.index'));

        $class = SchoolClass::where('name', 'PPLG XI-3')->firstOrFail();

        $this->actingAs($pembina)
            ->get(route('classes.edit', $class))
            ->assertOk()
            ->assertViewHas('editingClass', fn (SchoolClass $editingClass): bool => $editingClass->is($class));

        $this->actingAs($pembina)
            ->put(route('classes.update', $class), ['name' => 'PPLG XI-4'])
            ->assertRedirect(route('classes.index'));

        $this->assertDatabaseHas('classes', ['name' => 'PPLG XI-4']);

        $this->actingAs($pembina)
            ->delete(route('classes.destroy', $class))
            ->assertRedirect(route('classes.index'));

        $this->assertDatabaseMissing('classes', ['id' => $class->id]);
    }

    public function test_class_with_students_cannot_be_deleted(): void
    {
        $pembina = User::factory()->pembina()->create();
        $class = SchoolClass::factory()->create();
        User::factory()->siswa()->create(['class_id' => $class->id]);

        $this->actingAs($pembina)
            ->get(route('classes.index'))
            ->assertOk()
            ->assertSee('Tidak dapat dihapus');

        $this->actingAs($pembina)
            ->delete(route('classes.destroy', $class))
            ->assertSessionHasErrors('error');

        $this->assertDatabaseHas('classes', ['id' => $class->id]);
    }

    public function test_siswa_cannot_access_pembina_pages(): void
    {
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->get(route('students.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('classes.index'))->assertForbidden();
    }
}
