<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

final class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index');
    }
}