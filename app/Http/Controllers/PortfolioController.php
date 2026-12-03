<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\PesanKontak;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('id', 'asc')->get();

        return view('portfolio.index', compact('skills'));
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        PesanKontak::create([
            'nama' => $validated['name'],
            'email' => $validated['email'],
            'pesan' => $validated['message'],
        ]);

        return redirect('/#contact')
            ->with('success', 'Pesan berhasil terkirim!');
    }
}
