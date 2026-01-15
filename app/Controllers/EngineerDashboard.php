<?php

namespace App\Controllers;

class EngineerDashboard extends BaseController
{
    public function index()
    {
        return view('dashboards/engineer');
    }
}