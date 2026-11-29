<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    // READ: Menampilkan seluruh kendaraan
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data kendaraan berhasil ditampilkan',
            'data' => Kendaraan::latest()->get()
        ], 200);
    }

    // CREATE: Menambahkan kendaraan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_plat_kendaraan' => 'required|string|max:255|unique:kendaraans,no_plat_kendaraan',
            'jenis_kendaraan' => [
                'required',
                Rule::in(['Matic', 'Manual Transmisi'])
            ],
            'no_stnk' => 'required|string|max:255',
            'tahun_pembuatan' => 'required|integer|min:1900|max:' . date('Y'),
            'nama_pemilik' => 'required|string|max:255',
            'warna_kendaraan' => 'required|string|max:255',
        ]);

        $kendaraan = Kendaraan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil ditambahkan',
            'data' => $kendaraan
        ], 201);
    }

    // READ: Menampilkan satu kendaraan
    public function show(string $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $kendaraan
        ], 200);
    }

    // UPDATE: Mengubah kendaraan
    public function update(Request $request, string $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        $validated = $request->validate([
            'no_plat_kendaraan' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('kendaraans', 'no_plat_kendaraan')
                    ->ignore($kendaraan->id_kendaraan, 'id_kendaraan')
            ],
            'jenis_kendaraan' => [
                'sometimes',
                'required',
                Rule::in(['Matic', 'Manual Transmisi'])
            ],
            'no_stnk' => 'sometimes|required|string|max:255',
            'tahun_pembuatan' => 'sometimes|required|integer|min:1900|max:' . date('Y'),
            'nama_pemilik' => 'sometimes|required|string|max:255',
            'warna_kendaraan' => 'sometimes|required|string|max:255',
        ]);

        $kendaraan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil diperbarui',
            'data' => $kendaraan
        ], 200);
    }

    // DELETE: Menghapus kendaraan
    public function destroy(string $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        $kendaraan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil dihapus'
        ], 200);
    }
}
