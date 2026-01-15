<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('Admin.Content.AdminDashboard.admindashboard');
    }

    public function jurnal()
    {
        return view('Admin.Content.Jurnal.jurnal');
    }

    public function report()
    {
        return view('Admin.Content.Report.report');
    }

    public function users()
    {
        return view('Admin.Content.Users.users');
    }
}
