<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // var_dump('Admin Dashboard');
        return view('admin.dashboard');
    }
}
