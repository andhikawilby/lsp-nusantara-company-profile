<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTuksTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 30],
            'type'       => ['type' => 'ENUM', 'constraint' => ['Mandiri', 'Sewaktu', 'Tetap'], 'default' => 'Mandiri'],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'address'    => ['type' => 'TEXT'],
            'city'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'is_active'  => ['type' => 'BOOLEAN', 'default' => true],
            'sort_order' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('city');
        $this->forge->addKey('type');
        $this->forge->createTable('tuks');
    }

    public function down()
    {
        $this->forge->dropTable('tuks');
    }
}
