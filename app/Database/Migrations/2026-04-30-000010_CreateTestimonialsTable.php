<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTestimonialsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'role'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'content'     => ['type' => 'TEXT'],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'rating'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 5],
            'is_featured' => ['type' => 'BOOLEAN', 'default' => false],
            'is_active'   => ['type' => 'BOOLEAN', 'default' => true],
            'sort_order'  => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['is_active', 'is_featured']);
        $this->forge->createTable('testimonials');
    }

    public function down()
    {
        $this->forge->dropTable('testimonials');
    }
}
