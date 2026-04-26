<?php
namespace App\Http\Controllers;
use App\Models\Barang;

class DashboardController extends Controller {
    public function index() {
        return view('dashboard', [
            'totalJenis' => Barang::count(),
            'totalStok' => Barang::sum('stok'),
            'stokMenipis' => Barang::where('stok', '<', 10)->count(),
            'recent' => Barang::latest()->take(5)->get()
        ]);
    }
}