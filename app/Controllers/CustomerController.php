<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class CustomerController extends BaseController
{
    public function dashboard()
    {
         // if (session()->get('role') !== 'customer') {
        //     return redirect()->to('/login');
        // }

        return view('customer/dashboard');
    }
}
