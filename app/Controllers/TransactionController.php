<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;

class TransactionController extends BaseController
{
    protected $productModel;
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
        helper('form');
    }

    // Form transaksi
    public function index()
    {
        $data['products'] = $this->productModel->findAll();
        // Inisialisasi keranjang di session
        if (!session()->has('cart')) {
            session()->set('cart', []);
        }
        $data['cart'] = session('cart');
        return view('transactions/index', $data);
    }

    // Tambah ke keranjang
    public function addToCart($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) return redirect()->back();

        $cart = session('cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += 1;
        } else {
            $cart[$id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => 1
            ];
        }

        session()->set('cart', $cart);
        return redirect()->back();
    }

    // Hapus dari keranjang
    public function removeFromCart($id)
    {
        $cart = session('cart') ?? [];
        if (isset($cart[$id])) {
            unset($cart[$id]);
        }
        session()->set('cart', $cart);
        return redirect()->back();
    }

    // Simpan transaksi
    public function checkout()
    {
        $cart = session('cart') ?? [];
        if (empty($cart)) return redirect()->back();

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Simpan transaksi
        $transactionId = $this->transactionModel->insert([
            'total' => $total
        ], true);

        // Simpan detail transaksi
        foreach ($cart as $item) {
            $this->transactionDetailModel->insert([
                'transaction_id' => $transactionId,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity']
            ]);

            // Kurangi stok produk
            $product = $this->productModel->find($item['id']);
            $this->productModel->update($item['id'], [
                'stock' => $product['stock'] - $item['quantity']
            ]);
        }

        // Hapus keranjang
        session()->remove('cart');

        return redirect()->to('/transactions')->with('success', 'Transaksi berhasil!');
    }
}
