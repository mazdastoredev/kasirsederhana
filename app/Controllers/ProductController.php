<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    /**
     * Display products list
     */
    public function index()
    {
        $data = [
            'title' => 'Daftar Produk',
            'products' => $this->productModel->getProductsWithCategory(),
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll()
        ];

        return view('products/index', $data);
    }

    /**
     * Show create product form
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Produk',
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('products/create', $data);
    }

    /**
     * Store new product
     */
    public function store()
    {
        // Validate input
        if (!$this->validate($this->productModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'sku' => $this->request->getPost('sku'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'),
            'category_id' => $this->request->getPost('category_id') ?: null
        ];

        if ($this->productModel->insert($data)) {
            return redirect()->to('/products')->with('success', 'Produk berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan produk');
        }
    }

    /**
     * Show single product
     */
    public function show($id)
    {
        $product = $this->productModel->getProductWithCategory($id);

        if (!$product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Produk - ' . $product['name'],
            'product' => $product
        ];

        return view('products/show', $data);
    }

    /**
     * Show edit product form
     */
    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Produk - ' . $product['name'],
            'product' => $product,
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('products/edit', $data);
    }

    /**
     * Update product
     */
    public function update($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
        }

        // Validate input
        if (!$this->validate($this->productModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'sku' => $this->request->getPost('sku'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'),
            'category_id' => $this->request->getPost('category_id') ?: null
        ];

        if ($this->productModel->update($id, $data)) {
            return redirect()->to('/products')->with('success', 'Produk berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate produk');
        }
    }

    /**
     * Delete product
     */
    public function delete($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        if ($this->productModel->delete($id)) {
            return redirect()->to('/products')->with('success', 'Produk berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus produk');
        }
    }

    /**
     * Get products by category (AJAX)
     */
    public function getByCategory($categoryId = null)
    {
        if ($this->request->isAJAX()) {
            if ($categoryId) {
                $products = $this->productModel->getProductsByCategory($categoryId);
            } else {
                $products = $this->productModel->findAll();
            }

            return $this->response->setJSON([
                'status' => true,
                'data' => $products
            ]);
        }

        return $this->response->setStatusCode(404);
    }

    /**
     * Get low stock products
     */
    public function lowStock()
    {
        $threshold = $this->request->getGet('threshold') ?? 10;
        $products = $this->productModel->getLowStockProducts($threshold);

        $data = [
            'title' => 'Produk Stok Menipis',
            'products' => $products,
            'threshold' => $threshold
        ];

        return view('products/low_stock', $data);
    }

    /**
     * Search products (AJAX)
     */
    public function search()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $query = $this->request->getGet('q');
        $categoryId = $this->request->getGet('category');

        if (empty($query)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Query pencarian tidak boleh kosong'
            ]);
        }

        $builder = $this->productModel->select('products.*, categories.name as category_name')
            ->join('categories', 'products.category_id = categories.id', 'left');

        // Search in name, sku, or description
        $builder->groupStart()
            ->like('products.name', $query)
            ->orLike('products.sku', $query)
            ->orLike('products.description', $query)
            ->groupEnd();

        // Filter by category if provided
        if ($categoryId && $categoryId !== '') {
            $builder->where('products.category_id', $categoryId);
        }

        $products = $builder->orderBy('products.name', 'ASC')->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data' => $products,
            'count' => count($products)
        ]);
    }

    /**
     * Export products to CSV
     */
    public function export()
    {
        $products = $this->productModel->getProductsWithCategory();

        $filename = 'products_' . date('Y-m-d_H-i-s') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');

        $output = fopen('php://output', 'w');

        // CSV Headers
        fputcsv($output, [
            'ID',
            'Nama Produk',
            'SKU',
            'Kategori',
            'Harga',
            'Stok',
            'Nilai Total',
            'Deskripsi',
            'Dibuat',
            'Diupdate'
        ]);

        // CSV Data
        foreach ($products as $product) {
            fputcsv($output, [
                $product['id'],
                $product['name'],
                $product['sku'] ?? '',
                $product['category_name'] ?? 'Tanpa Kategori',
                $product['price'],
                $product['stock'],
                $product['price'] * $product['stock'],
                $product['description'] ?? '',
                $product['created_at'],
                $product['updated_at']
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * Bulk update stock (AJAX)
     */
    public function bulkUpdateStock()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $updates = $this->request->getJSON(true);

        if (empty($updates) || !is_array($updates)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Data update tidak valid'
            ]);
        }

        $successCount = 0;
        $errors = [];

        foreach ($updates as $update) {
            if (!isset($update['id']) || !isset($update['stock'])) {
                $errors[] = 'Data tidak lengkap untuk ID: ' . ($update['id'] ?? 'unknown');
                continue;
            }

            $product = $this->productModel->find($update['id']);
            if (!$product) {
                $errors[] = 'Produk tidak ditemukan dengan ID: ' . $update['id'];
                continue;
            }

            if ($this->productModel->update($update['id'], ['stock' => $update['stock']])) {
                $successCount++;
            } else {
                $errors[] = 'Gagal mengupdate stok untuk produk: ' . $product['name'];
            }
        }

        return $this->response->setJSON([
            'status' => count($errors) === 0,
            'message' => "$successCount produk berhasil diupdate",
            'success_count' => $successCount,
            'errors' => $errors
        ]);
    }
}
