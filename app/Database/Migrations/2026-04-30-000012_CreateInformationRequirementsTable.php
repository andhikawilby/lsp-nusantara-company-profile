<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInformationRequirementsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'category'   => [
                'type'       => 'ENUM',
                'constraint' => ['Dokumen Utama', 'Dokumen Pendukung'],
                'default'    => 'Dokumen Utama',
            ],
            'item'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'is_active'  => ['type' => 'BOOLEAN', 'default' => true],
            'sort_order' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['category', 'sort_order']);
        $this->forge->createTable('information_requirements');
    }

    public function down()
    {
        $this->forge->dropTable('information_requirements');
    }
}
