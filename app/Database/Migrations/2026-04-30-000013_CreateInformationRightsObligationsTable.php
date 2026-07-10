<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInformationRightsObligationsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'type'       => [
                'type'       => 'ENUM',
                'constraint' => ['rights', 'obligations'],
            ],
            'item'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'is_active'  => ['type' => 'BOOLEAN', 'default' => true],
            'sort_order' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['type', 'sort_order']);
        $this->forge->createTable('information_rights_obligations');
    }

    public function down()
    {
        $this->forge->dropTable('information_rights_obligations');
    }
}
