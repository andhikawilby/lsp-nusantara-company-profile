<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAsesiCertificatesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                 => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'nama'               => ['type' => 'VARCHAR', 'constraint' => 150],
            'no_blanko'          => ['type' => 'VARCHAR', 'constraint' => 50],
            'no_sertifikat'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'scheme_id'          => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'skema_sertifikat'   => ['type' => 'VARCHAR', 'constraint' => 200],
            'tanggal_sertifikat' => ['type' => 'DATE'],
            'tanggal_berakhir'   => ['type' => 'DATE'],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('no_blanko');
        $this->forge->addUniqueKey('no_sertifikat');
        $this->forge->addKey('nama');
        $this->forge->addKey('tanggal_berakhir');
        $this->forge->addForeignKey('scheme_id', 'schemes', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('asesi_certificates');
    }

    public function down()
    {
        $this->forge->dropTable('asesi_certificates');
    }
}
