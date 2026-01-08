<?php

namespace App\Http\Controllers;

use App\Models\Jenisikan;
use Illuminate\Http\Request;

class JenisikanController extends Controller
{
    public function index()
    {
        $jenisikan = Jenisikan::all(); 
        return response()->json([
        'data' => $jenisikan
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

        $jenisikan = Jenisikan::create($validated);

        return response()->json([
            'message' => 'Jenisikan created successfully',
            'data' => $jenisikan
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jenisikan = Jenisikan::findOrFail($id);
        return response()->json($jenisikan);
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

        $jenisikan = Jenisikan::findOrFail($id);
        $jenisikan->update($validated);

        return response()->json([
            'message' => 'Jenisikan updated successfully',
            'data' => $jenisikan
        ]);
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
}
