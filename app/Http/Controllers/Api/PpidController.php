<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ppid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PpidController extends Controller
{
    // 🔥 AUTO KODE (lebih aman pakai lock)
    private function generateKodePpid()
    {
        return DB::transaction(function () {
            $last = Ppid::lockForUpdate()->orderBy('ppid_id', 'desc')->first();

            if (!$last) {
                return 'PPID001';
            }

            $lastNumber = (int) substr($last->kode_ppid, 4);
            $newNumber = $lastNumber + 1;

            return 'PPID' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        });
    }

    // 📥 GET LIST + SEARCH + FILTER
    public function index(Request $request)
    {
        $query = Ppid::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_ppid', 'ilike', '%' . $request->search . '%')
                    ->orWhere('kode_ppid', 'ilike', '%' . $request->search . '%');
            });
        }

        if ($request->jenis_ppid) {
            $query->where('jenis_ppid', $request->jenis_ppid);
        }

        $data = $query->where('is_active', true)
            ->orderBy('ppid_id', 'desc')
            ->paginate(10); // 🔥 pakai pagination

        return response()->json($data);
    }

    // 📄 GET DETAIL
    public function show($id)
    {
        $data = Ppid::findOrFail($id);

        return response()->json($data);
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $request->validate([
            'nama_ppid' => 'required',
            'jenis_ppid' => 'required|in:Dokumen,Laporan',
            'file_ppid' => 'required|file|mimes:pdf|max:2048'
        ]);

        $file = $request->file('file_ppid');
        $path = $file->store('ppid', 'public');

        $ppid = Ppid::create([
            'kode_ppid' => $this->generateKodePpid(),
            'nama_ppid' => $request->nama_ppid,
            'jenis_ppid' => $request->jenis_ppid,
            'file_ppid' => $path,
            'jenis_file' => $file->getClientOriginalExtension(),
            'ukuran_file' => $file->getSize(),
            'create_loginpemakai_id' => 1, // nanti dari auth
            'is_active' => true
        ]);

        return response()->json([
            'message' => 'Data berhasil ditambah',
            'data' => $ppid
        ]);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $ppid = Ppid::findOrFail($id);

        $request->validate([
            'nama_ppid' => 'required',
            'jenis_ppid' => 'required|in:Dokumen,Laporan',
        ]);

        if ($request->hasFile('file_ppid')) {
            $file = $request->file('file_ppid');
            $path = $file->store('ppid', 'public');

            $ppid->file_ppid = $path;
            $ppid->jenis_file = $file->getClientOriginalExtension();
            $ppid->ukuran_file = $file->getSize();
        }

        $ppid->update([
            'nama_ppid' => $request->nama_ppid,
            'jenis_ppid' => $request->jenis_ppid,
            'update_loginpemakai_id' => 1
        ]);

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $ppid
        ]);
    }

    // ❌ DELETE (soft delete)
    public function destroy($id)
    {
        $ppid = Ppid::findOrFail($id);

        $ppid->update([
            'is_active' => false
        ]);

        return response()->json([
            'message' => 'Data berhasil di-nonaktifkan'
        ]);
    }
}
