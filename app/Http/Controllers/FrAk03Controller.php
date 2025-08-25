<?php

namespace App\Http\Controllers;

use App\Models\FrAk03Feedback;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FrAk03Controller extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'assesment_id' => 'required|exists:assesments,id',
            'asesi_id' => 'required|exists:assesi,id',
            'proses_asesmen_dijelaskan' => 'required|boolean',
            'dapat_menilai_diri' => 'required|boolean',
            'diskusi_dengan_asesor' => 'required|boolean',
            'kesempatan_demonstrasi' => 'required|boolean',
            'feedback_hasil' => 'required|boolean',
            'kerahasiaan' => 'required|boolean',
            'catatan_tambahan' => 'nullable|string',
            'tanggal_feedback' => 'required|date',
        ]);

        $feedback = FrAk03Feedback::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Umpan balik asesmen berhasil dibuat',
            'data' => $feedback->load(['assesment', 'asesi'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $feedback = FrAk03Feedback::with(['assesment', 'asesi'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Data umpan balik asesmen berhasil diambil',
            'data' => $feedback
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $feedback = FrAk03Feedback::findOrFail($id);

        $request->validate([
            'proses_asesmen_dijelaskan' => 'sometimes|required|boolean',
            'dapat_menilai_diri' => 'sometimes|required|boolean',
            'diskusi_dengan_asesor' => 'sometimes|required|boolean',
            'kesempatan_demonstrasi' => 'sometimes|required|boolean',
            'feedback_hasil' => 'sometimes|required|boolean',
            'kerahasiaan' => 'sometimes|required|boolean',
            'catatan_tambahan' => 'nullable|string',
            'tanggal_feedback' => 'sometimes|required|date',
        ]);

        $feedback->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Umpan balik asesmen berhasil diperbarui',
            'data' => $feedback->load(['assesment', 'asesi'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $feedback = FrAk03Feedback::findOrFail($id);
        $feedback->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Umpan balik asesmen berhasil dihapus'
        ]);
    }
}
