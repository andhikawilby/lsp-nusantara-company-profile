<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCompaniesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'license_number' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'sk_number'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'type'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'address'        => ['type' => 'TEXT', 'null' => true],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'phone_primary'  => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'phone_secondary'=> ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'sectors'        => ['type' => 'JSON', 'null' => true],
            'tagline'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'hero_title'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'hero_subtitle'  => ['type' => 'TEXT', 'null' => true],
            'established'    => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'visi'           => ['type' => 'TEXT', 'null' => true],
            'misi'           => ['type' => 'JSON', 'null' => true],
            'images'         => ['type' => 'JSON', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('license_number');
        $this->forge->createTable('companies');
    }

    public function down()
    {
        $this->forge->dropTable('companies');
    }
}
