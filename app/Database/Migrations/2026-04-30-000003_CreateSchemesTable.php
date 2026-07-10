<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSchemesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'label'        => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 200],
            'code'         => ['type' => 'VARCHAR', 'constraint' => 50],
            'type'         => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'price'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'schedule'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'method'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'is_featured'  => ['type' => 'BOOLEAN', 'default' => false],
            'is_active'    => ['type' => 'BOOLEAN', 'default' => true],
            'sort_order'   => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->addUniqueKey('code');
        $this->forge->addKey(['is_featured', 'is_active']);
        $this->forge->createTable('schemes');
    }

    public function down()
    {
        $this->forge->dropTable('schemes');
    }
}
