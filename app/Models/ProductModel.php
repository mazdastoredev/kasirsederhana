<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'sku', 'description', 'price', 'stock', 'category_id'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'name' => 'required|min_length[3]|max_length[100]',
        'price' => 'required|decimal|greater_than[0]',
        'stock' => 'required|integer|greater_than_equal_to[0]',
        'sku' => 'permit_empty|max_length[50]|is_unique[products.sku,id,{id}]'
    ];

    protected $validationMessages   = [
        'name' => [
            'required' => 'Nama produk harus diisi',
            'min_length' => 'Nama produk minimal 3 karakter',
            'max_length' => 'Nama produk maksimal 100 karakter'
        ],
        'price' => [
            'required' => 'Harga harus diisi',
            'decimal' => 'Harga harus berupa angka',
            'greater_than' => 'Harga harus lebih dari 0'
        ],
        'stock' => [
            'required' => 'Stok harus diisi',
            'integer' => 'Stok harus berupa angka bulat',
            'greater_than_equal_to' => 'Stok tidak boleh kurang dari 0'
        ],
        'sku' => [
            'is_unique' => 'SKU sudah digunakan'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['generateSKU'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Get products with category information
     */
    public function getProductsWithCategory()
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'products.category_id = categories.id', 'left')
            ->orderBy('products.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get product by ID with category
     */
    public function getProductWithCategory($id)
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'products.category_id = categories.id', 'left')
            ->where('products.id', $id)
            ->first();
    }

    /**
     * Generate SKU automatically
     */
    protected function generateSKU(array $data)
    {
        if (empty($data['data']['sku'])) {
            // Generate SKU based on name and timestamp
            $name = $data['data']['name'];
            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 3));
            $timestamp = date('ymd');
            $random = rand(100, 999);

            $sku = $prefix . $timestamp . $random;

            // Check if SKU exists, if yes, regenerate
            while ($this->where('sku', $sku)->first()) {
                $random = rand(100, 999);
                $sku = $prefix . $timestamp . $random;
            }

            $data['data']['sku'] = $sku;
        }

        return $data;
    }

    /**
     * Get low stock products
     */
    public function getLowStockProducts($threshold = 10)
    {
        return $this->where('stock <', $threshold)
            ->orderBy('stock', 'ASC')
            ->findAll();
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory($categoryId)
    {
        return $this->where('category_id', $categoryId)
            ->orderBy('name', 'ASC')
            ->findAll();
    }
}
