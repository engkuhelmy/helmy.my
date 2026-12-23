<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_profile_renders_all_engku_helmy_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Engku Helmy')
            ->assertSee('Engku Anwar Hilmi')
            ->assertSee('10+ Tahun')
            ->assertSee('2,000+')
            ->assertSee('EA Group Company')
            ->assertSee('KelasAI.my')
            ->assertSee('Filemai.my')
            ->assertSee('KerjaAI.my')
            ->assertDontSee('Ikan Bakar Sedap Nombor Satu Kuantan')
            ->assertSee('Google Malaysia')
            ->assertSee('/images/logos/google.svg')
            ->assertSee('/images/logos/meta.svg')
            ->assertSee('/images/logos/shopee.svg')
            ->assertSee('/images/logos/itrain-asia.png')
            ->assertSee('/images/logos/mof.svg')
            ->assertSee('/images/logos/kbs.png')
            ->assertSee('/images/logos/kklw.png')
            ->assertSee('/images/logos/mdec.png')
            ->assertSee('/images/logos/sitec.png')
            ->assertSee('/images/logos/risda.svg')
            ->assertSee('/images/logos/mada.png')
            ->assertSee('/images/logos/ketengah.png')
            ->assertSee('Kementerian Kewangan Malaysia (MOF)')
            ->assertSee('github.com/engkuhelmy');
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertStatus(200)->assertSee('Log Masuk Admin');
    }

    public function test_admin_can_login_and_access_all_cms_tabs(): void
    {
        $login = $this->post('/admin/login', [
            'email' => 'admin@helmy.my',
            'password' => 'test-only-password',
        ]);

        $login->assertRedirect('/admin');

        foreach (['profil', 'media', 'slides', 'stats', 'services', 'projects', 'collaborations', 'contact', 'security'] as $tab) {
            $this->get('/admin?tab=' . $tab)->assertStatus(200);
        }
    }

    public function test_admin_can_update_theme_and_inline_text(): void
    {
        $admin = User::where('email', 'admin@helmy.my')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/settings', [
                '_tab' => 'profil',
                '_section' => 'design',
                'theme_preset' => 'crimson',
                'portrait_grayscale' => '1',
                'display_name' => 'Engku Helmy',
            ])
            ->assertRedirect('/admin?tab=profil');

        $this->assertEquals('crimson', SiteSetting::allAsMap()['theme_preset']);

        $this->actingAs($admin)
            ->postJson('/admin/inline', [
                'key' => 'pull_quote',
                'value' => 'STRATEGI DATA & AUTOMASI AI.',
            ])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->get('/')->assertSee('STRATEGI DATA &amp; AUTOMASI AI.', false);
    }

    public function test_admin_can_add_and_delete_project(): void
    {
        $admin = User::where('email', 'admin@helmy.my')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/projects', [
                'name' => 'Projek Test AI',
                'category' => 'AI SaaS',
                'status' => 'Live',
                'description' => 'Penerangan ujian projek.',
                'url' => 'https://example.com',
                'icon' => 'sparkles',
            ])
            ->assertRedirect('/admin?tab=projects');

        $project = Project::where('name', 'Projek Test AI')->firstOrFail();
        $this->get('/')->assertSee('Projek Test AI');

        $this->actingAs($admin)
            ->delete('/admin/projects/' . $project->id)
            ->assertRedirect('/admin?tab=projects');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }
}
