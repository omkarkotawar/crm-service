<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function login()
    {
        $session = session();

        // Already logged in -> role dashboard
        if ($session->get('logged_in') === true) {
            return $this->redirectByRole((string) $session->get('role'));
        }

        // POST: attempt login
        if ($this->request->getMethod(true) === 'POST') {
            $email    = strtolower(trim((string) $this->request->getPost('email')));
            $password = (string) $this->request->getPost('password');

            // Basic validation
            if ($email === '' || $password === '') {
                return redirect()->back()->withInput()->with('error', 'Email and password are required.');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return redirect()->back()->withInput()->with('error', 'Please enter a valid email address.');
            }

            try {
                $users = new UserModel();
                $user  = $users->where('email', $email)->where('is_active', 1)->first();
            } catch (\Throwable $e) {
                // DB/model error
                return redirect()->back()->withInput()->with('error', 'Login failed due to a server error. Please try again.');
            }

            if (!$user) {
                return redirect()->back()->withInput()->with('error', 'Invalid credentials.');
            }

            if (!password_verify($password, (string) $user['password_hash'])) {
                return redirect()->back()->withInput()->with('error', 'Invalid credentials.');
            }

            // Success
            $session->regenerate(true);
            $session->set([
                'logged_in' => true,
                'user_id'   => (int) $user['id'],
                'name'      => (string) $user['name'],
                'email'     => (string) $user['email'],
                'role'      => (string) $user['role'], // admin/engineer/customer
            ]);

            return $this->redirectByRole((string) $user['role']);
        }

        // GET: show login
        return view('auth/login', [
            // view can read session('error'), session('success')
        ]);
    }

    public function register()
    {
        helper(['form']);
        $session = session();

        // GET: show register
        if ($this->request->getMethod(true) !== 'POST') {
            return view('auth/register');
        }

        
        $rules = [
            'name'     => 'required|min_length[2]|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]',
            'password' => 'required|min_length[6]|max_length[255]',
            'role'     => 'required|in_list[customer,engineer,admin]',
        ];

        
        if (!$this->validate($rules)) {
            return view('auth/register', [
                'validation' => $this->validator,
            ]);
        }

        $name     = trim((string) $this->request->getPost('name'));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $role     = strtolower(trim((string) $this->request->getPost('role')));

        
        // Do not allow public registration as admin.
        // Comment this block if you want to allow it.
        if ($role === 'admin') {
            return redirect()->back()->withInput()->with('error', 'Admin registration is not allowed.');
        }

       
        try {
            $db = \Config\Database::connect();

            // Duplicate email check
            $exists = $db->table('users')->where('email', $email)->get()->getRowArray();
            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'Email already registered.');
            }

            $ok = $db->table('users')->insert([
                'name'          => $name,
                'email'         => $email,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT),
                'role'          => $role,
                'is_active'     => 1, // if your table has it
                'created_at'    => date('Y-m-d H:i:s'),
            ]);

            if (!$ok) {
                return redirect()->back()->withInput()->with('error', 'Registration failed. Please try again.');
            }
        } catch (\Throwable $e) {
            // Any DB error / missing column / table issue etc.
            return redirect()->back()->withInput()->with('error', 'Registration failed due to a server error.');
        }

        $session->setFlashdata('success', 'Account created successfully. Please login.');
        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin'    => redirect()->to('/admin/dashboard'),
            'engineer' => redirect()->to('/engineer/dashboard'),
            default    => redirect()->to('/customer/dashboard'),
        };
    }
}