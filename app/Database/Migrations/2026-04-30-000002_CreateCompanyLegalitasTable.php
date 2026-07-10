<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCompanyLegalitasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'company_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'label'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'value'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'issuer'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'sort_order' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('company_id', 'companies', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('company_legalitas');
    }

    public function down()
    {
        $this->forge->dropTable('company_legalitas');
    }
}
