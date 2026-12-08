<?php

/*
|--------------------------------------------------------------------------
| Bahasa Halaman Booking Publik
|--------------------------------------------------------------------------
| Teks untuk halaman white-label yang dipakai pelanggan memesan layanan
| sebuah bisnis.
*/

return [
    'brand' => [
        'tagline' => 'Buat janji temu dalam beberapa klik',
        'powered' => 'Booking online',
    ],

    'services' => [
        'title' => 'Buat Janji Temu',
        'subtitle' => 'Pilih layanan untuk melihat jam yang tersedia.',
        'duration' => 'Durasi',
        'duration_value' => ':mins mnt',
        'price' => 'Harga',
        'from' => 'mulai',
        'book' => 'Pesan sekarang',
        'staff' => 'Staf',
        'with_staff' => 'dengan :name',
        'any_staff' => 'Staf mana pun yang tersedia',
        'empty' => 'Belum ada layanan yang bisa dipesan. Silakan kembali lagi nanti.',
    ],

    'slots' => [
        'back' => 'Semua layanan',
        'step_services' => 'Layanan',
        'step_time' => 'Waktu',
        'step_details' => 'Data Anda',
        'choose_day' => 'Pilih hari',
        'choose_staff' => 'Pilih staf',
        'any_staff' => 'Staf mana pun yang tersedia',
        'choose_time' => 'Jam tersedia pada :date',
        'continue' => 'Lanjut',
        'no_slots' => 'Tidak ada jam kosong pada hari ini. Silakan pilih hari lain.',
        'selected_slot' => 'Waktu Terpilih',
        'duration_note' => 'Durasi :mins mnt',
        'price_note' => 'Harga :price',
    ],

    'details' => [
        'heading' => 'Data Anda',
        'name' => 'Nama Lengkap',
        'email' => 'Alamat Email',
        'phone' => 'Nomor Telepon',
        'notes' => 'Catatan (opsional)',
        'submit' => 'Konfirmasi Booking',
        'consent' => 'Anda akan menerima konfirmasi beserta kode booking Anda.',
    ],

    'confirmation' => [
        'title' => 'Booking Diterima!',
        'subtitle' => 'Permintaan janji temu Anda telah dikirim ke :business.',
        'reference' => 'Kode Booking',
        'status_pending' => 'Bisnis akan segera mengonfirmasi janji temu Anda.',
        'service' => 'Layanan',
        'staff' => 'Staf',
        'when' => 'Waktu',
        'customer' => 'Dipesan untuk',
        'price' => 'Harga',
        'notes' => 'Catatan',
        'add_to_calendar' => 'Tambah ke Kalender',
        'back' => 'Kembali ke Halaman Booking',
    ],

    'errors' => [
        'slot_taken' => 'Maaf, jam tersebut baru saja diambil orang lain. Silakan pilih slot lain.',
        'quota_reached' => 'Booking online sementara tidak tersedia. Silakan coba lagi nanti.',
    ],
];
