<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInformationFlowsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'step'        => ['type' => 'INT', 'constraint' => 3],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'description' => ['type' => 'TEXT'],
            'icon'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'is_active'   => ['type' => 'BOOLEAN', 'default' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('step');
        $this->forge->createTable('information_flows');
    }

    public function down()
    {
        $this->forge->dropTable('information_flows');
    }
}
