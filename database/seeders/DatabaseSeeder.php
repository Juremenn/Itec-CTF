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
            [
                'title'       => 'Sandi Kuno - Dekripsi Vigenere Cipher',
                'slug'        => 'crypto-vigenere-archive',
                'category'    => 'crypto',
                'difficulty'  => 'easy',
                'points'      => 100,
                'flag'        => 'FLAG{vigenere_itu_mudah_dipecahkan}',
                'description' => 'Sebuah pesan dari arsip lama dienkripsi memakai sandi polialfabetik abad ke-16 dengan kata kunci pendek. Unduh arsip tantangan, analisis pola awalan format flag, dan pulihkan pesan aslinya.',
                'hint'        => "1. Unduh dan ekstrak file crypto_sandi_kuno.zip untuk membaca pesan.txt.\n2. Sandi Vigenere menggeser tiap huruf berdasarkan kunci yang diulang; karakter non-huruf seperti '{', '_', dan '}' tidak menggeser indeks kunci.\n3. Empat huruf pertama ciphertext berasal dari prefix 'FLAG'. Kurangkan huruf ciphertext dengan 'FLAG' (modulo 26) untuk memperoleh 4 huruf pertama kunci, lalu cari huruf kelima dari kata kunci tersebut.",
                'remediation' => "Sandi klasik seperti Vigenere rentan terhadap analisis frekuensi dan serangan known-plaintext. Gunakan skema enkripsi terautentikasi modern seperti AES-GCM atau ChaCha20-Poly1305.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'XOR Berulang - Serangan Known Plaintext',
                'slug'        => 'crypto-repeating-xor',
                'category'    => 'crypto',
                'difficulty'  => 'easy',
                'points'      => 125,
                'flag'        => 'FLAG{xor_known_plaintext_attack_ez}',
                'description' => 'Flag dienkripsi dengan operasi XOR menggunakan kunci acak sepanjang 4 byte yang diulang sepanjang pesan. Kunci tidak ikut disimpan, tetapi skrip enkripsi dan ciphertext heksadesimal tersedia untuk dianalisis.',
                'hint'        => "1. Unduh dan ekstrak crypto_xor_berulang.zip (berisi enc.py dan output.txt).\n2. Sifat XOR adalah simetris: jika C = P XOR K, maka K = C XOR P.\n3. Karena panjang kunci 4 byte dan flag diawali 'FLAG', lakukan XOR antara 4 byte pertama ciphertext dengan b'FLAG' untuk mendapatkan seluruh kunci, lalu dekripsi seluruh ciphertext.",
                'remediation' => "Jangan pernah memakai kunci pendek yang diulang untuk stream XOR. Gunakan stream cipher atau mode AEAD standar dengan kunci minimal 128-bit dan nonce unik untuk setiap pesan.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'RSA Prima Bertetangga - Faktorisasi Fermat',
                'slug'        => 'crypto-rsa-fermat',
                'category'    => 'crypto',
                'difficulty'  => 'medium',
                'points'      => 200,
                'flag'        => 'FLAG{fermat_factorization_close_primes}',
                'description' => 'Implementasi RSA 1024-bit memilih bilangan prima p tepat setelah bilangan prima q agar pembuatan kunci lebih cepat. Manfaatkan jarak kedua faktor prima yang berdekatan untuk memfaktorkan modulus n dan mendekripsi ciphertext.',
                'hint'        => "1. Unduh dan ekstrak crypto_rsa_prima_dekat.zip (berisi chall.py dan output.txt).\n2. Saat p dan q sangat dekat, n = p * q = a^2 - b^2 dengan a sedikit lebih besar dari sqrt(n).\n3. Mulai dari a = isqrt(n) + 1 dan naikkan a hingga a^2 - n merupakan kuadrat sempurna b^2. Setelah itu, p = a - b dan q = a + b, lalu hitung d = inverse(e, (p-1)*(q-1)).",
                'remediation' => "Selalu hasilkan kedua bilangan prima RSA secara independen menggunakan CSPRNG dengan jarak |p - q| yang besar sesuai rekomendasi standar kriptografi (minimal 2048-bit untuk produksi).",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'RSA Siaran Rahasia - Serangan Hastad (e=3)',
                'slug'        => 'crypto-rsa-hastad',
                'category'    => 'crypto',
                'difficulty'  => 'medium',
                'points'      => 225,
                'flag'        => 'FLAG{hastad_broadcast_crt_cube_root}',
                'description' => 'Satu laporan rahasia yang identik dikirim ke tiga server cabang menggunakan eksponen publik e = 3 tanpa padding acak pada tiga modulus RSA berbeda. Gabungkan ketiga ciphertext untuk memulihkan pesan dan flag di dalamnya.',
                'hint'        => "1. Unduh dan ekstrak crypto_rsa_siaran.zip (berisi chall.py dan output.txt).\n2. Karena pesan sama m dienkripsi dengan e = 3 pada 3 modulus saling prima (n1, n2, n3), gunakan Chinese Remainder Theorem (CRT) untuk memperoleh X = m^3 mod (n1 * n2 * n3).\n3. Karena m < n_i maka m^3 < n1 * n2 * n3, sehingga nilai X sama persis dengan m^3 di bilangan bulat. Hitung akar pangkat tiga bulat (integer cube root) dari X lalu ubah ke bytes.",
                'remediation' => "Jangan pernah mengenkripsi pesan mentah (textbook RSA) dengan eksponen publik kecil. Selalu terapkan skema padding acak seperti OAEP (Optimal Asymmetric Encryption Padding) sebelum enkripsi RSA.",
                'mode_target' => 'both',
                'is_active'   => true,
            ],
            [
                'title'       => 'AES-CTR Nonce Reuse - Two-Time Pad',
                'slug'        => 'crypto-aes-ctr-nonce',
                'category'    => 'crypto',
                'difficulty'  => 'medium',
                'points'      => 250,
                'flag'        => 'FLAG{ctr_nonce_reuse_two_time_pad}',
                'description' => 'Sistem pencatatan panitia mengenkripsi dua baris log menggunakan AES mode CTR dengan kunci dan nonce yang dipakai ulang dari counter awal yang sama. Isi log pertama adalah pengumuman publik yang tercantum di kode sumber.',
                'hint'        => "1. Unduh dan ekstrak crypto_aes_ctr_nonce.zip (berisi chall.py dan output.txt).\n2. Pada mode CTR, enkripsi bekerja seperti stream cipher: C = P XOR keystream.\n3. Karena KEY, NONCE, dan initial_value sama untuk kedua log, keystream keduanya identik. Maka C1 XOR C2 = P1 XOR P2, sehingga P2 = C1 XOR C2 XOR P1 dengan P1 adalah variabel known di chall.py.",
                'remediation' => "Pastikan pasangan (key, nonce) pada AES-CTR atau AES-GCM tidak pernah dipakai ulang. Gunakan nonce acak 96-bit dari CSPRNG atau counter monotonik persisten, dan pilih mode AEAD (AES-GCM/ChaCha20-Poly1305) untuk menjaga integritas.",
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
            'crypto-vigenere-archive' => "1. Unduh dan ekstrak crypto_sandi_kuno.zip, lalu baca isi pesan.txt: XLNJ{dagrqmje_vwc_euqdp_vichkshxdv}.\n2. Hitung selisih huruf XLNJ terhadap FLAG (mod 26): X-F=S, L-L=A, N-A=N, J-G=D -> 4 huruf pertama kunci adalah 'SAND'.\n3. Uji 26 kemungkinan huruf ke-5 (atau langsung coba kata kunci 5 huruf 'SANDI') untuk mendekripsi Vigenere tanpa menggeser indeks pada karakter non-huruf.\n4. Hasil dekripsi dengan kunci SANDI menghasilkan: FLAG{vigenere_itu_mudah_dipecahkan}.",
            'crypto-repeating-xor' => "1. Unduh dan ekstrak crypto_xor_berulang.zip (enc.py dan output.txt).\n2. Dari enc.py terlihat panjang kunci 4 byte yang diulang sepanjang flag.\n3. Ubah hex di output.txt menjadi bytes, lalu hitung key = bytes(ct[i] ^ b'FLAG'[i] for i in range(4)).\n4. Verifikasi byte ke-5 (ct[4] ^ key[0] == ord('{')), lalu XOR seluruh ciphertext dengan key berulang untuk mendapatkan: FLAG{xor_known_plaintext_attack_ez}.",
            'crypto-rsa-fermat' => "1. Unduh dan ekstrak crypto_rsa_prima_dekat.zip (chall.py dan output.txt).\n2. Dari chall.py, p adalah bilangan prima pertama setelah q sehingga p dan q sangat berdekatan.\n3. Terapkan faktorisasi Fermat: mulai dari a = isqrt(n) + 1, cari a sampai a^2 - n menjadi kuadrat sempurna b^2, lalu peroleh p = a - b dan q = a + b.\n4. Hitung phi = (p - 1) * (q - 1), d = inverse(e, phi), dan m = pow(c, d, n), lalu ubah ke bytes: FLAG{fermat_factorization_close_primes}.",
            'crypto-rsa-hastad' => "1. Unduh dan ekstrak crypto_rsa_siaran.zip (chall.py dan output.txt).\n2. Ketiga ciphertext memakai e = 3 dan pesan yang sama pada tiga modulus berbeda (n1, n2, n3).\n3. Gabungkan (c1, n1), (c2, n2), dan (c3, n3) dengan Chinese Remainder Theorem (CRT) untuk memperoleh X = m^3 mod (n1 * n2 * n3).\n4. Hitung akar pangkat tiga bilangan bulat (binary search integer cube root) dari X, lalu konversi ke bytes untuk menemukan: FLAG{hastad_broadcast_crt_cube_root}.",
            'crypto-aes-ctr-nonce' => "1. Unduh dan ekstrak crypto_aes_ctr_nonce.zip (chall.py dan output.txt).\n2. Pada chall.py, fungsi enc() selalu membuat Counter baru dengan NONCE dan initial_value = 0 yang sama, sehingga keystream c1 dan c2 identik.\n3. Ambil nilai known dari chall.py, lalu hitung plaintext kedua dengan p2 = bytes(a ^ b ^ k for a, b, k in zip(c1, c2, known)).\n4. Pesan log kedua yang pulih memuat flag: FLAG{ctr_nonce_reuse_two_time_pad}.",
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
