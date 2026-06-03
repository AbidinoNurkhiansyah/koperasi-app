<?php

namespace App\Http\Controllers;

use App\Http\Requests\Transaksi\StoreTransaksiRequest;
use App\Services\BarangService;
use App\Services\TransaksiService;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    protected $transaksiService;
    protected $barangService;

    public function __construct(
        TransaksiService $transaksiService,
        BarangService $barangService
    ) {
        $this->transaksiService = $transaksiService;
        $this->barangService = $barangService;
    }

    public function index()
    {
        $transaksi = $this->transaksiService->getAllBarangKeluar();
        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $barang = $this->barangService->getAvailableBarang();
        return view('transaksi.create', compact('barang'));
    }

    public function store(StoreTransaksiRequest $request)
    {
        try {
            $this->transaksiService->processBarangKeluar(
                $request->validated(),
                Auth::user()->username
            );

            return redirect()->route('transaksi.index')
                ->with('swal_success', 'Transaksi barang keluar berhasil disimpan!');
        } catch (\Exception $e) {
            return back()->withInput()->with('swal_error', $e->getMessage());
        }
    }
}
