<?php namespace App\Controllers;

class EngineerController extends BaseController
{
    public function dashboard()
    {
        // if (session()->get('role') !== 'engineer') {
        //     return redirect()->to('/login');
        // }

        return view('engineer/dashboard');
    }
}
