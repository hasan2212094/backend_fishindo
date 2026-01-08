<?php

namespace App\Http\Controllers;

use App\Models\Ikan;
use Illuminate\Http\Request;

class JenisikanController extends Controller
{
    public function index()
    {
        $ikan = Ikan::all(); 
        return response()->json([
        'data' => $ikan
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
         $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $ikan = Ikan::create($validated);

        return response()->json([
            'message' => 'Jenisikan created successfully',
            'data' => $ikan
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ikan = Ikan::findOrFail($id);
        return response()->json($ikan);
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
         $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255'
        ]);

        $ikan = Ikan::findOrFail($id);
        $ikan->update($validated);

        return response()->json([
            'message' => 'Jenisikan updated successfully',
            'data' => $ikan
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
{
    $ikan = Ikan::findOrFail($id);

    // Cek relasi fishindo
    if ($ikan->fishindo()->exists()) {
        return response()->json([
            'message' => 'Cannot delete jenisikan with related fishindo data'
        ], 400);
    }

    $ikan->delete();

    return response()->json([
        'message' => 'Jenisikan deleted successfully'
    ], 200);
}
}
