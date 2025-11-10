<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seed Users
        $this->call('UsersSeeder');
        
        // Seed Products
        $this->call('ProductsSeeder');
        
        // Seed Orders
        $this->call('OrdersSeeder');
        
        // Seed Quotes
        $this->call('QuotesSeeder');
        
        // Seed Transactions
        $this->call('TransactionsSeeder');
    }
}
