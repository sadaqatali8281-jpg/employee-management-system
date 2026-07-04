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

    public function login(Request $request)
    {

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        } else {

            return redirect()->route('login')->with('admin_message', 'User email or Password wrong. please enter correct email and password.!');
        }
    }

    public function dashboardPage()
    {
        if (Auth::check()) {
            return view('dashboard');
        } else {
            return redirect()->route('login');
        }
    }
    
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

}
    