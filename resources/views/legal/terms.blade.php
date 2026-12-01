@include('legal.document', [
    'pageTitle' => 'Ketentuan Layanan',
    'subtitle' => 'Ketentuan Penggunaan Platform ITEC CyberLab',
    'updatedAt' => '1 Desember 2026',
    'contactNote' => 'Apabila Anda menemukan kendala teknis pada lingkungan lab, bug di luar skenario tantangan, atau membutuhkan klarifikasi aturan kompetisi, hubungi administrator laboratorium ITEC Organization.',
    'relatedLabel' => 'Baca Kebijakan Privasi',
    'relatedRoute' => route('legal.privacy'),
    'sections' => [
        [
            'id' => 'ruang-lingkup-lab',
            'heading' => 'Ruang Lingkup Penggunaan Lab',
            'body' => 'Seluruh tantangan dan lingkungan target di dalam ITEC CyberLab disediakan semata-mata untuk tujuan edukasi keamanan siber dan latihan kompetisi yang sah. Pengujian kerentanan hanya diizinkan pada endpoint lab yang disediakan secara resmi di platform ini.',
        ],
        [
            'id' => 'batasan-etika-peserta',
            'heading' => 'Batasan dan Etika Peserta',
            'body' => 'Peserta dilarang keras melakukan serangan penolakan layanan, pemindaian agresif di luar cakupan lab, perusakan infrastruktur server, atau membagikan jawaban flag selama sesi turnamen berlangsung. Pelanggaran terhadap aturan ini dapat mengakibatkan diskualifikasi dan pencabutan akses akun.',
        ],
        [
            'id' => 'integritas-akun-skor',
            'heading' => 'Integritas Akun dan Papan Skor',
            'body' => 'Setiap peserta hanya diperbolehkan menggunakan satu akun pribadi selama kompetisi berlangsung. Administrator berhak meninjau, mereset, atau menyesuaikan catatan skor apabila ditemukan indikasi kecurangan atau gangguan teknis.',
        ],
        [
            'id' => 'perubahan-ketentuan',
            'heading' => 'Perubahan Ketentuan',
            'body' => 'ITEC Organization dapat memperbarui ketentuan layanan ini sewaktu-waktu sesuai kebutuhan operasional pembelajaran dan penyelenggaraan kompetisi.',
        ],
    ],
])
