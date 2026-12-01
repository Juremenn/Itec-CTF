<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\Solve;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with required initial state.
     */
    public function run(): void
    {
        // 1. Seed System Settings
        $settings = [
            'active_mode'        => 'competition', // 'competition' | 'training'
            'competition_status' => 'active',      // 'active' | 'paused' | 'ended'
            'broadcast_message'  => 'Selamat datang di Platform Edukasi Keamanan Siber ITEC CyberLab!',
        ];

        foreach ($settings as $key => $val) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $val]
            );
        }

        // 2. Seed Single Authoritative Administrator
        // Note: Zero dummy cadet accounts seeded to preserve leaderboard integrity.
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Platform Instructor',
                'email'    => 'admin@cyberlab.local',
                'password' => Hash::make('Admin12345!'),
                'role'     => 'admin',
            ]
        );

        // 3. Seed Realistic Multi-Domain Challenges (All in Bahasa Indonesia)
        $challengesData = [
            [
                'title'       => 'SQL Injection - Bypass Otentikasi',
                'slug'        => 'sqli-login-bypass',
                'category'    => 'web',
                'difficulty'  => 'easy',
                'points'      => 100,
                'flag'        => 'FLAG{sql1_byp4ss_m4st3r}',
                'description' => 'Formulir login target menggabungkan input pengguna secara langsung ke dalam query SQL tanpa parameter prepared statement. Lewati mekanisme otentikasi tanpa kredensial akun yang valid.',
                'hint'        => "Coba batalkan validasi kata sandi menggunakan sintaks komentar SQL: admin' -- atau ' OR '1'='1",
                'remediation' => "Gunakan prepared statements dengan query terparameterisasi (seperti PDO prepared statements atau Eloquent ORM) untuk memisahkan struktur query dari input data.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'Insecure Direct Object Reference (IDOR) - Kebocoran Profil',
                'slug'        => 'idor-profile-leak',
                'category'    => 'web',
                'difficulty'  => 'easy',
                'points'      => 100,
                'flag'        => 'FLAG{id0r_p4th_tr4v3rs4l}',
                'description' => 'Halaman gateway profil mempercayai parameter identifikasi numerik (ID) yang dikirim pengguna tanpa memverifikasi hak akses otorisasi. Lakukan enumerasi ID untuk menemukan profil administrator yang tersembunyi.',
                'hint'        => "Ubah parameter id pada query URL bilah peramban. Lakukan enumerasi angka atau periksa nilai tinggi seperti ?id=99.",
                'remediation' => "Terapkan pemeriksaan otorisasi di sisi server untuk memvalidasi bahwa pengguna yang mengakses memiliki hak resmi untuk melihat objek data tersebut.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'Reflected Cross-Site Scripting (XSS)',
                'slug'        => 'xss-reflected',
                'category'    => 'web',
                'difficulty'  => 'easy',
                'points'      => 100,
                'flag'        => 'FLAG{xss_r3fl3ct3d_pwn3d}',
                'description' => 'Parameter pencarian merefleksikan string payload yang tidak disanitasi langsung ke dalam DOM peramban. Suntikkan payload JavaScript untuk mengeksekusi skrip berbahaya sembarang.',
                'hint'        => "Masukkan payload JavaScript seperti <script>alert(1)</script> atau payload error gambar seperti <img src=x onerror=alert(1)>.",
                'remediation' => "Terapkan context-aware HTML entity encoding (seperti htmlspecialchars) pada setiap output dinamis dan terapkan Content Security Policy (CSP) yang ketat.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'Pengungkapan Informasi & Pengintaian Web',
                'slug'        => 'info-disclosure-recon',
                'category'    => 'recon',
                'difficulty'  => 'easy',
                'points'      => 75,
                'flag'        => 'FLAG{h1dd3n_p4n3l_f0und}',
                'description' => 'Konfigurasi endpoint dan komentar kode pengembang membocorkan rute administratif internal. Telusuri artefak kebijakan pengindeksan perayap web untuk menemukan konsol debug tersembunyi.',
                'hint'        => "Periksa file /robots.txt atau komentar kode sumber HTML untuk menemukan rute direktori rahasia atau portal pemeliharaan.",
                'remediation' => "Jangan mengandalkan konsep obscurity atau robots.txt untuk keamanan. Batasi rute sensitif menggunakan middleware otentikasi dan firewall jaringan.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'Kelemahan Kriptografi - Analisis Caesar Cipher',
                'slug'        => 'crypto-caesar-cipher',
                'category'    => 'crypto',
                'difficulty'  => 'easy',
                'points'      => 100,
                'flag'        => 'FLAG{c43s4r_c1ph3r_cr4ck3d}',
                'description' => 'Sebuah transmisi data yang berhasil dicegat berisi pesan terenkripsi menggunakan sandi substitusi alfabet: "SYNT{p43f4e_p1cu3e_pe4px3q}". Dekripsi sandi tersebut untuk mendapatkan token flag aslinya.',
                'hint'        => "Analisis pergeseran alfabet. Perhatikan bahwa huruf 'S' bergeser menjadi 'F' dengan rotasi 13 langkah (ROT13)!",
                'remediation' => "Jangan pernah menggunakan sandi substitusi klasik untuk data sensitif. Gunakan standar enkripsi modern seperti AES-256-GCM atau ChaCha20-Poly1305.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'Wave a Flag - Eksekusi Binary Bantuan',
                'slug'        => 'wave-a-flag',
                'category'    => 'general',
                'difficulty'  => 'easy',
                'points'      => 100,
                'flag'        => 'FLAG{b1scu1ts_4nd_gr4vy_57d8c79}',
                'description' => 'Dapatkah Anda memanggil opsi bantuan (help flag) dari sebuah tool atau program biner? Program biner ini menyimpan informasi yang sangat bermanfaat... warm',
                'hint'        => "1. Program ini hanya dapat berjalan di Linux webshell atau komputer berbasis Linux.\n2. Untuk mengunduh file ke shell/terminal Anda, jalankan perintah: wget <URL>, di mana URL dapat ditemukan di bagian detail tantangan.\n3. Jalankan program dengan mengetik: ./warm, namun pastikan Anda telah memberikan izin eksekusi terlebih dahulu menggunakan: chmod +x warm\n4. Argumen -h dan --help adalah parameter paling umum untuk meminta informasi bantuan dari suatu program atau biner!\n5. Tidak semua program mengimplementasikan fitur bantuan seperti -h dan --help.",
                'remediation' => "Saat mengompilasi biner produksi dan perkakas baris perintah, jangan pernah menanamkan (hardcode) flag sensitif, token rahasia, atau kredensial privat ke dalam menu bantuan, string debug, atau seksi data biner.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'SQL Injection - Eksfiltrasi Katalog UNION',
                'slug'        => 'sqli-union-catalog',
                'category'    => 'web',
                'difficulty'  => 'medium',
                'points'      => 200,
                'flag'        => 'FLAG{uni0n_s3l3ct_h3r0}',
                'description' => 'Fitur pencarian katalog produk menggabungkan input pengguna secara langsung ke dalam query SQL SELECT. Eksploitasi celah ini menggunakan UNION-Based SQL Injection untuk menemukan tabel tersembunyi dan membaca flag di dalamnya.',
                'hint'        => "1. Cari jumlah kolom dengan ORDER BY 1--, ORDER BY 2--, dst.\n2. Uji kolom mana yang tampil dengan UNION SELECT 1,2,3,4,5--\n3. Enumerasi tabel melalui information_schema.tables WHERE table_schema=database()--\n4. Enumerasi kolom tabel target melalui information_schema.columns, lalu dump datanya.",
                'remediation' => "Gunakan query terparameterisasi atau Query Builder/Eloquent binding pada seluruh parameter pencarian, serta batasi hak akses database akun aplikasi.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'OS Command Injection - Diagnostik Jaringan',
                'slug'        => 'command-injection-ping',
                'category'    => 'web',
                'difficulty'  => 'medium',
                'points'      => 200,
                'flag'        => 'FLAG{cmd_1nj3ct10n_sh3ll}',
                'description' => 'Utilitas diagnostik ping meneruskan parameter host langsung ke interpreter shell sistem operasi tanpa penyaringan karakter khusus. Sisipkan perintah tambahan untuk menemukan dan membaca file flag.',
                'hint'        => "Gunakan pemisah perintah shell seperti ';' atau '&&' setelah IP (contoh: 127.0.0.1; ls), lalu baca file yang ditemukan dengan perintah cat.",
                'remediation' => "Hindari memanggil shell sistem secara langsung. Jika harus menjalankan perintah OS, gunakan API aman tanpa shell (execFile/escapeshellarg) dan terapkan validasi whitelist IP/hostname yang ketat.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'Broken Access Control - Manipulasi Token JWT',
                'slug'        => 'jwt-role-tampering',
                'category'    => 'web',
                'difficulty'  => 'medium',
                'points'      => 250,
                'flag'        => 'FLAG{jwt_t0k3n_f0rg3ry}',
                'description' => 'Portal Mitra API memakai JSON Web Token (JWT) untuk memverifikasi peran pengguna. Celah validasi algoritma dan secret yang lemah memungkinkan penyerang memalsukan klaim role menjadi admin.',
                'hint'        => "Dekode token JWT (Base64URL). Anda dapat mengganti header 'alg' menjadi 'none' dan mengubah payload 'role' menjadi 'admin', atau memecahkan secret HS256 yang lemah ('secret123').",
                'remediation' => "Tolak token dengan algoritma 'none' secara eksplisit, gunakan secret acak berentropi tinggi atau kunci asimetris RS256/EdDSA, dan selalu verifikasi signature di sisi server.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
        ];

        $solutions = [
            'sqli-login-bypass' => "1. Buka halaman toko /lab/sqli-login.\n2. Pada kolom Username, masukkan payload bypass otentikasi seperti: ' OR 1=1-- atau admin' -- (kosongkan password).\n3. Query di backend menjadi SELECT * FROM users WHERE username = '' OR 1=1-- ' AND password = '' LIMIT 1, sehingga kondisi WHERE selalu bernilai TRUE.\n4. Panel pengelola toko terbuka dan menampilkan flag: FLAG{sql1_byp4ss_m4st3r}.",
            'idor-profile-leak' => "1. Buka endpoint /lab/idor?id=1.\n2. Amati parameter query ?id=1 pada URL yang mengembalikan profil pengguna berdasarkan ID tanpa pengecekan sesi.\n3. Ubah nilai id menjadi 99 (/lab/idor?id=99) untuk mengakses profil hidden_admin.\n4. Salin flag dari profil tersebut: FLAG{id0r_p4th_tr4v3rs4l}.",
            'xss-reflected' => "1. Buka endpoint /lab/xss.\n2. Masukkan payload JavaScript ke kolom pencarian, misalnya: <script>alert(1)</script> atau <img src=x onerror=alert(1)>.\n3. Input direfleksikan tanpa HTML encoding ke dalam DOM sehingga skrip dieksekusi oleh browser.\n4. Flag muncul setelah payload terdeteksi: FLAG{xss_r3fl3ct3d_pwn3d}.",
            'info-disclosure-recon' => "1. Akses file kebijakan crawler di /robots.txt.\n2. Temukan entri Disallow yang mengarah ke rute tersembunyi /itec/secret-debug-panel.\n3. Buka URL /itec/secret-debug-panel di browser.\n4. Ambil flag yang tercantum di konsol debug: FLAG{h1dd3n_p4n3l_f0und}.",
            'crypto-caesar-cipher' => "1. Amati ciphertext: SYNT{p43f4e_p1cu3e_pe4px3q}.\n2. Perhatikan pola prefix CTF 'SYNT' yang memiliki 4 huruf seperti 'FLAG'.\n3. Hitung pergeseran alfabet dengan rotasi 13 (ROT13) untuk mendapatkan: FLAG{c43s4r_c1ph3r_cr4ck3d}.",
            'wave-a-flag' => "1. Unduh binary tantangan bernama warm dari halaman detail tantangan.\n2. Berikan izin eksekusi: chmod +x warm\n3. Jalankan dengan argumen bantuan: ./warm -h\n4. Program akan mencetak flag: FLAG{b1scu1ts_4nd_gr4vy_57d8c79}.",
            'sqli-union-catalog' => "1. Buka /lab/sqli-search.\n2. Tentukan jumlah kolom: ' ORDER BY 5-- (sukses) dan ' ORDER BY 6-- (error), berarti ada 5 kolom.\n3. Cek refleksi kolom: ' UNION SELECT 1,2,3,4,5-- \n4. Enumerasi daftar tabel di database aktif:\n' UNION SELECT 1, table_name, 3, 4, 5 FROM information_schema.tables WHERE table_schema=database()-- \n5. Setelah menemukan tabel secrets, enumerasi kolomnya:\n' UNION SELECT 1, column_name, 3, 4, 5 FROM information_schema.columns WHERE table_name='secrets'-- \n6. Dump isi tabel secrets:\n' UNION SELECT 1, `key`, 3, 4, `value` FROM secrets-- \n7. Flag ditemukan: FLAG{uni0n_s3l3ct_h3r0}.",
            'command-injection-ping' => "1. Buka utilitas diagnostik /lab/cmd-ping.\n2. Masukkan host diikuti pemisah perintah shell, misalnya: 127.0.0.1; ls\n3. Output menampilkan file flag.txt di direktori kerja.\n4. Baca isi file dengan payload: 127.0.0.1; cat flag.txt untuk mendapatkan FLAG{cmd_1nj3ct10n_sh3ll}.",
            'jwt-role-tampering' => "1. Buka /lab/jwt-portal dan salin token JWT tamu yang diberikan.\n2. Ubah header menjadi {\"alg\":\"none\",\"typ\":\"JWT\"} dan payload menjadi {\"sub\":\"1042\",\"username\":\"mitra_tamu\",\"role\":\"admin\"}, lalu encode Base64URL.\n3. Kirim token baru (header.payload.) untuk membuka akses admin dan mendapatkan FLAG{jwt_t0k3n_f0rg3ry}.",
        ];

        $challengeModels = [];
        foreach ($challengesData as $data) {
            $data['solution'] = $solutions[$data['slug']] ?? ($data['solution'] ?? null);
            $challengeModels[$data['slug']] = Challenge::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        // Purge challenges that have been removed from the seeder list
        Challenge::whereNotIn('slug', array_column($challengesData, 'slug'))->delete();

        // 4. Seed Vulnerable Lab data (Products, Secrets, Profiles)
        DB::table('products')->truncate();
        $products = [
            ['name' => 'Laptop Pro X1',       'category' => 'Elektronik',    'price' => 1299.99, 'description' => 'Laptop performa tinggi dengan RAM 32GB'],
            ['name' => 'Mouse Nirkabel',      'category' => 'Aksesoris',     'price' => 29.99,   'description' => 'Mouse nirkabel ergonomis, 2.4 GHz'],
            ['name' => 'Keyboard Mekanikal', 'category' => 'Aksesoris',     'price' => 89.99,   'description' => 'Keyboard mekanikal RGB dengan lampu latar'],
            ['name' => 'Monitor 4K 27"',      'category' => 'Elektronik',    'price' => 399.99,  'description' => 'Monitor panel IPS 4K ultra-wide'],
            ['name' => 'USB-C Hub 7-in-1',    'category' => 'Aksesoris',     'price' => 45.00,   'description' => 'Hub USB-C 7 port dengan port HDMI & SD'],
            ['name' => 'SSD 1TB NVMe',        'category' => 'Penyimpanan',   'price' => 79.99,   'description' => 'Solid state drive PCIe Gen4 NVMe M.2'],
            ['name' => 'Webcam HD 1080p',     'category' => 'Aksesoris',     'price' => 59.99,   'description' => 'Webcam Full HD dengan mikrofon internal'],
            ['name' => 'Kabel Ethernet Cat8', 'category' => 'Jaringan',      'price' => 9.99,    'description' => 'Kabel ethernet Cat8 shielded panjang 3 meter'],
            ['name' => 'RAM DDR5 32GB',       'category' => 'Komponen',      'price' => 129.99,  'description' => 'Modul memori desktop DDR5-5600'],
            ['name' => 'Power Bank 20000mAh', 'category' => 'Ponsel',        'price' => 49.99,   'description' => 'Power bank portabel pengisian daya cepat'],
        ];
        foreach ($products as $p) {
            DB::table('products')->insert(array_merge($p, ['created_at' => now(), 'updated_at' => now()]));
        }

        DB::table('secrets')->truncate();
        DB::table('secrets')->insert([
            ['key' => 'ctf_flag',   'value' => 'FLAG{uni0n_s3l3ct_h3r0}', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'db_version', 'value' => 'MariaDB 11 Server', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'admin_note', 'value' => 'Ingat selalu untuk membersihkan dan memvalidasi parameter pengguna sebelum rilis ke produksi!', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('profiles')->truncate();
        $profiles = [
            ['id' => 1, 'username' => 'alice',   'bio' => 'Penggemar keamanan siber dan peserta CTF.', 'role' => 'user', 'secret' => null],
            ['id' => 2, 'username' => 'bob',     'bio' => 'Pengembang Python dan penikmat kopi.', 'role' => 'user', 'secret' => null],
            ['id' => 3, 'username' => 'charlie', 'bio' => 'Pecinta Linux dan kontributor open-source.', 'role' => 'user', 'secret' => null],
            ['id' => 4, 'username' => 'diana',   'bio' => 'Insinyur jaringan dengan pengalaman 10 tahun.', 'role' => 'user', 'secret' => null],
            ['id' => 5, 'username' => 'eve',     'bio' => 'Analis malware dan reverse engineering.', 'role' => 'user', 'secret' => null],
            ['id' => 99, 'username' => 'hidden_admin', 'bio' => 'Selamat, Anda menemukan profil tersembunyi! Ini hadiah untuk Anda.', 'role' => 'admin', 'secret' => 'FLAG{id0r_p4th_tr4v3rs4l}'],
        ];
        foreach ($profiles as $p) {
            DB::table('profiles')->insert(array_merge($p, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
