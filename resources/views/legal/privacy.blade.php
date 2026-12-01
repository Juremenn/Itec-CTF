@include('legal.document', [
    'pageTitle' => 'Kebijakan Privasi',
    'subtitle' => 'Kebijakan Privasi Platform ITEC CyberLab',
    'updatedAt' => '1 Desember 2026',
    'contactNote' => 'Untuk pertanyaan terkait pengelolaan data pribadi, pembaruan akun, atau penghapusan riwayat skor, hubungi administrator laboratorium ITEC Organization di lingkungan SMK Metland Cileungsi.',
    'relatedLabel' => 'Baca Ketentuan Layanan',
    'relatedRoute' => route('legal.terms'),
    'sections' => [
        [
            'id' => 'data-yang-dikumpulkan',
            'heading' => 'Data yang Dikumpulkan',
            'body' => 'Saat Anda mendaftar dan menggunakan ITEC CyberLab, kami menyimpan informasi akun dasar berupa nama tampilan, username, alamat email, dan kata sandi terenkripsi. Kami juga mencatat riwayat penyelesaian tantangan, poin yang diperoleh, serta waktu pengiriman flag untuk menampilkan progres belajar dan papan skor.',
        ],
        [
            'id' => 'penggunaan-informasi',
            'heading' => 'Penggunaan Informasi',
            'body' => 'Data akun dan aktivitas lab hanya digunakan untuk mengoperasikan sistem otentikasi, menghitung peringkat peserta, mencegah penyalahgunaan pengiriman permintaan tantangan melalui pembatasan laju, serta membantu instruktur memantau capaian pembelajaran di lingkungan SMK Metland Cileungsi.',
        ],
        [
            'id' => 'sesi-dan-cookie',
            'heading' => 'Sesi dan Cookie',
            'body' => 'Platform menggunakan cookie sesi esensial untuk menjaga status masuk Anda dan melindungi formulir dari serangan pemalsuan permintaan lintas situs. Kami tidak membagikan data pribadi peserta kepada pihak ketiga untuk keperluan iklan maupun pelacakan komersial.',
        ],
        [
            'id' => 'keamanan-dan-penghapusan',
            'heading' => 'Keamanan dan Penghapusan Data',
            'body' => 'Kata sandi disimpan menggunakan hashing satu arah. Peserta yang ingin memperbarui atau menghapus akun maupun riwayat skornya dapat menghubungi administrator laboratorium ITEC Organization secara langsung.',
        ],
    ],
])
