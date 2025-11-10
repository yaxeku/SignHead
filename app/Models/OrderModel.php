<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'total_amount',
        'status',
        'order_date',
        'notes'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'order_number'   => 'required|is_unique[orders.order_number,id,{id}]',
        'customer_name'  => 'required|max_length[100]',
        'customer_email' => 'valid_email',
        'total_amount'   => 'required|decimal',
        'status'         => 'in_list[Pending,Processing,Completed,Cancelled]'
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getOrdersWithItems()
    {
        return $this->select('orders.*, GROUP_CONCAT(order_items.product_name) as products')
                    ->join('order_items', 'order_items.order_id = orders.id', 'left')
                    ->groupBy('orders.id')
                    ->findAll();
    }
}
