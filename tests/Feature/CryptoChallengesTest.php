<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\Solve;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CryptoChallengesTest extends TestCase
{
    use DatabaseTransactions;

    private const CHALLENGES = [
        'crypto-vigenere-archive' => [
            'difficulty' => 'easy',
            'points' => 100,
            'flag' => 'FLAG{vigenere_itu_mudah_dipecahkan}',
            'file' => 'crypto_sandi_kuno.zip',
        ],
        'crypto-repeating-xor' => [
            'difficulty' => 'easy',
            'points' => 125,
            'flag' => 'FLAG{xor_known_plaintext_attack_ez}',
            'file' => 'crypto_xor_berulang.zip',
        ],
        'crypto-rsa-fermat' => [
            'difficulty' => 'medium',
            'points' => 200,
            'flag' => 'FLAG{fermat_factorization_close_primes}',
            'file' => 'crypto_rsa_prima_dekat.zip',
        ],
        'crypto-rsa-hastad' => [
            'difficulty' => 'medium',
            'points' => 225,
            'flag' => 'FLAG{hastad_broadcast_crt_cube_root}',
            'file' => 'crypto_rsa_siaran.zip',
        ],
        'crypto-aes-ctr-nonce' => [
            'difficulty' => 'medium',
            'points' => 250,
            'flag' => 'FLAG{ctr_nonce_reuse_two_time_pad}',
            'file' => 'crypto_aes_ctr_nonce.zip',
        ],
    ];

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

    private function createParticipant(): User
    {
        return User::create([
            'name' => 'Peserta Uji LKS',
            'username' => 'peserta_lks_' . uniqid(),
            'email' => 'peserta_' . uniqid() . '@example.test',
            'password' => Hash::make('password123'),
            'role' => 'participant',
        ]);
    }

    public function test_all_five_lks_crypto_challenges_are_seeded_completely(): void
    {
        foreach (self::CHALLENGES as $slug => $meta) {
            $challenge = Challenge::where('slug', $slug)->first();

            $this->assertNotNull($challenge, "Missing challenge {$slug}");
            $this->assertSame('crypto', $challenge->category);
            $this->assertSame($meta['difficulty'], $challenge->difficulty);
            $this->assertSame($meta['points'], $challenge->points);
            $this->assertSame($meta['flag'], $challenge->flag);
            $this->assertTrue($challenge->is_active);
            $this->assertNotEmpty($challenge->description);
            $this->assertNotEmpty($challenge->hint);
            $this->assertNotEmpty($challenge->remediation);
            $this->assertNotEmpty($challenge->solution);
        }
    }

    public function test_crypto_challenge_pages_and_artifact_downloads_work(): void
    {
        SystemSetting::set('competition_status', 'active');
        $user = $this->createParticipant();

        $indexResponse = $this->actingAs($user)->get('/challenges?category=crypto');
        $indexResponse->assertOk();

        foreach (self::CHALLENGES as $slug => $meta) {
            $challenge = Challenge::where('slug', $slug)->firstOrFail();
            $indexResponse->assertSee($challenge->title);

            $showResponse = $this->actingAs($user)->get("/challenges/{$slug}");
            $showResponse->assertOk();
            $showResponse->assertSee("Unduh Arsip {$meta['file']}");
            $showResponse->assertSee("/files/{$meta['file']}");

            $downloadResponse = $this->get("/files/{$meta['file']}");
            $downloadResponse->assertOk();
            $zipPath = $downloadResponse->baseResponse->getFile()->getPathname();
            $this->assertStringStartsWith("PK\x03\x04", file_get_contents($zipPath, false, null, 0, 4));
        }
    }

    public function test_crypto_artifact_download_button_locks_when_competition_paused(): void
    {
        SystemSetting::set('competition_status', 'paused');
        $user = $this->createParticipant();

        $response = $this->actingAs($user)->get('/challenges/crypto-vigenere-archive');
        $response->assertOk();
        $response->assertSee('Artefak Tantangan Dikunci');
        $response->assertDontSee('Unduh Arsip crypto_sandi_kuno.zip');
    }

    public function test_flag_submission_rejects_wrong_flag_and_accepts_valid_flags(): void
    {
        SystemSetting::set('competition_status', 'active');
        $user = $this->createParticipant();

        foreach (self::CHALLENGES as $slug => $meta) {
            $challenge = Challenge::where('slug', $slug)->firstOrFail();

            $wrongResponse = $this->actingAs($user)->post("/challenges/{$challenge->id}/submit", [
                'flag' => 'FLAG{wrong_flag_attempt}',
            ]);
            $wrongResponse->assertSessionHas('error');
            $this->assertFalse(
                Solve::where('user_id', $user->id)->where('challenge_id', $challenge->id)->exists()
            );

            $validResponse = $this->actingAs($user)->post("/challenges/{$challenge->id}/submit", [
                'flag' => $meta['flag'],
            ]);
            $validResponse->assertSessionHas('success');
            $this->assertTrue(
                Solve::where('user_id', $user->id)->where('challenge_id', $challenge->id)->exists()
            );
        }
    }
}
