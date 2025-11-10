<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class Customer extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function dashboard()
    {
        $session = session();
        if ($session->get('role') !== 'customer') {
            return redirect()->to('/login');
        }

        // Fetch user's orders from database using their email
        $userEmail = $session->get('email');
        $orders = $this->db->table('orders')
            ->where('customer_email', $userEmail)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        // Pass user info and orders to dashboard view
        $data = [
            'username' => $session->get('full_name') ?? $session->get('username'),
            'email' => $session->get('email'),
            'orders' => $orders
        ];
        return view('customer_dashboard', $data);
    }

    public function landing()
    {
        $session = session();
        if ($session->get('role') === 'customer' && $session->get('isLoggedIn')) {
            return redirect()->to('/customer/dashboard');
        }
        // Show professional landing page for guests
        return view('home_landing');
    }

    public function login()
    {
        $session = session();
        if ($this->request->getMethod() === 'post') {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            if (empty($username) || empty($password)) {
                $data = ['login_error' => 'Username and password are required'];
                return view('customer', $data);
            }

            // Query database for customer user
            $user = $this->db->table('users')
                             ->where('username', $username)
                             ->where('role', 'customer')
                             ->where('status', 'Active')
                             ->get()
                             ->getRowArray();

            // Verify user exists and password is correct
            if ($user && password_verify($password, $user['password'])) {
                $session->set([
                    'isLoggedIn' => true,
                    'user_id'    => $user['id'],
                    'role'       => 'customer',
                    'username'   => $user['username'],
                    'email'      => $user['email'],
                    'full_name'  => $user['full_name'] ?? $user['username']
                ]);
                return redirect()->to('/customer/dashboard');
            } else {
                $data = ['login_error' => 'Invalid username or password'];
                return view('customer', $data);
            }
        }
        // Show login form if GET
        return view('customer');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }

    public function profile()
    {
        $session = session();
        if ($session->get('role') !== 'customer') {
            return redirect()->to('/login');
        }

        // Fetch user data from database
        $userId = $session->get('user_id');
        $user = $this->db->table('users')->where('id', $userId)->get()->getRowArray();

        // Fetch user's orders from database
        $userEmail = $session->get('email');
        $orders = $this->db->table('orders')
            ->where('customer_email', $userEmail)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'user' => $user,
            'orders' => $orders
        ];

        return view('profile', $data);
    }

    public function settings()
    {
        $session = session();
        if ($session->get('role') !== 'customer') {
            return redirect()->to('/login');
        }
        return view('customer_settings');
    }

    public function placeOrder()
    {
        $session = session();
        if ($session->get('role') !== 'customer') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $json = $this->request->getJSON();
        $product = $json->product ?? '';
        $price = $json->price ?? 0;
        $quantity = $json->quantity ?? 1;
        $size = $json->size ?? '';
        $instructions = $json->instructions ?? '';

        if (empty($product) || $price <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid order data']);
        }

        // Generate unique order number
        $orderNumber = 'ORD-' . strtoupper(uniqid());

        // Get customer info from session
        $customerName = $session->get('full_name') ?? $session->get('username');
        $customerEmail = $session->get('email');

        // Calculate total amount
        $totalAmount = floatval($price) * intval($quantity);

        // Create order in database
        $orderData = [
            'order_number' => $orderNumber,
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'customer_phone' => '',
            'total_amount' => $totalAmount,
            'status' => 'Pending',
            'order_date' => date('Y-m-d'),
            'notes' => "Product: $product | Quantity: $quantity | Size: $size" . ($instructions ? " | Instructions: $instructions" : ""),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->db->table('orders')->insert($orderData);
        $orderId = $this->db->insertID();

        // Get the created order
        $order = $this->db->table('orders')->where('id', $orderId)->get()->getRowArray();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Order placed successfully',
            'order' => $order
        ]);
    }
}
