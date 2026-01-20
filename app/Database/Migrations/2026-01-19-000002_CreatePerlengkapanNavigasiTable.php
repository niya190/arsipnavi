<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePerlengkapanNavigasiTable extends Migration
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
            'nama_perlengkapan' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'kode_barang' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'unique' => true,
            ],
            'tipe_navigasi' => [
                'type' => 'ENUM',
                'constraint' => ['gps', 'kompas', 'peta', 'alat_ukur', 'radar', 'sonar'],
            ],
            'deskripsi' => [
                'type' => 'LONGTEXT',
            ],
            'lokasi_penyimpanan' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'jumlah_total' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'jumlah_tersedia' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'kondisi' => [
                'type' => 'ENUM',
                'constraint' => ['baik', 'cukup', 'rusak_ringan', 'rusak_berat'],
            ],
            'merk' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'nomor_seri' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'tanggal_perolehan' => [
                'type' => 'DATE',
            ],
            'harga_perolehan' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0,
            ],
            'tanggal_kalibrasi_terakhir' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['aktif', 'tidak_aktif', 'perbaikan'],
                'default' => 'aktif',
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'foto_path' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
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
        $this->forge->addKey(['kode_barang']);
        $this->forge->addKey(['tipe_navigasi']);
        $this->forge->addKey(['kondisi']);
        $this->forge->addKey(['status']);

        $this->forge->createTable('perlengkapan_navigasi');
    }

    public function down()
    {
        $this->forge->dropTable('perlengkapan_navigasi');
    }
}
