<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SkillController extends Controller
{   
    public function create()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.skills.create');
    }
    
    // Menampilkan daftar skills
    public function index()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $skills = DB::table('skill')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.skills.index', compact('skills'));
    }

    // Menambahkan skill baru
    public function store(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'nama_skill' => 'required|string|max:100',
            'tingkat' => 'required|integer|min:0|max:100',
        ]);

        DB::table('skill')->insert($validated);

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill berhasil ditambahkan!');
    }

    // Mengedit skill
    public function edit($id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $skill = DB::table('skill')->find($id);

        if (!$skill) {
            abort(404);
        }

        return view('admin.skills.edit', compact('skill'));
    }

    // Memperbarui skill
    public function update(Request $request, $id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'nama_skill' => 'required|string|max:100',
            'tingkat' => 'required|integer|min:0|max:100',
        ]);

        DB::table('skill')
            ->where('id', $id)
            ->update($validated);

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill berhasil diperbarui!');
    }

    // Menghapus skill
    public function destroy($id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        DB::table('skill')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill berhasil dihapus!');
    }
}
