<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class QuotesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'       => 'Michael Brown',
                'email'      => 'michael@company.com',
                'phone'      => '09456789012',
                'product'    => 'Custom Tarpaulin Banner',
                'quantity'   => 10,
                'message'    => 'Need tarpaulin banners for our company event next month. Size: 3x6 feet',
                'status'     => 'Pending',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Sarah Williams',
                'email'      => 'sarah@school.edu',
                'phone'      => '09567890123',
                'product'    => 'Medals and Trophies',
                'quantity'   => 50,
                'message'    => 'Requesting quote for school sports day awards. Need 20 gold, 15 silver, 15 bronze medals.',
                'status'     => 'Responded',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Robert Garcia',
                'email'      => 'robert@startup.com',
                'phone'      => '09678901234',
                'product'    => 'Business Cards',
                'quantity'   => 1000,
                'message'    => 'Looking for premium business cards with embossed logo',
                'status'     => 'Converted',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Emily Davis',
                'email'      => 'emily@events.com',
                'phone'      => '09789012345',
                'product'    => 'Custom T-Shirts',
                'quantity'   => 200,
                'message'    => 'Need t-shirts for team building event. Various sizes.',
                'status'     => 'Pending',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert data
        $this->db->table('quotes')->insertBatch($data);
    }
}
