<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Inventory;
use App\Models\Borrowing;


class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'divisionCount' => Division::count(),
            'inventoryCount' => Inventory::count(),
            'borrowingCount' => Borrowing::whereNull('returned_at')->count(),
            'returnedCount' => Borrowing::whereNotNull('returned_at')->count(),
        ]);
    }
}
