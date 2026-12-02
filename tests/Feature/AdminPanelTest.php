<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\ChallengeRequest;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        SystemSetting::clearCache();
    }

    protected function tearDown(): void
    {
        SystemSetting::clearCache();
        parent::tearDown();
    }

    private function createUser(string $role): User
    {
        $suffix = uniqid();
        return User::create([
            'name' => $role === 'admin' ? 'Admin Uji' : 'Peserta Uji',
            'username' => "{$role}_test_{$suffix}",
            'email' => "{$role}_{$suffix}@example.test",
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);
    }

    public function test_stealth_admin_guard_protects_admin_routes(): void
    {
        $this->get('/itec/admin')->assertRedirect();

        $participant = $this->createUser('participant');
        $this->actingAs($participant)->get('/itec/admin')->assertNotFound();
    }

    public function test_admin_dashboard_renders_custom_modal_metrics_and_search(): void
    {
        $admin = $this->createUser('admin');

        $response = $this->actingAs($admin)->get('/itec/admin');
        $response->assertOk();
        $response->assertSee('id="adminConfirmModal"', false);
        $response->assertSee('Sinkronkan Migrasi &amp; Seeder', false);
        $response->assertSee('Katalog Tantangan');
        $response->assertSee('Total Penyelesaian');
        $response->assertDontSee('return confirm(', false);
    }

    public function test_admin_can_toggle_mode_and_status_and_broadcast(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->post('/itec/admin/toggle-mode', [
                'active_mode' => 'training',
                'competition_status' => 'paused',
            ])
            ->assertSessionHas('success');

        SystemSetting::clearCache();
        $this->assertSame('training', SystemSetting::activeMode());
        $this->assertSame('paused', SystemSetting::competitionStatus());

        $this->actingAs($admin)
            ->post('/itec/admin/broadcast', [
                'broadcast_message' => 'Pengumuman uji coba admin panel.',
            ])
            ->assertSessionHas('success');

        SystemSetting::clearCache();
        $this->assertSame('Pengumuman uji coba admin panel.', SystemSetting::get('broadcast_message'));

        $this->actingAs($admin)
            ->post('/itec/admin/reset-scores', ['confirm_reset' => 'SALAH'])
            ->assertSessionHas('error');
    }

    public function test_admin_challenge_crud_and_show_view_work_including_general_and_solution(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)->get('/itec/admin/challenges')->assertOk()->assertDontSee('return confirm(', false);
        $this->actingAs($admin)->get('/itec/admin/challenges/create')->assertOk()->assertSee('value="general"', false)->assertSee('name="solution"', false);

        $slug = 'uji-general-' . uniqid();
        $this->actingAs($admin)
            ->post('/itec/admin/challenges', [
                'title' => 'Tantangan Uji General',
                'slug' => $slug,
                'category' => 'general',
                'difficulty' => 'easy',
                'points' => 150,
                'flag' => 'FLAG{uji_admin_crud}',
                'description' => 'Deskripsi uji coba.',
                'hint' => 'Petunjuk uji coba.',
                'remediation' => 'Mitigasi uji coba.',
                'solution' => '1. Langkah uji coba.',
                'mode_target' => 'both',
                'is_active' => 1,
            ])
            ->assertRedirect('/itec/admin/challenges');

        $challenge = Challenge::where('slug', $slug)->firstOrFail();
        $this->assertSame('general', $challenge->category);
        $this->assertSame('1. Langkah uji coba.', $challenge->solution);

        $this->actingAs($admin)
            ->get("/itec/admin/challenges/{$challenge->id}")
            ->assertOk()
            ->assertSee('Tantangan Uji General')
            ->assertSee('FLAG{uji_admin_crud}')
            ->assertSee('1. Langkah uji coba.');

        $this->actingAs($admin)
            ->get("/itec/admin/challenges/{$challenge->id}/edit")
            ->assertOk()
            ->assertSee('value="general"', false)
            ->assertSee('1. Langkah uji coba.');

        $this->actingAs($admin)
            ->put("/itec/admin/challenges/{$challenge->id}", [
                'title' => 'Tantangan Uji Diperbarui',
                'slug' => $slug,
                'category' => 'general',
                'difficulty' => 'medium',
                'points' => 200,
                'flag' => 'FLAG{uji_admin_crud_v2}',
                'description' => 'Deskripsi diperbarui.',
                'hint' => 'Petunjuk baru.',
                'remediation' => 'Mitigasi baru.',
                'solution' => '2. Langkah diperbarui.',
                'mode_target' => 'both',
                'is_active' => 1,
            ])
            ->assertRedirect('/itec/admin/challenges');

        $challenge->refresh();
        $this->assertSame('Tantangan Uji Diperbarui', $challenge->title);
        $this->assertSame('2. Langkah diperbarui.', $challenge->solution);

        $this->actingAs($admin)
            ->delete("/itec/admin/challenges/{$challenge->id}")
            ->assertRedirect('/itec/admin/challenges');

        $this->assertNull(Challenge::find($challenge->id));
    }

    public function test_admin_challenge_requests_moderation_works(): void
    {
        $admin = $this->createUser('admin');
        $participant = $this->createUser('participant');

        $req = ChallengeRequest::create([
            'user_id' => $participant->id,
            'author_name' => $participant->name,
            'author_email' => $participant->email,
            'title' => 'Usulan Uji Kripto',
            'category' => 'crypto',
            'difficulty' => 'medium',
            'description' => 'Usulan tantangan kriptografi baru.',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get('/itec/admin/challenge-requests')
            ->assertOk()
            ->assertSee('Usulan Uji Kripto')
            ->assertDontSee('return confirm(', false);

        $this->actingAs($admin)
            ->post("/itec/admin/challenge-requests/{$req->id}/status", [
                'status' => 'approved',
                'admin_notes' => 'Layak masuk katalog.',
            ])
            ->assertSessionHas('success');

        $req->refresh();
        $this->assertSame('approved', $req->status);
        $this->assertSame('Layak masuk katalog.', $req->admin_notes);

        $this->actingAs($admin)
            ->delete("/itec/admin/challenge-requests/{$req->id}")
            ->assertSessionHas('success');

        $this->assertNull(ChallengeRequest::find($req->id));
    }
}
