<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNewsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'slug'            => ['type' => 'VARCHAR', 'constraint' => 200],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'category'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'date_iso'        => ['type' => 'DATE'],
            'date_label'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'author'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'reading'         => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'excerpt'         => ['type' => 'TEXT'],
            'image'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'body'            => ['type' => 'LONGTEXT'],
            'meta_title'      => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'meta_description'=> ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'is_published'    => ['type' => 'BOOLEAN', 'default' => true],
            'view_count'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('category');
        $this->forge->addKey(['is_published', 'date_iso']);
        $this->forge->createTable('news');
    }

    public function down()
    {
        $this->forge->dropTable('news');
    }
}
