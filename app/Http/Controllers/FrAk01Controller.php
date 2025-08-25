<?php

namespace App\Http\Controllers;

use App\Models\FrAk01Consent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FrAk01Controller extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'assesment_id' => 'required|exists:assesments,id',
            'assesor_id' => 'required|exists:assesor,id',
            'asesi_id' => 'required|exists:assesi,id',
            'skema_judul' => 'required|string|max:255',
            'skema_nomor' => 'required|string|max:255',
            'tuk' => 'required|string|max:255',
            'nama_asesor' => 'required|string|max:255',
            'nama_asesi' => 'required|string|max:255',
            'bentuk_bukti_asesmen' => 'required|string',
            'tanda_tangan_asesor' => 'nullable|string',
            'tanda_tangan_asesi' => 'nullable|string',
            'tanggal_persetujuan' => 'required|date',
        ]);

        $consent = FrAk01Consent::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Persetujuan asesmen berhasil dibuat',
            'data' => $consent->load(['assesment', 'asesor', 'asesi'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $consent = FrAk01Consent::with(['assesment', 'asesor', 'asesi'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Data persetujuan asesmen berhasil diambil',
            'data' => $consent
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $consent = FrAk01Consent::findOrFail($id);

        $request->validate([
            'skema_judul' => 'sometimes|required|string|max:255',
            'skema_nomor' => 'sometimes|required|string|max:255',
            'tuk' => 'sometimes|required|string|max:255',
            'nama_asesor' => 'sometimes|required|string|max:255',
            'nama_asesi' => 'sometimes|required|string|max:255',
            'bentuk_bukti_asesmen' => 'sometimes|required|string',
            'tanda_tangan_asesor' => 'nullable|string',
            'tanda_tangan_asesi' => 'nullable|string',
            'tanggal_persetujuan' => 'sometimes|required|date',
        ]);

        $consent->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Persetujuan asesmen berhasil diperbarui',
            'data' => $consent->load(['assesment', 'asesor', 'asesi'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $consent = FrAk01Consent::findOrFail($id);
        $consent->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Persetujuan asesmen berhasil dihapus'
        ]);
    }
}
