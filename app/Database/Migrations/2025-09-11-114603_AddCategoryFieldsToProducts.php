<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateProducts extends Migration
{
    public function up()
    {
        // Add new columns to products table
        $fields = [
            'category_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'sku' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ]
        ];

        $this->forge->addColumn('products', $fields);

        // Add index for category_id
        $this->forge->addKey('category_id');
        $this->forge->processIndexes('products');

        // Note: Foreign key akan ditambahkan setelah table categories ada
        // Bisa juga dijalankan manual jika diperlukan
    }

    public function down()
    {
        // Drop foreign key first if exists
        $this->db->disableForeignKeyChecks();

        // Drop columns
        $this->forge->dropColumn('products', 'category_id');
        $this->forge->dropColumn('products', 'sku');
        $this->forge->dropColumn('products', 'description');

        $this->db->enableForeignKeyChecks();
    }
}
