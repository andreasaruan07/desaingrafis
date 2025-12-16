<?php
// Knowledge Base Data for Chatbot

$chatbotData = [
    'services' => [
        [
            'name' => 'Desain Logo',
            'keywords' => ['logo', 'logotype', 'brand identity'],
            'price' => 'Mulai Rp 500.000',
            'desc' => 'Desain logo profesional yang unik dan mencerminkan identitas brand Anda. Termasuk 3 opsi desain dan revisi 3x.'
        ],
        [
            'name' => 'Desain Banner/Spanduk',
            'keywords' => ['banner', 'spanduk', 'baliho', 'x-banner'],
            'price' => 'Mulai Rp 150.000',
            'desc' => 'Desain banner menarik untuk promosi offline maupun online. Resolusi tinggi siap cetak.'
        ],
        [
            'name' => 'Desain Media Sosial',
            'keywords' => ['sosmed', 'instagram', 'facebook', 'feed', 'story', 'konten'],
            'price' => 'Mulai Rp 75.000/post',
            'desc' => 'Konten kreatif untuk meningkatkan engagement di media sosial Anda.'
        ],
        [
            'name' => 'Desain Brosur/Flyer',
            'keywords' => ['brosur', 'flyer', 'leaflet', 'pamflet'],
            'price' => 'Mulai Rp 200.000',
            'desc' => 'Media promosi cetak yang efektif untuk menyebarkan informasi bisnis Anda.'
        ],
        [
            'name' => 'Desain Kartu Nama',
            'keywords' => ['kartu nama', 'name card', 'business card'],
            'price' => 'Mulai Rp 100.000',
            'desc' => 'Kartu nama elegan untuk kesan profesional saat networking.'
        ],
        [
            'name' => 'UI/UX Desain Website/App',
            'keywords' => ['ui', 'ux', 'website', 'aplikasi', 'app', 'web'],
            'price' => 'Mulai Rp 1.500.000',
            'desc' => 'Desain antarmuka pengguna yang modern, bersih, dan mudah digunakan.'
        ]
    ],
    'faqs' => [
        [
            'keywords' => ['pembayaran', 'bayar', 'transfer', 'rekening'],
            'answer' => 'Kami menerima pembayaran via Transfer Bank (BCA, Mandiri, BNI) dan E-Wallet (OVO, GoPay, Dana). DP 50% diawal pengerjaan.'
        ],
        [
            'keywords' => ['revisi', 'ubah'],
            'answer' => 'Setiap paket layanan sudah termasuk jatah revisi (biasanya 2-3x minor revisi). Tambahan revisi akan dikenakan biaya tambahan sesuai kerumitan.'
        ],
        [
            'keywords' => ['lama', 'waktu', 'durasi', 'berapa hari'],
            'answer' => 'Waktu pengerjaan bervariasi tergantung jenis desain. Rata-rata 1-3 hari kerja untuk desain grafis standar, dan 5-7 hari untuk UI/UX atau branding lengkap.'
        ],
        [
            'keywords' => ['file', 'format'],
            'answer' => 'Anda akan mendapatkan file master (AI/PSD/EPS) dan file siap pakai (JPG/PNG/PDF) dengan resolusi tinggi.'
        ],
        [
            'keywords' => ['cara pesan', 'order', 'pesan'],
            'answer' => 'Untuk memesan, silakan Daftar/Login di website ini, lalu pilih menu "Custom Order" atau hubungi kami via WhatsApp.'
        ],
        [
            'keywords' => ['wa', 'whatsapp', 'kontak', 'hubungi'],
            'answer' => 'Anda bisa menghubungi kami langsung via WhatsApp di 0812-3456-7890 untuk konsultasi lebih lanjut.'
        ]
    ],
    'general_responses' => [
        'greeting' => [
            'keywords' => ['halo', 'hai', 'hello', 'hi', 'selamat pagi', 'selamat siang', 'selamat malam', 'sore'],
            'answer' => 'Halo! Ada yang bisa saya bantu terkait kebutuhan desain Anda hari ini?'
        ],
        'thanks' => [
            'keywords' => ['makasih', 'terima kasih', 'thank you', 'thanks'],
            'answer' => 'Sama-sama! Semoga sukses selalu. Jika butuh bantuan lain, jangan ragu untuk bertanya lagi.'
        ],
        'bye' => [
            'keywords' => ['dadah', 'bye', 'keluar'],
            'answer' => 'Sampai jumpa! Have a creative day!'
        ],
        'default' => [
            'answer' => 'Maaf, saya kurang mengerti. Coba tanya tentang "harga", "rekomendasi layanan", atau "cara pesan".'
        ]
    ]
];
