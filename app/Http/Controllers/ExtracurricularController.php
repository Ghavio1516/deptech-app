<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Extracurricular;
use App\Http\Requests\StoreExtracurricularRequest;
use App\Http\Requests\UpdateExtracurricularRequest;

class ExtracurricularController extends Controller
{
    // Menampilkan daftar ekstrakurikuler
    public function index()
    {
        $items = Extracurricular::latest()->paginate(10);
        return view('extracurriculars.index', compact('items'));
    }

    // Menampilkan form untuk membuat ekstrakurikuler
    public function create()
    {   
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        //dd(auth()->user());
        return view('extracurriculars.create');
    }


    // Menyimpan ekstrakurikuler baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'pic_name' => 'required|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Menyimpan data ekstrakurikuler baru
        Extracurricular::create($request->only(['name', 'pic_name', 'status']));

        return redirect()->route('extracurriculars.index')->with('status', 'Ekstrakurikuler berhasil ditambahkan');
    }

    // Menampilkan form untuk mengedit ekstrakurikuler
    public function edit(Extracurricular $extracurricular)
    {
        return view('extracurriculars.edit', ['item' => $extracurricular]);
    }

    // Mengupdate ekstrakurikuler
    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Validasi dan update
        $request->validate([
            'name' => 'required|string|max:255',
            'pic_name' => 'required|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $item = Extracurricular::findOrFail($id);
        $item->update($request->only(['name', 'pic_name', 'status']));

        return redirect()->route('extracurriculars.index')->with('status', 'Ekstrakurikuler berhasil diperbarui');
    }


    // Menghapus ekstrakurikuler
    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();
        return back()->with('status', 'Ekstrakurikuler berhasil dihapus');
    }
}
