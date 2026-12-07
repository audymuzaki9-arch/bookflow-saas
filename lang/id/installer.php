<?php

/*
|--------------------------------------------------------------------------
| Bahasa Installer
|--------------------------------------------------------------------------
| Teks yang tampil pada wizard web installer.
*/

return [
    'title' => 'Web Installer',
    'brand' => 'BookFlow SaaS',
    'welcome' => 'Selamat datang di wizard instalasi. Ikuti langkah di bawah ini agar aplikasi Anda berjalan dalam beberapa menit.',
    'step' => 'Langkah :current dari :total',
    'steps' => [
        'requirements' => 'Kebutuhan Server',
        'environment' => 'Environment & Database',
        'account' => 'Akun Administrator',
        'complete' => 'Selesai',
    ],

    'requirements' => [
        'heading' => 'Kebutuhan Server',
        'description' => 'Kami telah memeriksa server Anda terhadap kebutuhan di bawah ini. Semua berwarna hijau berarti Anda siap melanjutkan.',
        'php_section' => 'Versi & Ekstensi PHP',
        'permissions_section' => 'Izin File',
        'php_version_label' => 'Versi PHP',
        'current' => 'Saat ini: :value',
        'path' => 'Lokasi: :value',
        'passed' => 'Semua kebutuhan terpenuhi! Anda bisa melanjutkan ke langkah berikutnya.',
        'failed' => 'Beberapa kebutuhan belum terpenuhi. Silakan minta penyedia hosting Anda mengaktifkan item yang hilang, lalu muat ulang halaman ini.',
        'storage_directory' => 'Direktori storage',
        'framework_cache' => 'Direktori cache framework',
        'framework_sessions' => 'Direktori sesi framework',
        'framework_views' => 'Direktori view hasil kompilasi',
        'application_logs' => 'Direktori log aplikasi',
        'bootstrap_cache' => 'Direktori cache bootstrap',
        'environment_file' => 'File .env (dapat ditulis)',
        'refresh' => 'Periksa ulang kebutuhan',
        'next' => 'Lanjut ke Pengaturan Environment',
    ],

    'environment' => [
        'heading' => 'Environment & Database',
        'description' => 'Masukkan detail aplikasi dan kredensial database MySQL Anda. Kami menguji koneksinya sebelum menyimpan apa pun.',
        'application_section' => 'Aplikasi',
        'database_section' => 'Database MySQL',
        'app_name' => 'Nama Aplikasi',
        'app_name_hint' => 'Tampil di seluruh platform, mis. "BookFlow SaaS".',
        'app_url' => 'URL Aplikasi',
        'app_url_hint' => 'URL lengkap yang dipakai pengunjung untuk membuka aplikasi, mis. https://domainanda.com.',
        'db_host' => 'Host Database',
        'db_port' => 'Port Database',
        'db_database' => 'Nama Database',
        'db_database_hint' => 'Database dibuat otomatis jika belum ada.',
        'db_username' => 'Username Database',
        'db_password' => 'Kata Sandi Database',
        'db_password_hint' => 'Biarkan kosong jika user database tidak memakai kata sandi.',
        'database_name_rule' => 'Nama database hanya boleh berisi huruf, angka, dan garis bawah.',
        'connection_failed' => 'Kami tidak bisa terhubung ke database: :reason',
        'database_creation_failed' => 'Database tidak bisa dibuat otomatis: :reason',
        'env_not_writable' => 'File .env tidak dapat ditulis. Atur izinnya menjadi 775 (atau 644) lalu coba lagi.',
        'submit' => 'Uji Koneksi & Simpan',
        'previous' => 'Kembali ke Kebutuhan Server',
    ],

    'account' => [
        'heading' => 'Akun Administrator',
        'description' => 'Database berhasil dikonfigurasi. Sekarang buat akun Super Admin pertama yang akan mengelola platform.',
        'name' => 'Nama Lengkap',
        'email' => 'Alamat Email',
        'email_hint' => 'Email ini akan Anda gunakan untuk masuk ke panel admin.',
        'password' => 'Kata Sandi',
        'password_confirmation' => 'Konfirmasi Kata Sandi',
        'installing_note' => 'Saat dikirim, kami menjalankan migrasi database, mengisi data awal, dan membuat akun Anda. Proses ini dapat berlangsung beberapa detik.',
        'installation_failed' => 'Instalasi tidak dapat diselesaikan: :reason',
        'marker_not_writable' => 'Direktori storage tidak dapat ditulis, sehingga installer tidak bisa mengunci dirinya.',
        'submit' => 'Instal BookFlow SaaS',
        'previous' => 'Kembali ke Environment',
    ],

    'complete' => [
        'heading' => 'Instalasi Selesai!',
        'description' => 'Selamat, salinan BookFlow SaaS Anda sudah terpasang dan siap digunakan.',
        'details' => 'Installer kini terkunci. Demi keamanan, jangan pernah menghapus file penanda storage/installed di server produksi.',
        'admin_hint' => 'Masuk dengan email Super Admin :email saat panel admin sudah siap.',
        'visit_site' => 'Buka Halaman Utama',
        'admin_login' => 'Ke Panel Admin',
        'docs_hint' => 'Baca dokumentasi bawaan untuk pengaturan cron job dan konfigurasi payment gateway.',
    ],

    'footer' => 'BookFlow SaaS — Platform Janji Temu & Booking',
    'not_installed_redirect' => 'Aplikasi sudah terpasang sebelumnya.',
];
