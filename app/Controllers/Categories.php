<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class Categories extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    /**
     * Display categories list
     */
    public function index()
    {
        $data = [
            'title' => 'Daftar Kategori',
            'categories' => $this->categoryModel->getCategoriesWithProductCount()
        ];

        return view('categories/index', $data);
    }

    /**
     * Show create category form
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Kategori',
            'validation' => \Config\Services::validation()
        ];

        return view('categories/create', $data);
    }

    /**
     * Store new category
     */
    public function store()
    {
        // Check if request is AJAX
        if ($this->request->isAJAX()) {
            // Validate input
            if (!$this->validate($this->categoryModel->getValidationRules())) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $this->validator->getErrors()
                ]);
            }

            $data = [
                'name' => $this->request->getPost('name'),
                'description' => $this->request->getPost('description')
            ];

            if ($this->categoryModel->insert($data)) {
                $newCategory = $this->categoryModel->find($this->categoryModel->getInsertID());
                return $this->response->setJSON([
                    'status' => true,
                    'message' => 'Kategori berhasil ditambahkan',
                    'data' => $newCategory
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Gagal menambahkan kategori',
                    'errors' => $this->categoryModel->errors()
                ]);
            }
        }

        // Regular form submission
        if (!$this->validate($this->categoryModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ];

        if ($this->categoryModel->insert($data)) {
            return redirect()->to('/categories')->with('success', 'Kategori berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan kategori');
        }
    }

    /**
     * Show edit category form
     */
    public function edit($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Kategori',
            'category' => $category,
            'validation' => \Config\Services::validation()
        ];

        return view('categories/edit', $data);
    }

    /**
     * Update category
     */
    public function update($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Kategori tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan');
        }

        // Validate input
        if (!$this->validate($this->categoryModel->getValidationRules())) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $this->validator->getErrors()
                ]);
            }
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ];

        if ($this->categoryModel->update($id, $data)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => true,
                    'message' => 'Kategori berhasil diupdate'
                ]);
            }
            return redirect()->to('/categories')->with('success', 'Kategori berhasil diupdate');
        } else {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Gagal mengupdate kategori'
                ]);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate kategori');
        }
    }

    /**
     * Delete category
     */
    public function delete($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Kategori tidak ditemukan'
                ]);
            }
            return redirect()->back()->with('error', 'Kategori tidak ditemukan');
        }

        if ($this->categoryModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => true,
                    'message' => 'Kategori berhasil dihapus'
                ]);
            }
            return redirect()->to('/categories')->with('success', 'Kategori berhasil dihapus');
        } else {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Gagal menghapus kategori'
                ]);
            }
            return redirect()->back()->with('error', 'Gagal menghapus kategori');
        }
    }

    /**
     * Get categories for AJAX request (for select options)
     */
    public function getCategories()
    {
        if ($this->request->isAJAX()) {
            $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();
            return $this->response->setJSON([
                'status' => true,
                'data' => $categories
            ]);
        }

        return $this->response->setStatusCode(404);
    }
}
