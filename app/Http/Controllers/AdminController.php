<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
    // Periksa apakah admin sudah login.
    if (!session()->has('admin_id')) {
        return redirect()->route('admin.login');
    }

    // Hitung jumlah data dari database.
    $totalSkills = DB::table('skill')->count();

    $totalPesan = DB::table('pesan_kontak')->count();

    // Tampilkan dashboard.
    return view('admin.dashboard', compact(
        'totalSkills',
        'totalPesan'
    ));
    }

    public function login()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    
public function authenticate(Request $request)
{
    $credentials = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $admin = Admin::where(
        'username',
        $credentials['username']
    )->first();

    if (!$admin) {
        return back()
            ->withErrors([
                'login' => 'Username atau password salah.'
            ])
            ->onlyInput('username');
    }

    $password = $credentials['password'];
    $storedPassword = $admin->password;

    // Periksa apakah password sudah berbentuk hash
    $isHashed = str_starts_with($storedPassword, '$2y$')
        || str_starts_with($storedPassword, '$2a$')
        || str_starts_with($storedPassword, '$argon2');

    // Periksa password sesuai format penyimpanannya
    if ($isHashed) {
        $isPasswordValid = Hash::check(
            $password,
            $storedPassword
        );
    } else {
        $isPasswordValid = hash_equals(
            $storedPassword,
            $password
        );
    }

    if (!$isPasswordValid) {
        return back()
            ->withErrors([
                'login' => 'Username atau password salah.'
            ])
            ->onlyInput('username');
    }

    // Ubah password plaintext menjadi hash
    if (!$isHashed) {
        $admin->password = Hash::make($password);
        $admin->save();
    }

    // Buat session login
    session()->regenerate();

    session([
        'admin_id' => $admin->id,
        'admin_username' => $admin->username,
    ]);

    return redirect()->route('admin.dashboard');
}


    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
