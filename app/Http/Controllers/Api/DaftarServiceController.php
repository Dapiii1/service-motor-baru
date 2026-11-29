<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DaftarService;
use Illuminate\Http\Request;

class DaftarServiceController extends Controller
{
    // Menampilkan semua daftar service
    public function index()
    {
        $data = DaftarService::with(['pelanggan', 'kendaraan'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data daftar service berhasil ditampilkan',
            'data' => $data
        ], 200);
    }

    // Menambahkan daftar service
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id_pelanggan',
            'id_kendaraan' => 'required|exists:kendaraans,id_kendaraan',
            'keluhan_kendaraan' => 'required|string',
            'tanggal_servis' => 'required|date',
        ]);

        $data = DaftarService::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Daftar service berhasil ditambahkan',
            'data' => $data->load(['pelanggan', 'kendaraan'])
        ], 201);
    }

    // Menampilkan satu daftar service
    public function show($id)
    {
        $data = DaftarService::with(['pelanggan', 'kendaraan'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail daftar service berhasil ditampilkan',
            'data' => $data
        ], 200);
    }

    // Mengubah daftar service
    public function update(Request $request, $id)
    {
        $data = DaftarService::findOrFail($id);

        $validated = $request->validate([
            'id_pelanggan' => 'sometimes|required|exists:pelanggans,id_pelanggan',
            'id_kendaraan' => 'sometimes|required|exists:kendaraans,id_kendaraan',
            'keluhan_kendaraan' => 'sometimes|required|string',
            'tanggal_servis' => 'sometimes|required|date',
        ]);

        $data->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Daftar service berhasil diperbarui',
            'data' => $data->load(['pelanggan', 'kendaraan'])
        ], 200);
    }

    // Menghapus daftar service
    public function destroy($id)
    {
        $data = DaftarService::findOrFail($id);
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Daftar service berhasil dihapus'
        ], 200);
    }
}
