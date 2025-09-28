<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan form login
    public function form()
    {
        return view('admin.auth.login');
    }

    // Proses login
    public function login(Request $r)
    {
        $r->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $r->email)->first();

        if ($admin && Hash::check($r->password, $admin->password_hash)) {
            // simpan sesi sebagai admin
            Auth::guard('admin')->login($admin, $r->boolean('remember'));
            return redirect('/admin');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->withInput();
    }

    // Logout admin
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('/admin/login');
    }
}
