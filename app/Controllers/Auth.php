<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginPost()
    {
        $session = session();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validate input
        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'Username and password are required');
        }

        // Query database for user
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        $user = $builder->where('username', $username)
                        ->where('status', 'Active')
                        ->get()
                        ->getRowArray();

        // Verify user exists and password is correct
        if ($user && password_verify($password, $user['password'])) {
            $session->set([
                'isLoggedIn' => true,
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'email'      => $user['email'],
                'role'       => $user['role'],
                'full_name'  => $user['full_name'] ?? $user['username']
            ]);

            // Redirect based on role
            if ($user['role'] === 'admin') {
                return redirect()->to('/dashboard');
            } elseif ($user['role'] === 'staff') {
                return redirect()->to('/staff');
            } elseif ($user['role'] === 'customer') {
                return redirect()->to('/customer/dashboard');
            }
        }

        return redirect()->back()->with('error', 'Invalid username or password');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }

    public function register()
    {
        return view('register');
    }

    public function registerPost()
    {
        $db = \Config\Database::connect();
        $session = session();

        // Get form data
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');
        $fullName = $this->request->getPost('full_name') ?? $username;

        // Validate input
        if (empty($username) || empty($email) || empty($password)) {
            return redirect()->back()->with('error', 'All fields are required');
        }

        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match');
        }

        if (strlen($password) < 6) {
            return redirect()->back()->with('error', 'Password must be at least 6 characters');
        }

        // Check if username already exists
        $existingUser = $db->table('users')
                           ->where('username', $username)
                           ->get()
                           ->getRowArray();

        if ($existingUser) {
            return redirect()->back()->with('error', 'Username already exists');
        }

        // Check if email already exists
        $existingEmail = $db->table('users')
                            ->where('email', $email)
                            ->get()
                            ->getRowArray();

        if ($existingEmail) {
            return redirect()->back()->with('error', 'Email already registered');
        }

        // Insert new user
        $data = [
            'username'   => $username,
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'full_name'  => $fullName,
            'role'       => 'customer', // Default role
            'status'     => 'Active',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $inserted = $db->table('users')->insert($data);

        if ($inserted) {
            $session->setFlashdata('success', 'Registration successful! Please login.');
            return redirect()->to('/login');
        } else {
            return redirect()->back()->with('error', 'Registration failed. Please try again.');
        }
    }

    public function forgotPassword()
    {
        return view('forgot_password');
    }

    public function verifyIdentity()
    {
        $db = \Config\Database::connect();
        $session = session();

        // Get form data
        $email = $this->request->getPost('email');
        $username = $this->request->getPost('username');
        $fullName = $this->request->getPost('full_name');
        $phone = $this->request->getPost('phone');

        // Count how many fields were provided
        $providedFields = 0;
        $conditions = [];

        if (!empty($email)) {
            $providedFields++;
            $conditions['email'] = $email;
        }
        if (!empty($username)) {
            $providedFields++;
            $conditions['username'] = $username;
        }
        if (!empty($fullName)) {
            $providedFields++;
            $conditions['full_name'] = $fullName;
        }
        if (!empty($phone)) {
            $providedFields++;
            $conditions['phone'] = $phone;
        }

        // Check if at least 2 fields were provided
        if ($providedFields < 2) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Please provide at least 2 details to verify your identity');
        }

        // Query database with all provided conditions
        $builder = $db->table('users');
        
        // Add OR conditions for flexible matching
        $builder->groupStart();
        $first = true;
        foreach ($conditions as $field => $value) {
            if ($first) {
                $builder->where($field, $value);
                $first = false;
            } else {
                $builder->orWhere($field, $value);
            }
        }
        $builder->groupEnd();
        
        $users = $builder->get()->getResultArray();

        // Check if we found any matching users
        if (empty($users)) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'No account found with the provided information');
        }

        // Find user that matches at least 2 fields
        $matchedUser = null;
        $maxMatches = 0;

        foreach ($users as $user) {
            $matches = 0;
            
            if (!empty($email) && $user['email'] === $email) $matches++;
            if (!empty($username) && $user['username'] === $username) $matches++;
            if (!empty($fullName) && strtolower($user['full_name']) === strtolower($fullName)) $matches++;
            if (!empty($phone) && $user['phone'] === $phone) $matches++;

            if ($matches >= 2 && $matches > $maxMatches) {
                $maxMatches = $matches;
                $matchedUser = $user;
            }
        }

        if ($matchedUser === null || $maxMatches < 2) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'At least 2 of your details must match our records. Please check and try again.');
        }

        // Identity verified - store in session and redirect to reset page
        $session->set([
            'reset_user_id' => $matchedUser['id'],
            'reset_username' => $matchedUser['username'],
            'reset_email' => $matchedUser['email'],
            'reset_verified' => true,
            'reset_time' => time()
        ]);

        return redirect()->to('/forgot-password/reset');
    }

    public function resetPassword()
    {
        $session = session();

        // Check if user has verified their identity
        if (!$session->has('reset_verified') || !$session->get('reset_verified')) {
            return redirect()->to('/forgot-password')
                           ->with('error', 'Please verify your identity first');
        }

        // Check if reset session is still valid (15 minutes)
        $resetTime = $session->get('reset_time');
        if (time() - $resetTime > 900) { // 15 minutes = 900 seconds
            $session->remove(['reset_user_id', 'reset_username', 'reset_email', 'reset_verified', 'reset_time']);
            return redirect()->to('/forgot-password')
                           ->with('error', 'Session expired. Please verify your identity again.');
        }

        // Display reset password form
        $data = [
            'user_id' => $session->get('reset_user_id'),
            'username' => $session->get('reset_username'),
            'email' => $session->get('reset_email')
        ];

        return view('reset_password', $data);
    }

    public function resetPasswordPost()
    {
        $session = session();
        $db = \Config\Database::connect();

        // Check if user has verified their identity
        if (!$session->has('reset_verified') || !$session->get('reset_verified')) {
            return redirect()->to('/forgot-password')
                           ->with('error', 'Please verify your identity first');
        }

        // Check if reset session is still valid
        $resetTime = $session->get('reset_time');
        if (time() - $resetTime > 900) {
            $session->remove(['reset_user_id', 'reset_username', 'reset_email', 'reset_verified', 'reset_time']);
            return redirect()->to('/forgot-password')
                           ->with('error', 'Session expired. Please verify your identity again.');
        }

        // Get form data
        $userId = $this->request->getPost('user_id');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        // Validate
        if (empty($newPassword) || empty($confirmPassword)) {
            return redirect()->back()->with('error', 'All fields are required');
        }

        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match');
        }

        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Password must be at least 6 characters');
        }

        // Verify user ID matches session
        if ($userId != $session->get('reset_user_id')) {
            return redirect()->to('/forgot-password')
                           ->with('error', 'Invalid request');
        }

        // Update password
        $data = [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $updated = $db->table('users')
                     ->where('id', $userId)
                     ->update($data);

        if ($updated) {
            // Clear reset session
            $session->remove(['reset_user_id', 'reset_username', 'reset_email', 'reset_verified', 'reset_time']);
            
            // Redirect to login with success message
            return redirect()->to('/login')
                           ->with('success', 'Password reset successful! You can now login with your new password.');
        } else {
            return redirect()->back()->with('error', 'Failed to reset password. Please try again.');
        }
    }
}
