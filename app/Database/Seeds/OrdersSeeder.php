<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OrdersSeeder extends Seeder
{
    public function run()
    {
        // Insert Orders
        $orders = [
            [
                'order_number'    => 'ORD-2024-001',
                'customer_name'   => 'John Doe',
                'customer_email'  => 'john@example.com',
                'customer_phone'  => '09123456789',
                'total_amount'    => 149.97,
                'status'          => 'Completed',
                'order_date'      => '2024-01-15',
                'notes'           => 'Rush order for corporate event',
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'order_number'    => 'ORD-2024-002',
                'customer_name'   => 'Jane Smith',
                'customer_email'  => 'jane@example.com',
                'customer_phone'  => '09234567890',
                'total_amount'    => 79.98,
                'status'          => 'Processing',
                'order_date'      => '2024-01-20',
                'notes'           => 'Standard delivery',
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'order_number'    => 'ORD-2024-003',
                'customer_name'   => 'Alice Johnson',
                'customer_email'  => 'alice@example.com',
                'customer_phone'  => '09345678901',
                'total_amount'    => 199.95,
                'status'          => 'Pending',
                'order_date'      => '2024-01-25',
                'notes'           => null,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('orders')->insertBatch($orders);

        // Insert Order Items
        $orderItems = [
            // Order 1 items
            [
                'order_id'     => 1,
                'product_id'   => 1,
                'product_name' => 'Gold Trophy',
                'quantity'     => 2,
                'price'        => 49.99,
                'subtotal'     => 99.98,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'order_id'     => 1,
                'product_id'   => 2,
                'product_name' => 'Silver Medal',
                'quantity'     => 1,
                'price'        => 29.99,
                'subtotal'     => 29.99,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'order_id'     => 1,
                'product_id'   => 6,
                'product_name' => 'Certificate Frame',
                'quantity'     => 1,
                'price'        => 19.99,
                'subtotal'     => 19.99,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            // Order 2 items
            [
                'order_id'     => 2,
                'product_id'   => 4,
                'product_name' => 'Wooden Plaque',
                'quantity'     => 2,
                'price'        => 39.99,
                'subtotal'     => 79.98,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            // Order 3 items
            [
                'order_id'     => 3,
                'product_id'   => 5,
                'product_name' => 'Glass Plaque',
                'quantity'     => 2,
                'price'        => 59.99,
                'subtotal'     => 119.98,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'order_id'     => 3,
                'product_id'   => 9,
                'product_name' => 'Custom T-Shirt',
                'quantity'     => 5,
                'price'        => 12.99,
                'subtotal'     => 64.95,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'order_id'     => 3,
                'product_id'   => 7,
                'product_name' => 'Custom Tarpaulin',
                'quantity'     => 1,
                'price'        => 15.99,
                'subtotal'     => 15.99,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('order_items')->insertBatch($orderItems);
    }
}
