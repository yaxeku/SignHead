<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class Staff extends Controller
{
    public function dashboard()
    {
        $session = session();
        if ($session->get('role') !== 'staff') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        
        // Get statistics
        $orderCount = $db->table('orders')->countAll();
        $productCount = $db->table('products')->countAll();
        $pendingOrders = $db->table('orders')->where('status', 'Pending')->countAllResults();
        
        // Get recent orders
        $recentOrders = $db->table('orders')
                           ->select('id, order_number, customer_name, total_amount, status, order_date')
                           ->orderBy('created_at', 'DESC')
                           ->limit(5)
                           ->get()
                           ->getResultArray();

        $data = [
            'username' => $session->get('full_name') ?? $session->get('username') ?? 'Staff',
            'orderCount' => $orderCount,
            'productCount' => $productCount,
            'pendingOrders' => $pendingOrders,
            'recentOrders' => $recentOrders
        ];

        return view('staff', $data);
    }

    public function orders()
    {
        $session = session();
        if ($session->get('role') !== 'staff') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        
        // Get all orders
        $orders = $db->table('orders')
                     ->select('id, order_number, customer_name, customer_email, total_amount, status, order_date')
                     ->orderBy('created_at', 'DESC')
                     ->get()
                     ->getResultArray();

        return view('staff_orders', ['orders' => $orders]);
    }

    public function products()
    {
        $session = session();
        if ($session->get('role') !== 'staff') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        
        // Get all products
        $products = $db->table('products')
                       ->select('id, name, description, price, stock, category, status')
                       ->orderBy('name', 'ASC')
                       ->get()
                       ->getResultArray();

        return view('staff_products', ['products' => $products]);
    }

    public function notifications()
    {
        $session = session();
        if ($session->get('role') !== 'staff') {
            return redirect()->to('/login');
        }

        return view('staff_notifications');
    }

    public function profile()
    {
        $session = session();
        if ($session->get('role') !== 'staff') {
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

    // Get order details
    public function getOrder($id)
    {
        $session = session();
        if ($session->get('role') !== 'staff') {
            return $this->response->setJSON(['error' => 'Unauthorized']);
        }

        $db = \Config\Database::connect();
        $order = $db->table('orders')
                    ->where('id', $id)
                    ->get()
                    ->getRowArray();

        if ($order) {
            return $this->response->setJSON($order);
        } else {
            return $this->response->setJSON(['error' => 'Order not found']);
        }
    }

    // Update order status
    public function updateOrderStatus()
    {
        $session = session();
        if ($session->get('role') !== 'staff') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $orderId = $this->request->getPost('order_id');
        $status = $this->request->getPost('status');

        if (!$orderId || !$status) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid data']);
        }

        $db = \Config\Database::connect();
        $result = $db->table('orders')
                     ->where('id', $orderId)
                     ->update(['status' => $status]);

        if ($result) {
            return $this->response->setJSON(['success' => true, 'message' => 'Order status updated successfully']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update order status']);
        }
    }

    // Delete order
    public function deleteOrder()
    {
        $session = session();
        if ($session->get('role') !== 'staff') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $orderId = $this->request->getPost('order_id');

        if (!$orderId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid order ID']);
        }

        $db = \Config\Database::connect();
        $result = $db->table('orders')
                     ->where('id', $orderId)
                     ->delete();

        if ($result) {
            return $this->response->setJSON(['success' => true, 'message' => 'Order deleted successfully']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete order']);
        }
    }
}
