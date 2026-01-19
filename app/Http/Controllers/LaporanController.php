<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->input('tahun', date('Y'));

        // Ambil total penjualan per bulan
        $penjualan = Penjualan::selectRaw('MONTH(created_at) as month, SUM(total_harga) as total_sales')
            ->whereYear('created_at', $year)
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->get()
            ->keyBy('month'); // supaya bisa diakses pakai nomor bulan

        $labels = [];
        $values = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = date('F', mktime(0, 0, 0, $i, 1));
            $values[] = isset($penjualan[$i]) ? $penjualan[$i]->total_sales : 0;
        }

        return view('pages.laporan.index', [
            'year'   => $year,
            'labels' => $labels,
            'values' => $values,
            'data'   => $penjualan,
        ]);
    }

    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
