<?php

namespace App\Controllers;

class Home extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index(): string
    {
        return view('welcome_message');
    }

    public function dashboard()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        // Get actual counts from database
        $userCount = $this->db->table('users')->countAll();
        $productCount = $this->db->table('products')->countAll();
        $orderCount = $this->db->table('orders')->countAll();

        $data = [
            'username' => $session->get('full_name') ?? $session->get('username') ?? 'Admin',
            'userCount' => $userCount,
            'productCount' => $productCount,
            'orderCount' => $orderCount,
        ];
        return view('dashboard', $data);
    }

    public function manageUsers()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        // Get all users from database
        $users = $this->db->table('users')
                          ->select('id, username as name, email, role, status')
                          ->get()
                          ->getResultArray();

        return view('ManageUser', ['users' => $users]);
    }

    public function manageProducts()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        return view('ManageProduct');
    }

    public function manageOrders()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        // Get all orders from database
        $orders = $this->db->table('orders')
                           ->select('id, order_number, customer_name, customer_email, 
                                    total_amount, status, order_date, created_at')
                           ->orderBy('created_at', 'DESC')
                           ->get()
                           ->getResultArray();

        // Get transactions with order details
        $transactions = $this->db->table('transactions')
                                 ->select('transactions.*, orders.order_number, orders.customer_name')
                                 ->join('orders', 'orders.id = transactions.order_id', 'left')
                                 ->orderBy('transactions.created_at', 'DESC')
                                 ->get()
                                 ->getResultArray();

        return view('ManageOrders', [
            'orders' => $orders,
            'transactions' => $transactions
        ]);
    }

    public function report()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        return view('report');
    }

    public function profile()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        return view('profile');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }

    // Get user data by ID (for AJAX)
    public function getUser($id)
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $user = $this->db->table('users')
                         ->select('id, username, email, full_name, role, status')
                         ->where('id', $id)
                         ->get()
                         ->getRowArray();

        if (!$user) {
            return $this->response->setJSON(['error' => 'User not found'])->setStatusCode(404);
        }

        return $this->response->setJSON($user);
    }

    // Update user data
    public function updateUser()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $id = $this->request->getPost('id');
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('full_name'),
            'role' => $this->request->getPost('role'),
            'status' => $this->request->getPost('status'),
        ];

        // Update password only if provided
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $updated = $this->db->table('users')
                            ->where('id', $id)
                            ->update($data);

        if ($updated) {
            return $this->response->setJSON(['success' => true, 'message' => 'User updated successfully']);
        } else {
            return $this->response->setJSON(['error' => 'Failed to update user'])->setStatusCode(500);
        }
    }

    // Get order data by ID (for AJAX)
    public function getOrder($id)
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $order = $this->db->table('orders')
                          ->select('id, order_number, customer_name, customer_email, customer_phone,
                                   total_amount, status, order_date, notes')
                          ->where('id', $id)
                          ->get()
                          ->getRowArray();

        if (!$order) {
            return $this->response->setJSON(['error' => 'Order not found'])->setStatusCode(404);
        }

        // Get order items
        $orderItems = $this->db->table('order_items')
                               ->select('order_items.*, products.name as product_name')
                               ->join('products', 'products.id = order_items.product_id', 'left')
                               ->where('order_items.order_id', $id)
                               ->get()
                               ->getResultArray();

        $order['items'] = $orderItems;

        return $this->response->setJSON($order);
    }

    // Update order status
    public function updateOrderStatus()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $updated = $this->db->table('orders')
                            ->where('id', $id)
                            ->update(['status' => $status]);

        if ($updated) {
            return $this->response->setJSON(['success' => true, 'message' => 'Order status updated successfully']);
        } else {
            return $this->response->setJSON(['error' => 'Failed to update order status'])->setStatusCode(500);
        }
    }

    // Get transaction by ID
    public function getTransaction($id)
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $transaction = $this->db->table('transactions')
                                ->select('transactions.*, orders.order_number, orders.customer_name')
                                ->join('orders', 'orders.id = transactions.order_id', 'left')
                                ->where('transactions.id', $id)
                                ->get()
                                ->getRowArray();

        if (!$transaction) {
            return $this->response->setJSON(['error' => 'Transaction not found'])->setStatusCode(404);
        }

        return $this->response->setJSON($transaction);
    }

    // Add new transaction
    public function addTransaction()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $orderId = $this->request->getPost('order_id');
        $amount = $this->request->getPost('amount');
        $paymentMethod = $this->request->getPost('payment_method');
        $paymentDate = $this->request->getPost('payment_date');
        $status = $this->request->getPost('status');

        // Validation
        if (!$orderId || !$amount || !$paymentMethod || !$paymentDate) {
            return $this->response->setJSON(['error' => 'All fields are required'])->setStatusCode(400);
        }

        $data = [
            'order_id' => $orderId,
            'amount' => $amount,
            'payment_method' => $paymentMethod,
            'payment_date' => $paymentDate,
            'status' => $status ?? 'Pending',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $inserted = $this->db->table('transactions')->insert($data);

        if ($inserted) {
            return $this->response->setJSON(['success' => true, 'message' => 'Transaction added successfully']);
        } else {
            return $this->response->setJSON(['error' => 'Failed to add transaction'])->setStatusCode(500);
        }
    }

    // Update transaction
    public function updateTransaction()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $id = $this->request->getPost('id');
        $amount = $this->request->getPost('amount');
        $paymentMethod = $this->request->getPost('payment_method');
        $paymentDate = $this->request->getPost('payment_date');
        $status = $this->request->getPost('status');

        if (!$id) {
            return $this->response->setJSON(['error' => 'Transaction ID is required'])->setStatusCode(400);
        }

        $data = [
            'amount' => $amount,
            'payment_method' => $paymentMethod,
            'payment_date' => $paymentDate,
            'status' => $status
        ];

        $updated = $this->db->table('transactions')
                            ->where('id', $id)
                            ->update($data);

        if ($updated) {
            return $this->response->setJSON(['success' => true, 'message' => 'Transaction updated successfully']);
        } else {
            return $this->response->setJSON(['error' => 'Failed to update transaction'])->setStatusCode(500);
        }
    }

    // Delete transaction
    public function deleteTransaction()
    {
        $session = session();
        if ($session->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON(['error' => 'Transaction ID is required'])->setStatusCode(400);
        }

        $deleted = $this->db->table('transactions')
                            ->where('id', $id)
                            ->delete();

        if ($deleted) {
            return $this->response->setJSON(['success' => true, 'message' => 'Transaction deleted successfully']);
        } else {
            return $this->response->setJSON(['error' => 'Failed to delete transaction'])->setStatusCode(500);
        }
    }
}
