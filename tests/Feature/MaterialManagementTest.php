<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembina_sees_material_table_and_can_filter_by_category(): void
    {
        $pembina = User::factory()->pembina()->create();
        $grammar = Category::factory()->create(['name' => 'Grammar']);
        $writing = Category::factory()->create(['name' => 'Writing']);

        Material::create([
            'category_id' => $grammar->id,
            'created_by' => $pembina->id,
            'title' => 'Simple Present Tense',
            'content' => 'Konten grammar.',
        ]);
        Material::create([
            'category_id' => $writing->id,
            'created_by' => $pembina->id,
            'title' => 'Writing a Personal Letter',
            'content' => 'Konten writing.',
        ]);

        $this->actingAs($pembina)
            ->get(route('materials.index'))
            ->assertOk()
            ->assertViewIs('materials.pembina')
            ->assertSee('Materi Pembelajaran')
            ->assertSee('Daftar Materi')
            ->assertSee('Kelola Kategori')
            ->assertSee('Simple Present Tense')
            ->assertSee('Writing a Personal Letter');

        $this->actingAs($pembina)
            ->get(route('materials.index', ['category_id' => $grammar->id]))
            ->assertOk()
            ->assertViewIs('materials.pembina')
            ->assertSee('Simple Present Tense')
            ->assertDontSee('Writing a Personal Letter');
    }

    public function test_pembina_sees_material_form_and_can_add_category_from_it(): void
    {
        $pembina = User::factory()->pembina()->create();
        $category = Category::factory()->create(['name' => 'Grammar']);

        $this->actingAs($pembina)
            ->get(route('materials.create'))
            ->assertOk()
            ->assertSee('Tambah Materi')
            ->assertSee('Lengkapi informasi dan konten materi')
            ->assertSee('+ Tambah kategori baru');

        $this->actingAs($pembina)
            ->post(route('categories.store'), [
                'name' => 'Conversation',
                'redirect_to' => route('materials.create'),
            ])
            ->assertRedirect(route('materials.create', ['category_id' => Category::where('name', 'Conversation')->firstOrFail()->id]));

        $this->assertDatabaseHas('categories', ['name' => 'Conversation']);

        $material = Material::create([
            'category_id' => $category->id,
            'created_by' => $pembina->id,
            'title' => 'Simple Present Tense',
            'content' => 'Konten grammar.',
        ]);

        $this->actingAs($pembina)
            ->get(route('materials.edit', $material))
            ->assertOk()
            ->assertSee('Edit Materi')
            ->assertSee('Simple Present Tense');
    }

    public function test_siswa_sees_student_material_view(): void
    {
        $siswa = User::factory()->siswa()->create();
        $pembina = User::factory()->pembina()->create();
        $category = Category::factory()->create(['name' => 'Grammar']);

        Material::create([
            'category_id' => $category->id,
            'created_by' => $pembina->id,
            'title' => 'Simple Present Tense',
            'content' => 'Konten grammar.',
        ]);

        $this->actingAs($siswa)
            ->get(route('materials.index'))
            ->assertOk()
            ->assertViewIs('materials.index')
            ->assertSee('Materi Belajar');
    }

    public function test_pembina_can_manage_categories(): void
    {
        $pembina = User::factory()->pembina()->create();

        $this->actingAs($pembina)->get(route('categories.index'))->assertOk();
        $this->actingAs($pembina)->get(route('categories.create'))->assertRedirect(route('categories.index'));

        $this->actingAs($pembina)
            ->post(route('categories.store'), ['name' => 'Conversation'])
            ->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Conversation')->firstOrFail();

        $this->actingAs($pembina)
            ->get(route('categories.edit', $category))
            ->assertOk()
            ->assertViewHas('editingCategory', fn (Category $editingCategory): bool => $editingCategory->is($category));

        $this->actingAs($pembina)
            ->put(route('categories.update', $category), ['name' => 'Speaking'])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Speaking']);

        $this->actingAs($pembina)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_with_materials_cannot_be_deleted(): void
    {
        $pembina = User::factory()->pembina()->create();
        $category = Category::factory()->create();

        Material::create([
            'category_id' => $category->id,
            'created_by' => $pembina->id,
            'title' => 'Simple Present Tense',
            'content' => 'Konten grammar.',
        ]);

        $this->actingAs($pembina)
            ->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Tidak dapat dihapus');

        $this->actingAs($pembina)
            ->delete(route('categories.destroy', $category))
            ->assertSessionHasErrors('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_siswa_cannot_access_category_pages(): void
    {
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->get(route('categories.index'))->assertForbidden();
    }
}
