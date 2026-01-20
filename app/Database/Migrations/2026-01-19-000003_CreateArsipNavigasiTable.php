<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateArsipNavigasiTable extends Migration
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
            'nama_file' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'file_path' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'tipe_dokumen' => [
                'type' => 'ENUM',
                'constraint' => ['nota_dinas', 'laporan', 'manual', 'panduan', 'memo'],
            ],
            'deskripsi' => [
                'type' => 'LONGTEXT',
            ],
            'tanggal_dokumen' => [
                'type' => 'DATE',
            ],
            'tahun_dokumen' => [
                'type' => 'INT',
                'constraint' => 4,
            ],
            'kategori' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'tag' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'penulis' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'ukuran_file' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'format_file' => [
                'type' => 'VARCHAR',
                'constraint' => '10',
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['aktif', 'arsip', 'revisi'],
                'default' => 'aktif',
            ],
            'akses_level' => [
                'type' => 'ENUM',
                'constraint' => ['publik', 'internal', 'rahasia'],
                'default' => 'internal',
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
        $this->forge->addKey(['tipe_dokumen']);
        $this->forge->addKey(['kategori']);
        $this->forge->addKey(['tahun_dokumen']);
        $this->forge->addKey(['status']);
        $this->forge->addKey(['tanggal_dokumen']);

        $this->forge->createTable('arsip_navigasi');
    }

    public function down()
    {
        $this->forge->dropTable('arsip_navigasi');
    }
}
