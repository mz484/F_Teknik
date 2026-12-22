<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_only_published_posts(): void
    {
        Post::factory()->published()->create(['title' => 'Berita Terbit Uji']);
        Post::factory()->draft()->create(['title' => 'Berita Draf Uji']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Berita Terbit Uji')
            ->assertDontSee('Berita Draf Uji');
    }

    public function test_public_news_search_uses_database(): void
    {
        Post::factory()->published()->create(['title' => 'Robotika Kampus', 'content' => 'Konten robot.']);
        Post::factory()->published()->create(['title' => 'Seminar Material', 'content' => 'Konten material.']);

        $this->get(route('posts.index', ['q' => 'robot']))
            ->assertOk()
            ->assertSee('Robotika Kampus')
            ->assertDontSee('Seminar Material');
    }

    public function test_post_detail_can_be_opened_by_slug(): void
    {
        $post = Post::factory()->published()->create([
            'title' => 'Detail Berita Uji',
            'slug' => 'detail-berita-uji',
        ]);

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee('Detail Berita Uji');
    }

    public function test_draft_post_detail_returns_404(): void
    {
        $post = Post::factory()->draft()->create();

        $this->get(route('posts.show', $post))->assertNotFound();
    }

    public function test_study_program_page_reads_from_database(): void
    {
        StudyProgram::factory()->create(['name' => 'Teknik Uji Khusus', 'degree' => 'S1']);

        $this->get(route('study-programs.index'))
            ->assertOk()
            ->assertSee('Teknik Uji Khusus');
    }

    public function test_facility_page_reads_from_database(): void
    {
        Facility::factory()->create(['name' => 'Fasilitas Uji Khusus']);

        $this->get(route('facilities.index'))
            ->assertOk()
            ->assertSee('Fasilitas Uji Khusus');
    }

    public function test_profile_page_shows_settings_and_announcement_sidebar_home(): void
    {
        Setting::setValue('visi', 'Visi uji dari database');
        Announcement::factory()->create(['title' => 'Pengumuman Uji Database']);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Visi uji dari database');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Pengumuman Uji Database');
    }
}
