<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddForeignKeyProductsCategories extends Migration
{
    public function up()
    {
        // Add foreign key constraint
        $this->db->query('ALTER TABLE products ADD CONSTRAINT fk_products_category_id FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        // Drop foreign key constraint
        $this->db->query('ALTER TABLE products DROP FOREIGN KEY fk_products_category_id');
    }
}
