<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // Menampilkan halaman buat transaksi (buat.php)
    public function create()
    {
        $menus = Menu::where('stok', '>', 0)->where('status_menu', 'aktif')->get();
        return view('transaksi.create', compact('menus'));
    }

    // Memproses checkout (checkout.php)
    public function store(Request $request)
    {
        $request->validate([
            'qty' => 'required|array',
            'qty.*' => 'nullable|integer|min:0'
        ]);

        try {
            DB::beginTransaction();

            $total = 0;
            $itemsToProcess = [];

            // Kumpulkan item yang quantity-nya lebih dari 0
            foreach ($request->qty as $id_menu => $qty) {
                if ($qty > 0) {
                    // lockForUpdate mencegah race condition (dobel klik/transaksi bersamaan)
                    $menu = Menu::where('id_menu', $id_menu)->lockForUpdate()->first();
                    
                    if (!$menu || $menu->stok < $qty) {
                        throw new \Exception("Stok menu '{$menu->nama_menu}' tidak mencukupi!");
                    }

                    $subtotal = $qty * $menu->harga;
                    $total += $subtotal;

                    $itemsToProcess[] = [
                        'menu' => $menu,
                        'qty' => $qty,
                        'subtotal' => $subtotal
                    ];
                }
            }

            if (empty($itemsToProcess)) {
                return redirect()->back()->with('error', 'Pilih minimal 1 menu!');
            }

            // Hitung pajak dan grand total
            $tax = round($total * 0.03);
            $grand_total = $total + $tax;

            // Buat header transaksi
            $transaksi = Transaksi::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'pajak' => $tax,
                'grand_total' => $grand_total,
                'tanggal' => now(),
            ]);

            // Masukkan detail transaksi dan kurangi stok
            foreach ($itemsToProcess as $item) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_menu' => $item['menu']->id_menu,
                    'qty' => $item['qty'],
                    'subtotal' => $item['subtotal']
                ]);

                $item['menu']->decrement('stok', $item['qty']);
            }

            DB::commit();
            return redirect()->route('transaksi.detail', $transaksi->id_transaksi)
                             ->with('success', 'Transaksi berhasil!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('transaksi.create')
                             ->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    // Menampilkan struk/detail (detail.php)
    public function show($id)
    {
        $transaksi = Transaksi::with(['details.menu', 'user'])->findOrFail($id);
        return view('transaksi.detail', compact('transaksi'));
    }
}