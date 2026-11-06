<?php

namespace Tests\Feature;

use App\Http\Middleware\MultiRoleMiddleware;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudyMaterialShortNoteApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // The API routes retain their production role middleware. These tests
        // focus on the controller contract; authentication is still required.
        $this->withoutMiddleware(MultiRoleMiddleware::class);
        $this->admin = User::factory()->admin()->create();
    }


    public function test_legacy_study_material_upload_still_infers_file_type(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin, 'sanctum')
            ->post('/api/v1/study-materials', [
                'title' => 'Legacy PDF upload',
                'type' => 'short_note',
                'file' => UploadedFile::fake()->create('legacy-handout.pdf', 20, 'application/pdf'),
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.material_type', 'pdf');

        $this->assertDatabaseHas('study_materials', [
            'title' => 'Legacy PDF upload',
            'material_type' => 'pdf',
        ]);
    }

    public function test_can_create_youtube_short_note_without_a_file(): void
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/study-materials/upload', [
                'title' => 'Introduction to Biology',
                'description' => 'A short lesson',
                'content' => '<p>Cell biology lesson</p>',
                'type' => 'short_note',
                'material_type' => 'youtube_link',
                'material_url' => 'https://youtu.be/abcDEF12345',
                'is_active' => true,
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Introduction to Biology')
            ->assertJsonPath('data.content', '<p>Cell biology lesson</p>')
            ->assertJsonPath('data.material_type', 'youtube_link')
            ->assertJsonPath('data.youtube_id', 'abcDEF12345')
            ->assertJsonPath('data.file_path', null);

        $this->assertDatabaseHas('study_materials', [
            'title' => 'Introduction to Biology',
            'type' => 'short_note',
            'material_type' => 'youtube_link',
            'file_path' => null,
        ]);
    }

    public function test_resources_are_listed_only_under_their_explicit_parent_note(): void
    {
        $parent = StudyMaterial::create([
            'title' => 'Algebra lesson',
            'description' => 'Parent note',
            'content' => '<p>Lesson content</p>',
            'type' => 'short_note',
            'material_type' => 'youtube_link',
            'material_url' => 'https://youtu.be/abcDEF12345',
            'youtube_id' => 'abcDEF12345',
            'created_by' => $this->admin->id,
            'is_active' => true,
        ]);

        $childResponse = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/study-materials/upload', [
                'title' => 'Algebra worksheet',
                'type' => 'short_note',
                'material_type' => 'other',
                'material_url' => 'https://example.com/algebra-worksheet.pdf',
                'parent_material_id' => $parent->id,
                'is_active' => true,
            ]);

        $childResponse->assertCreated()
            ->assertJsonPath('data.parent_material_id', $parent->id);

        $this->getJson('/api/v1/study-materials/short-notes?parent_material_id=' . $parent->id)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Algebra worksheet');

        $this->getJson('/api/v1/study-materials/short-notes')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Algebra lesson');
    }

    public function test_can_update_learning_content_and_deactivate_a_note(): void
    {
        $note = StudyMaterial::create([
            'title' => 'Chemistry',
            'type' => 'short_note',
            'material_type' => 'youtube_link',
            'material_url' => 'https://youtu.be/abcDEF12345',
            'youtube_id' => 'abcDEF12345',
            'created_by' => $this->admin->id,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/study-materials/' . $note->id, [
                'content' => '<h2>Atoms and molecules</h2>',
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('data.content', '<h2>Atoms and molecules</h2>')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('study_materials', [
            'id' => $note->id,
            'content' => '<h2>Atoms and molecules</h2>',
            'is_active' => 0,
        ]);
    }

    public function test_deleting_a_parent_note_deletes_its_attached_resource_records(): void
    {
        $parent = StudyMaterial::create([
            'title' => 'Physics',
            'type' => 'short_note',
            'material_type' => 'youtube_link',
            'material_url' => 'https://youtu.be/abcDEF12345',
            'youtube_id' => 'abcDEF12345',
            'created_by' => $this->admin->id,
            'is_active' => true,
        ]);

        $child = StudyMaterial::create([
            'parent_material_id' => $parent->id,
            'title' => 'Physics handout',
            'type' => 'short_note',
            'material_type' => 'other',
            'material_url' => 'https://example.com/physics-handout.pdf',
            'created_by' => $this->admin->id,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson('/api/v1/study-materials/' . $parent->id)
            ->assertOk();

        $this->assertDatabaseMissing('study_materials', ['id' => $parent->id]);
        $this->assertDatabaseMissing('study_materials', ['id' => $child->id]);
    }
}
