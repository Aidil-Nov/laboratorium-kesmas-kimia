<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'slug' => 'admin_sistem',
                'name' => 'Admin Sistem',
                'description' => 'Mengelola seluruh fitur, akun pengguna, master data, registrasi FPPS/sampel, jadwal sampling, penugasan analis, dan seluruh laporan.',
            ],
            [
                'slug' => 'analis',
                'name' => 'Analis Laboratorium Kimia',
                'description' => 'Mengisi tanggal analisis, raw data/rumus atau nilai akhir langsung, mengirim hasil ke Penyelia, serta memperbaiki hasil saat diminta uji ulang.',
            ],
            [
                'slug' => 'penyelia',
                'name' => 'Penyelia',
                'description' => 'Memverifikasi hasil uji dari Analis (Tahap 1). Dapat menyetujui atau mengembalikan ke Analis dengan catatan revisi wajib.',
            ],
            [
                'slug' => 'manajer_teknis',
                'name' => 'Manajer Teknis',
                'description' => 'Memvalidasi teknis hasil uji setelah Penyelia (Tahap 2). Dapat menyetujui ke Kasi Kesmas atau mengembalikan untuk revisi.',
            ],
            [
                'slug' => 'manajer_mutu',
                'name' => 'Manajer Mutu',
                'description' => 'Akses baca saja terhadap seluruh hasil uji, riwayat revisi/re-test, audit trail, serta laporan MS/TMS dan rekapitulasi, tanpa ikut alur verifikasi/pengesahan LHU.',
            ],
            [
                'slug' => 'kasi_kesmas',
                'name' => 'Kasi Kesmas / Kepala Lab',
                'description' => 'Melakukan verifikasi/pengesahan akhir LHU (Tahap 3) sehingga LHU siap dicetak PDF, atau mengembalikan jika ada koreksi.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}