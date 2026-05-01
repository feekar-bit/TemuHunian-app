<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{

    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {

        $admin = Admin::where('email', $request->email)->first();

        if(!$admin || !Hash::check($request->password, $admin->password))
        {
            return back()->with('error','Email atau password salah');
        }

        Session::put('admin_id', $admin->id);
        Session::put('admin_name', $admin->name);

        return redirect('/admin/dashboard');
    }

    public function logout()
    {
        Session::forget('admin_id');
        Session::forget('admin_name');

        return redirect('/admin/login');
    }
}
