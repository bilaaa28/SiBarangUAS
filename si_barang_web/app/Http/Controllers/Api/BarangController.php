<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Barang;
use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // Pencarian nama atau kode barang
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter rentang harga jual
        if ($request->filled('harga_min')) {
            $query->where('harga_jual', '>=', $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('harga_jual', '<=', $request->harga_max);
        }

        // Filter stok rendah (<= 5)
        if ($request->boolean('stok_rendah')) {
            $query->where('stok', '<=', 5);
        }

        $perPage = $request->integer('per_page', 10);
        $barangs = $query->latest()->paginate($perPage);

        // Tambah field virtual 'stok_rendah' untuk indikator visual
        $barangs->getCollection()->transform(function ($barang) {
            $barang->stok_rendah = $barang->stok <= 5;
            return $barang;
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar barang berhasil diambil.',
            'data' => $barangs->items(),
            'meta' => [
                'current_page' => $barangs->currentPage(),
                'last_page' => $barangs->lastPage(),
                'per_page' => $barangs->perPage(),
                'total' => $barangs->total(),
            ]
        ]);
    }

    public function store(StoreBarangRequest $request)
    {
        $barang = Barang::create($request->validated());
        
        // Load relasi kategori
        $barang->load('kategori');
        $barang->stok_rendah = $barang->stok <= 5;

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil disimpan.',
            'data' => $barang,
        ], 201);
    }

    public function show(string $id)
    {
        $barang = Barang::with('kategori')->find($id);

        if (!$barang) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan.',
            ], 404);
        }

        $barang->stok_rendah = $barang->stok <= 5;

        return response()->json([
            'success' => true,
            'message' => 'Detail barang berhasil diambil.',
            'data' => $barang,
        ]);
    }

    public function update(UpdateBarangRequest $request, string $id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan.',
            ], 404);
        }

        $barang->update($request->validated());
        $barang->load('kategori');
        $barang->stok_rendah = $barang->stok <= 5;

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil diperbarui.',
            'data' => $barang,
        ]);
    }

    public function destroy(string $id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan.',
            ], 404);
        }

        $barang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil dihapus.',
        ]);
    }
}
