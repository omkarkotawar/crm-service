<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $role = (string) session()->get('role');
        $allowed = (array) ($arguments ?? []);

        if (!empty($allowed) && !in_array($role, $allowed, true)) {
            // if wrong role, push them to correct dashboard
            return redirect()->to(match ($role) {
                'admin'    => '/admin/dashboard',
                'engineer' => '/engineer/dashboard',
                default    => '/customer/dashboard',
            });
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}