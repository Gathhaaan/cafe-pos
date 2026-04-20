@extends('layouts.pos')

@section('title', 'Dashboard - Cafe POS')

@section('content')
<div class="content-container p-6">
    <section class="welcome-card mb-8 bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
        <div class="welcome-content">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">
                Selamat Datang, <span class="text-yellow-600">{{ auth()->user()->name }}</span>
            </h1>
            <p class="text-gray-500">Sistem Manajemen Cafe Premium - Kelola menu, transaksi, dan laporan dengan mudah.</p>
        </div>
    </section>
    
    <div class="dashboard-grid grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="grid-card stats-card bg-white p-6 rounded-xl shadow-sm">
            <div class="flex items-center gap-3 text-gray-600 mb-2">
                <i class="fas fa-shopping-cart text-yellow-500 text-xl"></i>
                <h3 class="font-semibold">Transaksi</h3>
            </div>
            <div class="text-3xl font-bold text-gray-800">{{ $total_transaksi }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Transaksi</div>
        </div>
        
        <div class="grid-card stats-card bg-white p-6 rounded-xl shadow-sm">
            <div class="flex items-center gap-3 text-gray-600 mb-2">
                <i class="fas fa-coins text-yellow-500 text-xl"></i>
                <h3 class="font-semibold">Pendapatan</h3>
            </div>
            <div class="text-3xl font-bold text-gray-800">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Pendapatan</div>
        </div>
        
        <div class="grid-card stats-card bg-white p-6 rounded-xl shadow-sm">
            <div class="flex items-center gap-3 text-gray-600 mb-2">
                <i class="fas fa-utensils text-yellow-500 text-xl"></i>
                <h3 class="font-semibold">Menu Aktif</h3>
            </div>
            <div class="text-3xl font-bold text-gray-800">{{ $total_menu }}</div>
            <div class="text-sm text-red-500 mt-1 font-medium">
                <i class="fas fa-exclamation-circle"></i> {{ $menu_stok_rendah }} menu perlu restock
            </div>
        </div>

        <div class="grid-card stats-card bg-white p-6 rounded-xl shadow-sm">
            <div class="flex items-center gap-3 text-gray-600 mb-2">
                <i class="fas fa-chart-bar text-yellow-500 text-xl"></i>
                <h3 class="font-semibold">Hari Ini</h3>
            </div>
            <div class="text-3xl font-bold text-gray-800">Rp {{ number_format($pendapatan_hari_ini, 0, ',', '.') }}</div>
            <div class="text-sm text-green-500 mt-1 font-medium">
                <i class="fas fa-arrow-up"></i> Aktif hari ini
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center gap-3 text-gray-800">
                    <i class="fas fa-list-alt text-yellow-500 text-xl"></i>
                    <h3 class="font-bold text-lg">Daftar Menu</h3>
                </div>
                <a href="{{ route('menu.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-plus"></i> Tambah
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="p-3 text-gray-600 font-semibold">Nama Menu</th>
                            <th class="p-3 text-gray-600 font-semibold">Kategori</th>
                            <th class="p-3 text-gray-600 font-semibold">Harga</th>
                            <th class="p-3 text-gray-600 font-semibold">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($menus as $menu)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-3 font-medium text-gray-800">{{ $menu->nama_menu }}</td>
                            <td class="p-3"><span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-semibold">{{ $menu->kategori->nama_kategori ?? '-' }}</span></td>
                            <td class="p-3 font-bold text-gray-700">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td class="p-3">
                                @if($menu->stok <= 5)
                                    <span class="text-red-500 font-bold"><i class="fas fa-exclamation-triangle"></i> {{ $menu->stok }}</span>
                                @else
                                    <span class="text-green-500"><i class="fas fa-check-circle"></i> {{ $menu->stok }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-gray-500">Belum ada menu tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center gap-3 text-gray-800">
                    <i class="fas fa-history text-yellow-500 text-xl"></i>
                    <h3 class="font-bold text-lg">Transaksi Terbaru</h3>
                </div>
            </div>
            
            <ul class="space-y-4">
                @forelse($recent_transactions as $t)
                <li class="flex justify-between items-center p-3 border border-gray-100 rounded-lg hover:bg-gray-50">
                    <div>
                        <h4 class="font-semibold text-gray-800">TRX-#{{ str_pad($t->id_transaksi, 4, '0', STR_PAD_LEFT) }}</h4>
                        <p class="text-xs text-gray-500">{{ $t->tanggal->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="font-bold text-yellow-600">
                        Rp {{ number_format($t->grand_total, 0, ',', '.') }}
                    </div>
                </li>
                @empty
                <li class="text-center text-gray-500 py-4">Belum ada transaksi.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection