<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama' => 'Admin Sistem',
                'email' => 'admin@example.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'admin',
                'status' => 'aktif',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama' => 'Pegawai Arsip',
                'email' => 'pegawai@example.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'pegawai',
                'status' => 'aktif',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
