<?php

namespace Tests\Feature;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LabViewsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        SystemSetting::clearCache();
        SystemSetting::set('competition_status', 'active');
    }

    protected function tearDown(): void
    {
        SystemSetting::clearCache();
        parent::tearDown();
    }

    private function createParticipant(): User
    {
        $suffix = uniqid();
        return User::create([
            'name' => 'Peserta Lab',
            'username' => "peserta_lab_{$suffix}",
            'email' => "lab_{$suffix}@example.test",
            'password' => Hash::make('password123'),
            'role' => 'participant',
        ]);
    }

    public function test_idor_lab_is_standalone_light_theme_without_navbar_or_footer(): void
    {
        $user = $this->createParticipant();

        $res1 = $this->actingAs($user)->get('/lab/idor?id=1');
        $res1->assertOk();
        $res1->assertSee('background: #f6f7f9;', false);
        $res1->assertSee('alice');
        $res1->assertDontSee('cylab-navbar', false);
        $res1->assertDontSee('ITEC CyberLab Security Academy');

        $res99 = $this->actingAs($user)->get('/lab/idor?id=99');
        $res99->assertOk();
        $res99->assertSee('hidden_admin');
        $res99->assertSee('FLAG{id0r_p4th_tr4v3rs4l}');
    }

    public function test_xss_lab_is_standalone_light_theme_and_triggers_flag(): void
    {
        $user = $this->createParticipant();

        $resPlain = $this->actingAs($user)->get('/lab/xss?q=laporan');
        $resPlain->assertOk();
        $resPlain->assertSee('background: #f6f7f9;', false);
        $resPlain->assertSee('Menampilkan hasil untuk: laporan', false);
        $resPlain->assertDontSee('cylab-navbar', false);
        $resPlain->assertDontSee('ITEC CyberLab Security Academy');
        $resPlain->assertDontSee('FLAG{xss_r3fl3ct3d_pwn3d}');

        $resXss = $this->actingAs($user)->get('/lab/xss?q=' . urlencode('<script>alert(1)</script>'));
        $resXss->assertOk();
        $resXss->assertSee('<script>alert(1)</script>', false);
        $resXss->assertSee('FLAG{xss_r3fl3ct3d_pwn3d}');
    }
}
