<?php
$profile = [
    'name' => 'Dwi Misbachul Munir',
    'title' => 'Fullstack Web Developer',
    'tagline' => 'Membangun aplikasi web yang rapi, fungsional, dan mudah digunakan.',
    'summary' => 'Mahasiswa Informatika yang berpengalaman membuat aplikasi web dari sisi frontend sampai backend. Terbiasa memakai PHP, Laravel, JavaScript, React, Node.js, MySQL, dan membangun produk untuk kebutuhan bisnis nyata.',
    'email' => 'qor768@gmail.com',
    'phone' => '+62 895 3840 46096',
    'location' => 'Tambak, Banyumas, Jawa Tengah',
    'image' => 'assets/profile.webp',
];

$identity = [
    'Nama Lengkap' => 'Dwi Misbachul Munir',
    'Program Studi' => 'Informatika',
    'Kampus' => 'Universitas Mercu Buana Yogyakarta',
    'Domisili' => 'Banyumas, Jawa Tengah',
    'Profesi' => 'Fullstack Web Developer',
    'Bahasa' => 'Indonesia, English',
];

$educations = [
    [
        'school' => 'Universitas Mercu Buana Yogyakarta',
        'major' => 'Informatika - Employee Class',
        'year' => '2023 - Sekarang',
        'focus' => 'Mempelajari dasar pemrograman, basis data, algoritma, jaringan komputer, dan pengembangan aplikasi web.',
    ],
    [
        'school' => 'QODR Yogyakarta',
        'major' => 'Web Developer',
        'year' => '2019 - 2022',
        'focus' => 'Belajar membangun website dan aplikasi dari tahap perencanaan, frontend, backend, sampai deployment.',
    ],
    [
        'school' => 'SMK Negeri 1 Gombong',
        'major' => 'Computer Engineering and Networking',
        'year' => '2016 - 2019',
        'focus' => 'Memahami dasar komputer, jaringan, troubleshooting, dan administrasi sistem.',
    ],
];

$experiences = [
    [
        'company' => 'PT Murni Development Indonesia',
        'role' => 'Frontend Developer',
        'period' => '2024 - Sekarang',
        'description' => 'Mengembangkan aplikasi digital signage untuk klien perbankan dan kesehatan, membuat modul frontend reusable, serta berkontribusi pada interface Cash Deposit Machine menggunakan Next.js, TypeScript, dan Tailwind CSS.',
    ],
    [
        'company' => 'PT Teknologi Pelanggan Bahagia',
        'role' => 'Fullstack Developer - Woowa CRM',
        'period' => '2022 - 2024',
        'description' => 'Mengembangkan fitur baru dan memperbaiki bug pada produk Chrome extension Woowa CRM dengan stack Bootstrap, ReactJS, Node.js, Express.js, Sequelize, MySQL, Redis, dan MongoDB.',
    ],
    [
        'company' => 'Hilotech - Karya Anak Indonesia',
        'role' => 'Frontend Developer',
        'period' => 'Agustus - Desember 2022',
        'description' => 'Mendesain dan membangun interface aplikasi data sekolah Muhammadiyah untuk berbagai jenjang pendidikan menggunakan React.js, TypeScript, dan integrasi API.',
    ],
    [
        'company' => 'Saudi Telecom Company',
        'role' => 'Backend Developer',
        'period' => 'Februari - Juli 2021',
        'description' => 'Membuat otomasi konfigurasi router dan server untuk kebutuhan internal karyawan STC menggunakan CodeIgniter dan MySQL.',
    ],
];

$organizations = [
    [
        'name' => 'Komunitas Developer QODR',
        'role' => 'Mentor dan Web Developer',
        'period' => '2020 - 2022',
        'description' => 'Berbagi pengetahuan pengembangan web, membantu junior developer, dan berdiskusi langsung dengan klien untuk merencanakan aplikasi.',
    ],
    [
        'name' => 'Tim Pengembangan CRM',
        'role' => 'Anggota Tim Produk',
        'period' => '2022 - 2024',
        'description' => 'Berkolaborasi dalam tim untuk merancang, mengembangkan, dan menjaga kualitas aplikasi CRM berbasis web.',
    ],
];

$skills = ['PHP', 'Laravel', 'JavaScript', 'React.js', 'Next.js', 'TypeScript', 'Node.js', 'Express.js', 'MySQL', 'Redis', 'MongoDB', 'Tailwind CSS'];

$pages = [
    'index.php' => 'Beranda',
    'pendidikan.php' => 'Pendidikan',
    'pekerjaan.php' => 'Pekerjaan',
    'organisasi.php' => 'Organisasi',
    'kontak.php' => 'Kontak',
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
