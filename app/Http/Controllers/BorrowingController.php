<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['user','inventory','division'])->latest()->get();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
{
    $inventories = Inventory::where('stock', '>', 0)->get();
    $users = User::all();

    return view('borrowings.create', compact('inventories', 'users'));
}


   public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'inventory_id' => 'required',
        'quantity' => 'required|integer|min:1'
    ]);

    $inventory = Inventory::findOrFail($request->inventory_id);

    if ($request->quantity > $inventory->stock) {
        return back()->with('error', 'Stok tidak mencukupi');
    }

    Borrowing::create([
        'user_id' => $request->user_id,
        'inventory_id' => $inventory->id,
        'quantity' => $request->quantity,
        'borrowed_at' => now(),
        'status' => 'borrowed'
    ]);

    // ⬇️ KURANGI STOK
    $inventory->decrement('stock', $request->quantity);

    return redirect()->route('borrowings.index')->with('success', 'Barang berhasil dipinjam');
}


    public function approve(Borrowing $borrowing)
    {
        $borrowing->update(['status' => 'approved']);
        return back();
    }

    public function reject(Borrowing $borrowing)
    {
        $borrowing->update(['status' => 'rejected']);
        return back();
    }

    public function return(Borrowing $borrowing)
{
    if ($borrowing->status === 'returned') {
        return back();
    }

    $borrowing->update([
        'status' => 'returned',
        'returned_at' => now()
    ]);

    // ⬆️ TAMBAH STOK
    $borrowing->inventory->increment('stock', $borrowing->quantity);

    return back()->with('success', 'Barang dikembalikan');
}

public function pdf(Borrowing $borrowing)
{
    $borrowing->load(['user.division', 'inventory']);

    $pdf = Pdf::loadView('borrowings.pdf', compact('borrowing'))
        ->setPaper('A4', 'portrait');

    return $pdf->download(
        'bukti-peminjaman-' . $borrowing->id . '.pdf'
    );
}

}
