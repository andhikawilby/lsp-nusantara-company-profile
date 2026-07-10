<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSchemeUnitsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'scheme_id'  => ['type' => 'BIGINT', 'unsigned' => true],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'sort_order' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('scheme_id');
        $this->forge->addForeignKey('scheme_id', 'schemes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('scheme_units');
    }

    public function down()
    {
        $this->forge->dropTable('scheme_units');
    }
}
