<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use App\Services\TransaksiService;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    protected $laporanService;
    protected $transaksiService;

    public function __construct(
        LaporanService $laporanService,
        TransaksiService $transaksiService
    ) {
        $this->laporanService = $laporanService;
        $this->transaksiService = $transaksiService;
    }

    public function index()
    {
        $transaksiKeluar = $this->transaksiService->getAllBarangKeluar();
        return view('laporan.index', compact('transaksiKeluar'));
    }

    public function getMonthlyData(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $data = $this->laporanService->formatMonthlyData($year);
        
        return response()->json($data);
    }

    public function getDailyData(Request $request, $month)
    {
        $year = $request->input('year', date('Y'));
        $data = $this->laporanService->formatDailyData($year, $month);
        
        return response()->json($data);
    }

    public function getSalesData(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));
        
        $data = $this->laporanService->formatDailyData($year, $month);
        
        return response()->json([
            'data' => $data,
            'target' => 500000,
            'threshold' => 480000
        ]);
    }
}
