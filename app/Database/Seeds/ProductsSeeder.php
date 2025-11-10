<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'        => 'Gold Trophy',
                'category'    => 'Trophy',
                'description' => 'Premium gold trophy for excellence and achievement',
                'price'       => 49.99,
                'stock'       => 15,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Silver Medal',
                'category'    => 'Medal',
                'description' => 'Elegant silver medal for second place',
                'price'       => 29.99,
                'stock'       => 25,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Bronze Medal',
                'category'    => 'Medal',
                'description' => 'Classic bronze medal for third place',
                'price'       => 24.99,
                'stock'       => 30,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Wooden Plaque',
                'category'    => 'Plaque',
                'description' => 'Classic wooden plaque for achievements',
                'price'       => 39.99,
                'stock'       => 10,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Glass Plaque',
                'category'    => 'Plaque',
                'description' => 'Modern glass plaque with laser engraving',
                'price'       => 59.99,
                'stock'       => 8,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Certificate Frame',
                'category'    => 'Certificate',
                'description' => 'Premium certificate frame with custom printing',
                'price'       => 19.99,
                'stock'       => 50,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Custom Tarpaulin',
                'category'    => 'Banner',
                'description' => 'Weather-resistant tarpaulin for outdoor signage',
                'price'       => 15.99,
                'stock'       => 100,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Business Cards (500pcs)',
                'category'    => 'Printing',
                'description' => 'Professional business cards with full color printing',
                'price'       => 25.00,
                'stock'       => 200,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Custom T-Shirt',
                'category'    => 'Garments',
                'description' => 'Quality cotton t-shirt with custom print',
                'price'       => 12.99,
                'stock'       => 150,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Custom Mug',
                'category'    => 'Merchandise',
                'description' => 'Ceramic mug with personalized design',
                'price'       => 8.99,
                'stock'       => 75,
                'image'       => null,
                'status'      => 'Active',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert data
        $this->db->table('products')->insertBatch($data);
    }
}
