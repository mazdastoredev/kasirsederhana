<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategoryProductSeeder extends Seeder
{
    public function run()
    {
        // Seed Categories
        $categories = [
            [
                'name' => 'Makanan',
                'description' => 'Kategori untuk produk makanan dan cemilan',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Minuman',
                'description' => 'Kategori untuk berbagai jenis minuman',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Alat Tulis',
                'description' => 'Kategori untuk perlengkapan alat tulis kantor',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Elektronik',
                'description' => 'Kategori untuk perangkat elektronik',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Kesehatan',
                'description' => 'Kategori untuk produk kesehatan dan obat-obatan',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('categories')->insertBatch($categories);

        // Get inserted category IDs
        $categoryIds = $this->db->table('categories')->select('id, name')->get()->getResultArray();
        $categoryMap = [];
        foreach ($categoryIds as $cat) {
            $categoryMap[$cat['name']] = $cat['id'];
        }

        // Seed Products
        $products = [
            // Makanan
            [
                'name' => 'Nasi Goreng Spesial',
                'sku' => 'NGS' . date('ymd') . '001',
                'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar',
                'price' => 15000,
                'stock' => 25,
                'category_id' => $categoryMap['Makanan'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Mie Ayam Bakso',
                'sku' => 'MAB' . date('ymd') . '002',
                'description' => 'Mie ayam dengan bakso sapi dan pangsit goreng',
                'price' => 12000,
                'stock' => 30,
                'category_id' => $categoryMap['Makanan'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Gado-Gado Jakarta',
                'sku' => 'GGJ' . date('ymd') . '003',
                'description' => 'Gado-gado dengan bumbu kacang khas Jakarta',
                'price' => 10000,
                'stock' => 20,
                'category_id' => $categoryMap['Makanan'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Keripik Singkong',
                'sku' => 'KRS' . date('ymd') . '004',
                'description' => 'Keripik singkong renyah dengan berbagai rasa',
                'price' => 8000,
                'stock' => 50,
                'category_id' => $categoryMap['Makanan'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Minuman
            [
                'name' => 'Es Teh Manis',
                'sku' => 'ETM' . date('ymd') . '005',
                'description' => 'Es teh manis segar dengan gula aren',
                'price' => 3000,
                'stock' => 100,
                'category_id' => $categoryMap['Minuman'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Kopi Hitam Premium',
                'sku' => 'KHP' . date('ymd') . '006',
                'description' => 'Kopi hitam arabika premium dari pegunungan',
                'price' => 5000,
                'stock' => 75,
                'category_id' => $categoryMap['Minuman'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Jus Jeruk Segar',
                'sku' => 'JJS' . date('ymd') . '007',
                'description' => 'Jus jeruk segar tanpa pengawet',
                'price' => 8000,
                'stock' => 40,
                'category_id' => $categoryMap['Minuman'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Air Mineral 600ml',
                'sku' => 'AMN' . date('ymd') . '008',
                'description' => 'Air mineral kemasan botol 600ml',
                'price' => 2000,
                'stock' => 200,
                'category_id' => $categoryMap['Minuman'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Alat Tulis
            [
                'name' => 'Pulpen Pilot G2',
                'sku' => 'PPG' . date('ymd') . '009',
                'description' => 'Pulpen gel pilot G2 warna hitam',
                'price' => 15000,
                'stock' => 60,
                'category_id' => $categoryMap['Alat Tulis'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Buku Tulis 38 Lembar',
                'sku' => 'BTL' . date('ymd') . '010',
                'description' => 'Buku tulis bergaris 38 lembar kertas HVS',
                'price' => 5000,
                'stock' => 80,
                'category_id' => $categoryMap['Alat Tulis'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Penghapus Faber Castell',
                'sku' => 'PFC' . date('ymd') . '011',
                'description' => 'Penghapus putih Faber Castell',
                'price' => 3000,
                'stock' => 45,
                'category_id' => $categoryMap['Alat Tulis'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Elektronik
            [
                'name' => 'Kabel USB Type-C',
                'sku' => 'KUT' . date('ymd') . '012',
                'description' => 'Kabel USB Type-C 1 meter untuk fast charging',
                'price' => 25000,
                'stock' => 35,
                'category_id' => $categoryMap['Elektronik'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Power Bank 10000mAh',
                'sku' => 'PBK' . date('ymd') . '013',
                'description' => 'Power bank kapasitas 10000mAh dengan dual USB',
                'price' => 150000,
                'stock' => 15,
                'category_id' => $categoryMap['Elektronik'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Earphone Bluetooth',
                'sku' => 'EBT' . date('ymd') . '014',
                'description' => 'Earphone wireless bluetooth dengan case charging',
                'price' => 85000,
                'stock' => 8,
                'category_id' => $categoryMap['Elektronik'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Kesehatan
            [
                'name' => 'Masker KN95',
                'sku' => 'MKN' . date('ymd') . '015',
                'description' => 'Masker KN95 perlindungan maksimal (box 50pcs)',
                'price' => 45000,
                'stock' => 25,
                'category_id' => $categoryMap['Kesehatan'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Hand Sanitizer 100ml',
                'sku' => 'HSN' . date('ymd') . '016',
                'description' => 'Hand sanitizer antiseptik alkohol 70%',
                'price' => 12000,
                'stock' => 90,
                'category_id' => $categoryMap['Kesehatan'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Vitamin C 1000mg',
                'sku' => 'VTC' . date('ymd') . '017',
                'description' => 'Vitamin C 1000mg untuk daya tahan tubuh (30 tablet)',
                'price' => 35000,
                'stock' => 40,
                'category_id' => $categoryMap['Kesehatan'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Produk tanpa kategori
            [
                'name' => 'Produk Sample Tanpa Kategori',
                'sku' => 'PST' . date('ymd') . '018',
                'description' => 'Produk contoh yang tidak memiliki kategori',
                'price' => 10000,
                'stock' => 5,
                'category_id' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('products')->insertBatch($products);

        echo "Seeder berhasil! Menambahkan:\n";
        echo "- " . count($categories) . " kategori\n";
        echo "- " . count($products) . " produk\n";
    }
}
