<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\MataKuliah;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dosen Pengampu Default
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'nomor_induk' => '198501012015041001',
            ]
        );

        // 2. Akun Mahasiswa Default
        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ujang Kusnadi',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );

        // 3. Mata Kuliah Dasar (Modul 3)
        $course1 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF301'],
            [
                'nama_mk' => 'Pengembangan Aplikasi Website',
                'deskripsi' => 'Mata kuliah yang membahas arsitektur aplikasi web modern menggunakan framework Laravel, MVC, Eloquent ORM, dan keamanan web.',
                'sks' => 4,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // 4. Daftarkan Mahasiswa ke Mata Kuliah Pertama (status approved)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
        ]);

        // 5. Tambahkan Materi Contoh
        Material::updateOrCreate(
            ['course_id' => $course1->id, 'minggu_ke' => 1, 'urutan' => 1],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        // TODO 8: Tambahkan minimal 2 mata kuliah lagi dengan semester berbeda, 1 mahasiswa tambahan, 2 tugas, dan contoh data submission

        // Mahasiswa tambahan
        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'siti@celoe.test'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        $mahasiswa3 = User::updateOrCreate(
            ['email' => 'rizky@celoe.test'],
            [
                'name' => 'Rizky Maulana',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210003',
            ]
        );

        // Mata kuliah tambahan
        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF204'],
            [
                'nama_mk' => 'Basis Data Lanjutan',
                'deskripsi' => 'Mata kuliah yang membahas desain database relasional, normalisasi, stored procedure, trigger, dan optimasi query.',
                'sks' => 3,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF402'],
            [
                'nama_mk' => 'Kecerdasan Buatan',
                'deskripsi' => 'Mempelajari algoritma machine learning, deep learning, natural language processing, dan penerapan AI dalam industri.',
                'sks' => 2,
                'semester' => 'Genap 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // Daftarkan mahasiswa ke mata kuliah tambahan
        $course2->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'approved'],
            $mahasiswa3->id => ['status' => 'pending'],
        ]);

        $course3->students()->syncWithoutDetaching([
            $mahasiswa2->id => ['status' => 'approved'],
            $mahasiswa3->id => ['status' => 'approved'],
        ]);

        // Tugas pada mata kuliah pertama
        $assignment1 = Assignment::updateOrCreate(
            ['course_id' => $course1->id, 'judul' => 'Tugas 1 — Routing & Controller'],
            [
                'deskripsi' => 'Buatlah sebuah aplikasi Laravel sederhana yang mendemonstrasikan penggunaan routing, controller, dan middleware. Jelaskan alur request dari URL hingga response dikembalikan ke browser.',
                'deadline' => now()->addDays(14),
            ]
        );

        $assignment2 = Assignment::updateOrCreate(
            ['course_id' => $course1->id, 'judul' => 'Tugas 2 — Eloquent ORM & Relasi'],
            [
                'deskripsi' => 'Implementasikan model Eloquent dengan relasi hasMany, belongsTo, dan belongsToMany. Buat seeder untuk data dummy dan tampilkan dalam view Blade.',
                'deadline' => now()->addDays(21),
            ]
        );

        // Tugas pada mata kuliah kedua
        $assignment3 = Assignment::updateOrCreate(
            ['course_id' => $course2->id, 'judul' => 'Tugas 1 — Normalisasi Database'],
            [
                'deskripsi' => 'Lakukan analisis normalisasi (1NF, 2NF, 3NF, BCNF) terhadap studi kasus yang diberikan. Gambarkan ERD final dan tuliskan SQL DDL-nya.',
                'deadline' => now()->addDays(10),
            ]
        );

        $assignment4 = Assignment::updateOrCreate(
            ['course_id' => $course3->id, 'judul' => 'Tugas 1 — Klasifikasi dengan Decision Tree'],
            [
                'deskripsi' => 'Implementasikan algoritma Decision Tree menggunakan Python scikit-learn untuk mengklasifikasi dataset Iris. Analisis akurasi dan confusion matrix.',
                'deadline' => now()->addDays(28),
            ]
        );

        // Contoh submission (sudah dinilai & belum dinilai)
        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Routing di Laravel berfungsi untuk memetakan URL ke controller yang sesuai. Middleware digunakan sebagai filter request sebelum mencapai controller. Berikut adalah implementasi lengkap dengan contoh kode dan penjelasan alur request-response cycle di Laravel 12.',
                'submitted_at' => now()->subDays(2),
                'nilai' => 88,
                'catatan_dosen' => 'Jawaban sangat baik dan terstruktur. Penjelasan alur request sangat detail.',
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban' => 'Laravel menggunakan file routes/web.php untuk mendefinisikan route. Controller dibuat dengan perintah artisan make:controller. Middleware dapat diterapkan pada route menggunakan method middleware().',
                'submitted_at' => now()->subDays(1),
                'nilai' => null,
                'catatan_dosen' => null,
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment3->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Normalisasi database adalah proses mengorganisasi atribut dan relasi untuk meminimalkan redundansi data. 1NF memastikan setiap kolom bersifat atomik. 2NF menghilangkan ketergantungan parsial. 3NF menghilangkan ketergantungan transitif. BCNF memperketat aturan 3NF.',
                'submitted_at' => now()->subDays(3),
                'nilai' => 75,
                'catatan_dosen' => 'Bagus, tapi ERD perlu diperbaiki pada relasi many-to-many.',
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment4->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban' => 'Decision Tree adalah algoritma supervised learning yang membagi data berdasarkan fitur terbaik menggunakan information gain atau Gini index. Implementasi menggunakan scikit-learn dengan dataset Iris menghasilkan akurasi 95% pada test set.',
                'submitted_at' => now()->subHours(5),
                'nilai' => null,
                'catatan_dosen' => null,
            ]
        );
    }
}
