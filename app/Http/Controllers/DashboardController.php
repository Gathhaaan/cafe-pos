<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Menu;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Equivalent to your index.php logic
        $total_transaksi = Transaksi::count();
        $total_menu = Menu::where('status_menu', 'aktif')->count();
        $total_pendapatan = Transaksi::sum('grand_total');
        $menu_stok_rendah = Menu::where('stok', '<=', 5)->where('status_menu', 'aktif')->count();
        
        $pendapatan_hari_ini = Transaksi::whereDate('tanggal', Carbon::today())->sum('grand_total');

        $menus = Menu::with('kategori')
            ->where('status_menu', 'aktif')
            ->orderBy('id_kategori')
            ->orderBy('nama_menu')
            ->get();

        $recent_transactions = Transaksi::orderBy('id_transaksi', 'DESC')->limit(5)->get();

        return view('dashboard.index', compact(
            'total_transaksi', 'total_menu', 'total_pendapatan', 
            'menu_stok_rendah', 'pendapatan_hari_ini', 'menus', 'recent_transactions'
        ));
    }
}