<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Division; // <-- TAMBAHKAN INI
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::latest()->paginate(10);
        return view('inventories.index', compact('inventories'));
    }

    // ✅ DISINI TEMPATNYA
    public function create()
    {
        $divisions = Division::all();

        return view('inventories.create', compact('divisions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'serial_number' => 'required|unique:inventories',
            'stock' => 'required|integer|min:0',
            'division_id' => 'required|exists:divisions,id'
        ]);

        Inventory::create($validated);

        return redirect()->route('inventories.index')
            ->with('success', 'Item berhasil ditambahkan');
    }
}
