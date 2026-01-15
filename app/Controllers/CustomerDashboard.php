<?php

namespace App\Controllers;

class CustomerDashboard extends BaseController
{
    public function index()
    {
        return view('dashboards/customer');
    }
}