<?php

namespace App\Http\Controllers;

use App\Models\FrAk02Record;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FrAk02Controller extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'assesment_id' => 'required|exists:assesments,id',
            'unit_id' => 'required|exists:units,id',
            'kode_unit' => 'required|string|max:255',
            'judul_unit' => 'required|string|max:255',
            'jenis_bukti' => 'required|in:observasi,portofolio,wawancara,lisan,tertulis,proyek_kerja,lainnya',
            'rekomendasi' => 'required|in:kompeten,belum_kompeten',
            'tindak_lanjut' => 'nullable|string',
            'komentar_asesor' => 'nullable|string',
            'tanda_tangan_asesi' => 'nullable|string',
            'tanda_tangan_asesor' => 'nullable|string',
            'tanggal_asesmen' => 'required|date',
        ]);

        $record = FrAk02Record::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Rekaman asesmen kompetensi berhasil dibuat',
            'data' => $record->load(['assesment', 'unit'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $record = FrAk02Record::with(['assesment', 'unit'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Data rekaman asesmen kompetensi berhasil diambil',
            'data' => $record
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $record = FrAk02Record::findOrFail($id);

        $request->validate([
            'kode_unit' => 'sometimes|required|string|max:255',
            'judul_unit' => 'sometimes|required|string|max:255',
            'jenis_bukti' => 'sometimes|required|in:observasi,portofolio,wawancara,lisan,tertulis,proyek_kerja,lainnya',
            'rekomendasi' => 'sometimes|required|in:kompeten,belum_kompeten',
            'tindak_lanjut' => 'nullable|string',
            'komentar_asesor' => 'nullable|string',
            'tanda_tangan_asesi' => 'nullable|string',
            'tanda_tangan_asesor' => 'nullable|string',
            'tanggal_asesmen' => 'sometimes|required|date',
        ]);

        $record->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Rekaman asesmen kompetensi berhasil diperbarui',
            'data' => $record->load(['assesment', 'unit'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = FrAk02Record::findOrFail($id);
        $record->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Rekaman asesmen kompetensi berhasil dihapus'
        ]);
    }
}
