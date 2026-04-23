<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KelompokEdukasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KelompokEdukasiController extends Controller
{
    // ✅ Generate Kode Otomatis
    private function generateKode()
    {
        $today = now()->format('Ymd');

        $last = KelompokEdukasi::orderBy('kode_kelompok', 'desc')->first();

        if ($last) {
            $lastNumber = (int) substr($last->kode_kelompok, -3);
            $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '001';
        }

        return 'KEL' . $today . $nextNumber;
    }

    // ✅ GET LIST
    public function index()
    {
        $data = KelompokEdukasi::where('is_delete', false)->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    // ✅ STORE
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelompok' => 'required|string|max:255',
        ]);

        $data = KelompokEdukasi::create([
            'kode_kelompok' => $this->generateKode(),
            'nama_kelompok' => $request->nama_kelompok,
            'is_active' => true,
            'is_delete' => false,
            'create_loginpemakai_id' => 1 // sementara
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $data
        ]);
    }

    // ✅ SHOW DETAIL
    public function show($id)
    {
        $data = KelompokEdukasi::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $data = KelompokEdukasi::findOrFail($id);

        $request->validate([
            'nama_kelompok' => 'required|string|max:255',
        ]);

        $data->update([
            'nama_kelompok' => $request->nama_kelompok,
            'update_loginpemakai_id' => 1 // sementara
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $data
        ]);
    }

    // ✅ DELETE (soft delete + flag)
    public function destroy($id)
    {
        $data = KelompokEdukasi::findOrFail($id);

        $data->update([
            'is_delete' => true,
            'delete_loginpemakai_id' => 1
        ]);

        $data->delete(); // soft delete

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
