<?php

namespace App\Http\Controllers;

use App\Models\FrAk05Report;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FrAk05Controller extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'assesment_id' => 'required|exists:assesments,id',
            'asesor_id' => 'required|exists:assesor,id',
            'daftar_asesi' => 'required|array',
            'rekomendasi' => 'required|in:Kompeten,Belum Kompeten',
            'unit_kompetensi_bk' => 'nullable|array',
            'aspek_positif' => 'nullable|string',
            'aspek_negatif' => 'nullable|string',
            'penolakan_hasil_asesmen' => 'required|boolean',
            'saran_perbaikan' => 'nullable|string',
            'tanda_tangan_asesor' => 'nullable|string',
            'no_registrasi_asesor' => 'required|string|max:255',
            'tanggal_laporan' => 'required|date',
        ]);

        $report = FrAk05Report::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Laporan asesmen berhasil dibuat',
            'data' => $report->load(['assesment', 'asesor'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $report = FrAk05Report::with(['assesment', 'asesor'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Data laporan asesmen berhasil diambil',
            'data' => $report
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $report = FrAk05Report::findOrFail($id);

        $request->validate([
            'daftar_asesi' => 'sometimes|required|array',
            'rekomendasi' => 'sometimes|required|in:Kompeten,Belum Kompeten',
            'unit_kompetensi_bk' => 'nullable|array',
            'aspek_positif' => 'nullable|string',
            'aspek_negatif' => 'nullable|string',
            'penolakan_hasil_asesmen' => 'sometimes|required|boolean',
            'saran_perbaikan' => 'nullable|string',
            'tanda_tangan_asesor' => 'nullable|string',
            'no_registrasi_asesor' => 'sometimes|required|string|max:255',
            'tanggal_laporan' => 'sometimes|required|date',
        ]);

        $report->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Laporan asesmen berhasil diperbarui',
            'data' => $report->load(['assesment', 'asesor'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $report = FrAk05Report::findOrFail($id);
        $report->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Laporan asesmen berhasil dihapus'
        ]);
    }
}
