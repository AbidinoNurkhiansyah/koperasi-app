<?php

namespace App\Http\Controllers;

use App\Http\Requests\Barang\StoreBarangRequest;
use App\Http\Requests\Barang\UpdateBarangRequest;
use App\Services\BarangService;

class BarangController extends Controller
{
    protected $barangService;

    public function __construct(BarangService $barangService)
    {
        $this->barangService = $barangService;
    }

    public function index()
    {
        $barang = $this->barangService->getAll();
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(StoreBarangRequest $request)
    {
        $this->barangService->createBarang($request->validated());

        return redirect()->route('barang.index')
            ->with('swal_success', 'Barang berhasil ditambahkan!');
    }

    public function edit(string $kode_barang)
    {
        $barang = $this->barangService->getByKode($kode_barang);
        return view('barang.edit', compact('barang'));
    }

    public function update(UpdateBarangRequest $request, string $kode_barang)
    {
        $this->barangService->updateBarang($kode_barang, $request->validated());

        return redirect()->route('barang.index')
            ->with('swal_success', 'Barang berhasil diperbarui!');
    }

    public function destroy(string $kode_barang)
    {
        $this->barangService->deleteBarang($kode_barang);

        return redirect()->route('barang.index')
            ->with('swal_success', 'Barang berhasil dihapus!');
    }
}
