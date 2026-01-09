<?php

namespace App\Http\Controllers;

use App\Models\Ikan;
use App\Models\Jenisikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\IkanResource;
use App\Http\Resources\JenisikanResource;
use Maatwebsite\Excel\Validators\ValidationException;

class JenisikanController extends Controller
{
   public function index(Request $request)
{
    $query = Jenisikan::with(['ikan_id']);

    // Filter berdasarkan jenis ikan jika dikirim dari Flutter
    if ($request->has('ikan_id') && $request->jenis_ikan_id != 0) {
        $query->where('ikan_id', $request->jenis_ikan_id);
    }

    $fishindos = $query->get();
    $data = JenisikanResource::collection($fishindos);

    return response()->json([
        'status' => true,
        'data' => $data,
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    Log::info('🔹 Incoming Jenisikan Request', $request->all());

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'ikan_id' => 'required|exists:ikans,id',
    ]);

    try {
     $jenisikan = Jenisikan::create([
    'name' => $validated['name'],
    'ikan_id' => $validated['ikan_id'],
]);

// Load relasi sesuai nama method di model
return response()->json([
    'success' => true,
    'message' => 'Data berhasil disimpan',
    'data' => $jenisikan->load(['ikan']),
], 201);
    } catch (\Exception $e) {
        Log::error('💥 Error store penangkapan', [
            'message' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server',
        ], 500);
    }
}

    /**
     * Display the specified resource.
     */
   public function show(string $id)
   {
    $jenisikan = Jenisikan::with(['ikan_id'])->find($id);

    if (!$jenisikan) {
        return response()->json([
            'message' => 'Data tidak ditemukan',
            'data' => null
        ], 404);
    }

    return response()->json([
        'message' => 'Data ditemukan',
        'data' => new JenisikanResource($jenisikan)
    ]);
   }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $jenisikan = Jenisikan::findOrFail($id);

            // Validasi input
            $validated = $request->validate([
               'name' => 'required|string|max:255',
               'ikan_id' => 'required|exists:ikans,id',
            ]);
            $jenisikan->update($validated);

            return response()->json([
                'message' => 'Fishindo updated successfully',
                'data' => new JenisikanResource($jenisikan->load(['ikan_id']))
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal server error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
{
    $jenisikan = Jenisikan::findOrFail($id);

    // Cek relasi fishindo
    if ($jenisikan->fishindo()->exists()) {
        return response()->json([
            'message' => 'Cannot delete jenisikan with related fishindo data'
        ], 400);
    }

    $jenisikan->delete();

    return response()->json([
        'message' => 'Jenisikan deleted successfully'
    ], 200);
}
public function ikan_list()
    {
        return IkanResource::collection(Ikan::all());
    }
}
