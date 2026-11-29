<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    // Menampilkan semua data pembayaran
    public function index()
    {
        $data = Pembayaran::with('daftarService')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data pembayaran berhasil ditampilkan',
            'data' => $data
        ], 200);
    }

    // Menambahkan pembayaran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_servis_pelanggan' => 'required|exists:daftar_services,id_servis_pelanggan',
            'jumlah_biaya_servis' => 'required|numeric|min:0',
            'jenis_pembayaran' => 'required|in:Tunai,Transfer,QRIS',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $data = Pembayaran::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil ditambahkan',
            'data' => $data->load('daftarService')
        ], 201);
    }

    // Menampilkan satu pembayaran
    public function show($id)
    {
        $data = Pembayaran::with('daftarService')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail pembayaran berhasil ditampilkan',
            'data' => $data
        ], 200);
    }

    // Mengubah pembayaran
    public function update(Request $request, $id)
    {
        $data = Pembayaran::findOrFail($id);

        $validated = $request->validate([
            'id_servis_pelanggan' => 'sometimes|required|exists:daftar_services,id_servis_pelanggan',
            'jumlah_biaya_servis' => 'sometimes|required|numeric|min:0',
            'jenis_pembayaran' => 'sometimes|required|in:Tunai,Transfer,QRIS',
            'keterangan' => 'sometimes|nullable|string|max:255',
        ]);

        $data->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil diperbarui',
            'data' => $data->load('daftarService')
        ], 200);
    }

    // Menghapus pembayaran
    public function destroy($id)
    {
        $data = Pembayaran::findOrFail($id);
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dihapus'
        ], 200);
    }
}
