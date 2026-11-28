<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageProfile;
use App\Filament\Resources\Experiences\Pages\ManageExperiences;
use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Filament\Actions\CreateAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(PortfolioSeeder::class);
    }

    public function test_homepage_shows_content_from_database(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('RIO EKO')
            ->assertSee('PT Norxel Teknologi Indonesia')
            ->assertSee('Web Manajemen Kos')
            ->assertSee('Universitas Semarang')
            ->assertSee('profile/foto-rio.jpg')
            ->assertSee('"@context":"https://schema.org"', false);
    }

    public function test_homepage_still_loads_when_database_has_no_content(): void
    {
        Profile::query()->delete();
        Project::query()->delete();

        $this->get('/')->assertOk();
    }

    public function test_keep_alive_writes_to_the_database_without_creating_a_session(): void
    {
        $this->get('/keep-alive')
            ->assertOk()
            ->assertJson(['status' => 'ok'])
            ->assertCookieMissing(config('session.cookie'));

        $this->assertDatabaseHas('cache', ['key' => config('cache.prefix').'keep-alive']);
    }

    public function test_only_projects_with_url_get_a_link(): void
    {
        $this->get('/')->assertDontSee('Lihat proyek');

        Project::query()->orderBy('sort_order')->first()->update(['url' => 'https://contoh.example']);

        $response = $this->get('/')->assertSee('href="https://contoh.example"', false);

        $this->assertSame(1, substr_count($response->getContent(), 'class="proj-link"'));
    }

    public function test_rich_text_is_sanitized(): void
    {
        Profile::query()->first()->update(['about_body' => '<p>Halo</p><script>alert(1)</script>']);

        $this->get('/')->assertSee('<p>Halo</p>', false)->assertDontSee('alert(1)', false);
    }

    public function test_seeder_does_not_overwrite_edited_content(): void
    {
        Profile::query()->first()->update(['hero_role' => 'Sudah diedit']);

        $this->seed(PortfolioSeeder::class);

        $this->assertSame('Sudah diedit', Profile::query()->first()->hero_role);
        $this->assertSame(2, Project::count());
    }

    public function test_guest_cannot_open_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_admin_pages_load(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['', '/manage-profile', '/experiences', '/projects', '/skills', '/educations', '/certificates'] as $page) {
            $this->get('/admin'.$page)->assertOk();
        }
    }

    public function test_admin_can_edit_profile_and_replace_photo(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageProfile::class)
            ->fillForm([
                'hero_role' => 'Peran baru dari admin',
                'photo' => [UploadedFile::fake()->create('baru.jpg', 100, 'image/jpeg')],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $profile = Profile::query()->first();

        $this->assertSame(1, Profile::count());
        $this->assertNotSame('profile/foto-rio.jpg', $profile->photo);
        Storage::disk('public')->assertExists($profile->photo);
        $this->assertCount(3, $profile->stats);
        $this->assertCount(5, $profile->soft_skills);
        $this->get('/')->assertSee('Peran baru dari admin')->assertSee($profile->photo);
    }

    public function test_admin_can_add_project_with_image(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageProjects::class)
            ->callAction(CreateAction::class, [
                'name' => 'Proyek Baru',
                'description' => 'Deskripsi proyek baru',
                'tags' => ['Laravel'],
                'image' => [UploadedFile::fake()->create('proyek.png', 100, 'image/png')],
            ])
            ->assertHasNoActionErrors();

        $project = Project::query()->where('name', 'Proyek Baru')->firstOrFail();

        $this->assertSame(3, $project->sort_order);
        Storage::disk('public')->assertExists($project->image);
        $this->get('/')->assertSee('Proyek Baru')->assertSee($project->image);
    }

    public function test_admin_can_edit_experience_highlights(): void
    {
        $this->actingAs(User::factory()->create());
        $experience = Experience::query()->orderBy('sort_order')->first();

        Livewire::test(ManageExperiences::class)
            ->callTableAction('edit', $experience, ['role' => 'Senior Engineer'])
            ->assertHasNoTableActionErrors();

        $experience->refresh();

        $this->assertSame('Senior Engineer', $experience->role);
        $this->assertCount(4, $experience->highlights);
        $this->assertIsString($experience->highlights[0]);
    }
}
