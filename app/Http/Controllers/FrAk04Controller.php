<?php

namespace App\Http\Controllers;

use App\Models\FrAk04Appeal;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FrAk04Controller extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'assesment_id' => 'required|exists:assesments,id',
            'asesi_id' => 'required|exists:assesi,id',
            'asesor_id' => 'required|exists:assesor,id',
            'nama_asesi' => 'required|string|max:255',
            'nama_asesor' => 'required|string|max:255',
            'tanggal_banding' => 'required|date',
            'proses_banding_dijelaskan' => 'required|boolean',
            'diskusi_dengan_asesor' => 'required|boolean',
            'melibatkan_pihak_lain' => 'required|boolean',
            'alasan_banding' => 'required|string',
            'tanda_tangan_asesi' => 'nullable|string',
        ]);

        $appeal = FrAk04Appeal::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Banding asesmen berhasil dibuat',
            'data' => $appeal->load(['assesment', 'asesi', 'asesor'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $appeal = FrAk04Appeal::with(['assesment', 'asesi', 'asesor'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Data banding asesmen berhasil diambil',
            'data' => $appeal
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $appeal = FrAk04Appeal::findOrFail($id);

        $request->validate([
            'nama_asesi' => 'sometimes|required|string|max:255',
            'nama_asesor' => 'sometimes|required|string|max:255',
            'tanggal_banding' => 'sometimes|required|date',
            'proses_banding_dijelaskan' => 'sometimes|required|boolean',
            'diskusi_dengan_asesor' => 'sometimes|required|boolean',
            'melibatkan_pihak_lain' => 'sometimes|required|boolean',
            'alasan_banding' => 'sometimes|required|string',
            'tanda_tangan_asesi' => 'nullable|string',
        ]);

        $appeal->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Banding asesmen berhasil diperbarui',
            'data' => $appeal->load(['assesment', 'asesi', 'asesor'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $appeal = FrAk04Appeal::findOrFail($id);
        $appeal->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Banding asesmen berhasil dihapus'
        ]);
    }
}
