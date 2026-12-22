<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        if (! session('iduser')) {
            return redirect('/login');
        }

        return view('dashboard');
    }
}
