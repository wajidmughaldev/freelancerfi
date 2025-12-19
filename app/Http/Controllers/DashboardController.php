<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function home()
    {
        return view('index');
    }
    public function login()
    {
        return view('auth.login');
    }
    public function register()
    {
        return view('auth.register');
    }
    public function forget()
    {
        return view('auth.forget');
    }
    public function index()
    {
        $active = 'dashboard';
        return view('dashboard.index', compact('active'));
    }

    public function income()
    {
        $active = 'income';
        return view('dashboard.newincome', compact('active'));
    }
    public function expense ()
    {
        $active ="expenses";
        return view('dashboard.logExpense', compact('active'));
    }
    public function reports()
    {
        $active = 'reports';
        return view('dashboard.reports', compact('active'));
    }
    public function settings()
    {
        $active = 'settings';
        return view('dashboard.settings', compact('active'));
    }
}
