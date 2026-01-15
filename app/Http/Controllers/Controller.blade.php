<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function jurnal()
    {
        return view('admin.jurnal');
    }

    public function report()
    {
        return view('admin.report');
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }
}