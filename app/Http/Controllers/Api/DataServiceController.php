<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataService;
use Illuminate\Http\Request;

class DataServiceController extends Controller
{
    // Menampilkan semua data service
    public function index()
    {
        $data = DataService::with('daftarService')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data service berhasil ditampilkan',
            'data' => $data
        ], 200);
    }

    // Menambahkan data service
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_servis_pelanggan' => 'required|exists:daftar_services,id_servis_pelanggan',
            'estimasi_service' => 'required|string|max:255',
            'nama_mekanik' => 'required|string|max:255',
            'sparepart_pengganti' => 'nullable|string',
        ]);

        $data = DataService::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data service berhasil ditambahkan',
            'data' => $data->load('daftarService')
        ], 201);
    }

    // Menampilkan satu data service
    public function show($id)
    {
        $data = DataService::with('daftarService')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail data service berhasil ditampilkan',
            'data' => $data
        ], 200);
    }

    // Mengubah data service
    public function update(Request $request, $id)
    {
        $data = DataService::findOrFail($id);

        $validated = $request->validate([
            'id_servis_pelanggan' => 'sometimes|required|exists:daftar_services,id_servis_pelanggan',
            'estimasi_service' => 'sometimes|required|string|max:255',
            'nama_mekanik' => 'sometimes|required|string|max:255',
            'sparepart_pengganti' => 'sometimes|nullable|string',
        ]);

        $data->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data service berhasil diperbarui',
            'data' => $data->load('daftarService')
        ], 200);
    }

    // Menghapus data service
    public function destroy($id)
    {
        $data = DataService::findOrFail($id);
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data service berhasil dihapus'
        ], 200);
    }
}
