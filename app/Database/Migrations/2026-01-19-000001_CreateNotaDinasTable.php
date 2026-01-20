<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNotaDinasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nomor_nota' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'unique' => true,
            ],
            'tanggal_nota' => [
                'type' => 'DATE',
            ],
            'pengirim' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'tujuan' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'perihal' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'isi_nota' => [
                'type' => 'LONGTEXT',
            ],
            'file_path' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['draft', 'terkirim', 'diterima', 'diproses', 'selesai'],
                'default' => 'draft',
            ],
            'kategori' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'urgensi' => [
                'type' => 'ENUM',
                'constraint' => ['rendah', 'sedang', 'tinggi', 'sangat_tinggi'],
            ],
            'created_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'updated_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', false, false, 'PRIMARY');
        $this->forge->addKey(['nomor_nota']);
        $this->forge->addKey(['status']);
        $this->forge->addKey(['urgensi']);
        $this->forge->addKey(['tanggal_nota']);

        $this->forge->createTable('nota_dinas');
    }

    public function down()
    {
        $this->forge->dropTable('nota_dinas');
    }
}
