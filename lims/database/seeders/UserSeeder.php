<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = Role::all()->keyBy('slug');

        $users = [
            [
                'role_id' => $roles->get('admin_sistem')->id,
                'name' => 'Administrator Sistem',
                'username' => 'admin',
                'email' => 'admin@labkesmas-prov.go.id',
                'nip' => '197501012000031001',
                'position_title' => 'Administrator Sistem',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $roles->get('analis')->id,
                'name' => 'Analis Kimia Utama',
                'username' => 'analis01',
                'email' => 'analis01@labkesmas-prov.go.id',
                'nip' => '198002022005012002',
                'position_title' => 'Analis Laboratorium Kimia',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $roles->get('analis')->id,
                'name' => 'Analis Kimia Muda',
                'username' => 'analis02',
                'email' => 'analis02@labkesmas-prov.go.id',
                'nip' => '198503032010022003',
                'position_title' => 'Analis Laboratorium Kimia',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $roles->get('penyelia')->id,
                'name' => 'Penyelia Laboratorium',
                'username' => 'penyelia01',
                'email' => 'penyelia01@labkesmas-prov.go.id',
                'nip' => '197804042003031004',
                'position_title' => 'Penyelia Laboratorium Kimia',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $roles->get('manajer_teknis')->id,
                'name' => 'Manajer Teknis Lab',
                'username' => 'manajer_teknis01',
                'email' => 'manajer.teknis@labkesmas-prov.go.id',
                'nip' => '197505052000041005',
                'position_title' => 'Manajer Teknis Laboratorium',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $roles->get('kasi_kesmas')->id,
                'name' => 'Kasi Kesmas / Kepala Lab',
                'username' => 'kasi01',
                'email' => 'kasi@labkesmas-prov.go.id',
                'nip' => '197206061995051006',
                'position_title' => 'Kepala Seksi Laboratorium Kesmas',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
            [
                'role_id' => $roles->get('manajer_mutu')->id,
                'name' => 'Manajer Mutu',
                'username' => 'manajer_mutu01',
                'email' => 'mutu@labkesmas-prov.go.id',
                'nip' => '197907072005061007',
                'position_title' => 'Manajer Mutu Laboratorium',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}