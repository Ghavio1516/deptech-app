<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Extracurricular;


class ExtracurricularController extends Controller
{
    public function index()
    {
        $items = Extracurricular::latest()->paginate(10);
        return view('extracurriculars.index', compact('items'));
    }

    public function create()
    {   
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        return view('extracurriculars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'pic_name' => 'required|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Extracurricular::create($request->only(['name', 'pic_name', 'status']));
        return redirect()->route('extracurriculars.index')->with('status', 'Ekstrakurikuler berhasil ditambahkan');
    }

    public function edit(Extracurricular $extracurricular)
    {
        return view('extracurriculars.edit', ['item' => $extracurricular]);
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'pic_name' => 'required|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $item = Extracurricular::findOrFail($id);
        $item->update($request->only(['name', 'pic_name', 'status']));
        return redirect()->route('extracurriculars.index')->with('status', 'Ekstrakurikuler berhasil diperbarui');
    }


    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();
        return back()->with('status', 'Ekstrakurikuler berhasil dihapus');
    }
}
