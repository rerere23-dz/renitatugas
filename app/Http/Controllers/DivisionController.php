<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::all();
        return view('divisions.index', compact('divisions'));
    }

    public function create()
    {
        return view('divisions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Division::create($request->all());

        return redirect()->route('divisions.index')
            ->with('success', 'Division berhasil ditambahkan');
    }

    public function edit(Division $division)
    {
       return view('divisions.index', [
    'divisions' => Division::all(),
    'title' => 'Master Data / Divisions'
]);

    }

    public function update(Request $request, Division $division)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $division->update($request->all());

        return redirect()->route('divisions.index')
            ->with('success', 'Division berhasil diupdate');
    }

    public function destroy(Division $division)
    {
        $division->delete();

        return redirect()->route('divisions.index')
            ->with('success', 'Division berhasil dihapus');
    }
    
}
