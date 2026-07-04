<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
class AdminController extends Controller
{
    //
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('adminLogin');
    }
    
    public function registration()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('adminRegistration');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed'
        ]);

        $admin = Admin::create($data);

        if ($admin) {
            return redirect()->route('login')->with('admin_message', 'Mr ' . $request->name . ', your account has been created!');
        }
    }
}
    