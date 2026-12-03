<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index()
    {
        // Periksa apakah admin sudah login
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        // Ambil seluruh pesan kontak dari database
        $contacts = DB::table('pesan_kontak')
            ->orderBy('id', 'desc')
            ->get();

        // Tampilkan halaman pesan kontak
        return view('admin.contacts.index', compact('contacts'));
    }


public function destroy($id)
{
    // Periksa apakah admin sudah login
    if (!session()->has('admin_id')) {
        return redirect()->route('admin.login');
    }

    // Hapus pesan berdasarkan ID
    $contact = DB::table('pesan_kontak')
        ->where('id', $id)
        ->first();

    if (!$contact) {
        abort(404);
    }

    DB::table('pesan_kontak')
        ->where('id', $id)
        ->delete();

    return redirect()
        ->route('admin.contacts.index')
        ->with('success', 'Pesan berhasil dihapus!');
}

}
