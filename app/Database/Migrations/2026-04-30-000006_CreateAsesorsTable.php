<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAsesorsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'registration' => ['type' => 'VARCHAR', 'constraint' => 50],
            'address'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'    => ['type' => 'BOOLEAN', 'default' => true],
            'sort_order'   => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('registration');
        $this->forge->addKey('name');
        $this->forge->createTable('asesors');
    }

    public function down()
    {
        $this->forge->dropTable('asesors');
    }
}
