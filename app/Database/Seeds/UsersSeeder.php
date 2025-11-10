<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username'   => 'admin',
                'email'      => 'admin@signhead.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'full_name'  => 'Admin User',
                'role'       => 'admin',
                'status'     => 'Active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'staff',
                'email'      => 'staff@signhead.com',
                'password'   => password_hash('staff123', PASSWORD_DEFAULT),
                'full_name'  => 'Staff User',
                'role'       => 'staff',
                'status'     => 'Active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'customer',
                'email'      => 'customer@signhead.com',
                'password'   => password_hash('customer123', PASSWORD_DEFAULT),
                'full_name'  => 'Customer User',
                'role'       => 'customer',
                'status'     => 'Active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'john_doe',
                'email'      => 'john@example.com',
                'password'   => password_hash('password123', PASSWORD_DEFAULT),
                'full_name'  => 'John Doe',
                'role'       => 'customer',
                'status'     => 'Active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'jane_smith',
                'email'      => 'jane@example.com',
                'password'   => password_hash('password123', PASSWORD_DEFAULT),
                'full_name'  => 'Jane Smith',
                'role'       => 'customer',
                'status'     => 'Active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert data
        $this->db->table('users')->insertBatch($data);
    }
}
