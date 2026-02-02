<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class CustomerDashboard extends BaseController
{
    public function index()
    {
        return view('customer/dashboard');
    }
}
