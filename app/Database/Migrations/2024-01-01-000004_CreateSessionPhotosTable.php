<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSessionPhotosTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'session_id'  => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'slot_number' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'image_path'  => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('session_id', 'photo_sessions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('session_photos');
    }

    public function down(): void
    {
        $this->forge->dropTable('session_photos', true);
    }
}
