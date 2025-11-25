<?php

namespace Tests\Feature;

use App\SchoolClass;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // run default migrations
        $this->artisan('migrate');
    }

    public function test_editor_can_create_class()
    {
        $user = factory(User::class)->create(['role' => 'editor']);
        $this->actingAs($user)
            ->post(route('insertclass'), ['class_name' => 'Grade 1'])
            ->assertRedirect();

        $this->assertDatabaseHas('classes', ['class_name' => 'Grade 1']);
        $this->assertDatabaseHas('class_versions', ['class_name' => 'Grade 1', 'version_number' => 1]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'create', 'model' => 'classes']);
    }

    public function test_concurrency_prevents_overwrite()
    {
        $user = factory(User::class)->create(['role' => 'editor']);
        $cls = SchoolClass::create(['class_name' => 'Grade 2', 'version' => 1]);
        $this->actingAs($user);

        // simulate stale version
        $this->post(route('updateclass', ['id' => $cls->id]), [
            'class_name' => 'Grade 2A',
            'version' => 0,
        ])->assertSessionHasErrors('version');
    }

    public function test_admin_can_soft_delete_and_restore()
    {
        $admin = factory(User::class)->create(['role' => 'admin']);
        $cls = SchoolClass::create(['class_name' => 'Grade 3', 'version' => 1]);
        $this->actingAs($admin)
            ->post(route('class.performDelete', ['id' => $cls->id]), ['cascade' => 0])
            ->assertRedirect();

        $this->assertSoftDeleted('classes', ['id' => $cls->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'delete', 'model_id' => $cls->id]);

        $this->post(route('class.restore', ['id' => $cls->id]))->assertRedirect();
        $this->assertDatabaseHas('classes', ['id' => $cls->id, 'deleted_at' => null]);
    }
}

