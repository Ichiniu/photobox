<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'key'   => 'app_name',
                'value' => 'Chzan Photobox',
            ],
            [
                'key'   => 'countdown_duration',
                'value' => '5',
            ],
            [
                'key'   => 'total_photos_per_session',
                'value' => '4',
            ],
            [
                'key'   => 'printer_enabled',
                'value' => 'false',
            ],
            [
                'key'   => 'camera_device_index',
                'value' => '0',
            ],
        ];

        // Gunakan insertBatch agar lebih efisien
        $this->db->table('settings')->insertBatch($data);
    }
}
