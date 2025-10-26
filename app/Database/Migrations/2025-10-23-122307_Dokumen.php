<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Dokumen extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [ // Menggantikan id_dokumen
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'bagian_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_dokumen' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'tanggal_upload' => [
                'type' => 'DATE', // Ganti jadi DATE saja, karena DATETIME akan diisi created_at
            ],
            'asal_dokumen' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'path_file' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'identifier_1' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'unique'     => true,
            ],
            'created_at' => [ // Menggantikan dokumen_dibuat
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [ // Menggantikan dokumen_diperbarui
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true); // Primary Key
        // Menambahkan Foreign Key (Best Practice)
        $this->forge->addForeignKey('id_user', 'users', 'id', 'CASCADE', 'NO ACTION');
        $this->forge->addForeignKey('bagian_id', 'bagian', 'id', 'CASCADE', 'NO ACTION');
        $this->forge->createTable('dokumen');
    }

    public function down()
    {
        $this->forge->dropTable('dokumen');
    }
}