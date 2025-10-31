<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absen;
use Illuminate\Support\Facades\DB;

class AbsenController extends Controller
{
    // 🔹 Fungsi utama untuk proses absensi
    public function absen(Request $request)
    {
        // 1️⃣ Cek apakah NIP valid
        $pegawai = DB::table('pegawais')->where('nip', $request->nip)->first();
        if (!$pegawai) {
            return response()->json(['error' => 'NIP tidak ditemukan'], 404);
        }

        // 2️⃣ Cari ID Unit Kerja berdasarkan administrative_unit
        $unitKerja = DB::table('unitkerjas')
            ->where('nama_uk', trim($pegawai->administrative_unit))
            ->first();

        if (!$unitKerja) {
            return response()->json(['error' => 'Unit kerja tidak ditemukan di tabel unitkerjas'], 404);
        }

        // 3️⃣ Simpan data absensi dengan id_uk yang sesuai
        DB::table('absens')->insert([
            'nip' => $pegawai->nip,
            'id_uk' => $unitKerja->id_uk,
            'nama_lokasi' => $request->nama_lokasi,
            'mode' => $request->mode,
            'jenis_geotagging' => $request->jenis_geotagging,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'alamat' => $request->alamat,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Absen berhasil',
            'nama' => $pegawai->name ?? $pegawai->nama,
            'unit_kerja' => $unitKerja->nama_uk,
            'id_uk' => $unitKerja->id_uk
        ]);
    }

    // 🔹 Fungsi tambahan untuk ambil data pegawai (buat dropdown)
   public function getPegawais()
    {
        try {
            $pegawais = DB::table('pegawais')
                ->select('nip', 'name')
                ->orderBy('name', 'asc')
                ->get();

            if ($pegawais->isEmpty()) {
                return response()->json([
                    'status' => 'empty',
                    'message' => 'Tidak ada data pegawai ditemukan.',
                    'data' => [],
                ], 200);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Data pegawai berhasil diambil.',
                'data' => $pegawais,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

}
