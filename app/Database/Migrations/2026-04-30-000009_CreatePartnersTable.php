<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePartnersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'subtitle'   => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'logo'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'category'   => [
                'type'       => 'ENUM',
                'constraint' => ['pemerintah', 'bumn', 'kementerian', 'swasta', 'asosiasi', 'pendidikan', 'tuk_internal'],
                'null'       => true,
            ],
            'website'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'  => ['type' => 'BOOLEAN', 'default' => true],
            'sort_order' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('category');
        $this->forge->addKey(['is_active', 'sort_order']);
        $this->forge->createTable('partners');
    }

    public function down()
    {
        $this->forge->dropTable('partners');
    }
}
