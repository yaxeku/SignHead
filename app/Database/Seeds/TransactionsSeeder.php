<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TransactionsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'reference_id'   => 'TXN-2024-001',
                'order_id'       => 1,
                'customer_name'  => 'John Doe',
                'amount'         => 149.97,
                'paid_amount'    => 149.97,
                'balance'        => 0.00,
                'payment_method' => 'Cash',
                'payment_date'   => '2024-01-15',
                'status'         => 'Paid',
                'notes'          => 'Full payment received',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'reference_id'   => 'TXN-2024-002',
                'order_id'       => 2,
                'customer_name'  => 'Jane Smith',
                'amount'         => 79.98,
                'paid_amount'    => 40.00,
                'balance'        => 39.98,
                'payment_method' => 'Bank Transfer',
                'payment_date'   => '2024-01-20',
                'status'         => 'Partial',
                'notes'          => 'Partial payment, balance due on delivery',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'reference_id'   => 'TXN-2024-003',
                'order_id'       => 3,
                'customer_name'  => 'Alice Johnson',
                'amount'         => 199.95,
                'paid_amount'    => 0.00,
                'balance'        => 199.95,
                'payment_method' => 'Cash',
                'payment_date'   => null,
                'status'         => 'Pending',
                'notes'          => 'Payment pending',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert data
        $this->db->table('transactions')->insertBatch($data);
    }
}
