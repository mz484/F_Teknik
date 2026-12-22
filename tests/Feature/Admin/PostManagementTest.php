<?php

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostManagementTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent('berita.png', $png);
    }

    public function test_editor_can_create_a_post_with_an_uploaded_image(): void
    {
        Storage::fake(config('filesystems.default'));

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.posts.store'), [
                'title' => 'Berita Baru dari Editor',
                'slug' => '',
                'content' => 'Isi berita contoh.',
                'published_at' => now()->toDateTimeString(),
                'image' => $this->fakePng(),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->firstOrFail();

        $this->assertSame('berita-baru-dari-editor', $post->slug);
        $this->assertNotNull($post->image_path);
        Storage::disk(config('filesystems.default'))->assertExists($post->image_path);
    }

    public function test_updating_a_post_replaces_the_old_image(): void
    {
        Storage::fake(config('filesystems.default'));

        $editor = User::factory()->editor()->create();
        $oldPath = $this->fakePng()->store('uploads/posts', config('filesystems.default'));
        $post = Post::factory()->create(['image_path' => $oldPath]);

        $this->actingAs($editor)
            ->put(route('admin.posts.update', $post), [
                'title' => $post->title,
                'slug' => $post->slug,
                'content' => $post->content,
                'image' => $this->fakePng(),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post->refresh();

        Storage::disk(config('filesystems.default'))->assertMissing($oldPath);
        Storage::disk(config('filesystems.default'))->assertExists($post->image_path);
    }

    public function test_slug_must_be_unique(): void
    {
        $editor = User::factory()->editor()->create();
        Post::factory()->create(['slug' => 'slug-sama']);

        $this->actingAs($editor)
            ->post(route('admin.posts.store'), [
                'title' => 'Judul Lain',
                'slug' => 'slug-sama',
                'content' => 'Isi berita.',
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_admin_post_search_uses_where_like(): void
    {
        $editor = User::factory()->editor()->create();

        Post::factory()->create(['title' => 'Robotika Juara Nasional', 'content' => 'Konten robot.']);
        Post::factory()->create(['title' => 'Seminar Energi Surya', 'content' => 'Konten energi.']);

        $this->actingAs($editor)
            ->get(route('admin.posts.index', ['q' => 'robot']))
            ->assertOk()
            ->assertSee('Robotika Juara Nasional')
            ->assertDontSee('Seminar Energi Surya');
    }

    public function test_editor_can_delete_a_post(): void
    {
        $editor = User::factory()->editor()->create();
        $post = Post::factory()->create();

        $this->actingAs($editor)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect();

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_editor_can_manage_announcements(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.announcements.index'))
            ->assertOk();

        $this->actingAs($editor)
            ->post(route('admin.announcements.store'), [
                'title' => 'Pengumuman Editor',
                'slug' => '',
                'content' => 'Isi pengumuman.',
                'published_at' => now()->toDateTimeString(),
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('announcements', ['slug' => 'pengumuman-editor']);
    }

    public function test_editor_receives_403_on_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        foreach ([
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.laboratories.index'),
            route('admin.lab-schedules.index'),
            route('admin.settings.edit'),
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }
}
