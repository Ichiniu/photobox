<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePhotoSessionsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                  => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'frame_id'            => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'current_take_number' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'status'              => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'active',
            ],
            'final_image_path'    => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'created_at'          => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_at'          => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('frame_id', 'frames', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('photo_sessions');
    }

    public function down(): void
    {
        $this->forge->dropTable('photo_sessions', true);
    }
}
