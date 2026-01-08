<?php

namespace App\Http\Controllers;

use App\Models\Fishindo;
use App\Models\Jenisikan;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Exports\FishindoExport;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Resources\FishindoResource;
use App\Http\Resources\JenisikanResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class FishindoController extends Controller
{
    public function index(Request $request)
{
    $query = Fishindo::with(['images_fish', 'images_timbangan', 'jenisikan', 'userBy', 'userTo']);

    // Filter berdasarkan jenis ikan jika dikirim dari Flutter
    if ($request->has('jenis_ikan_id') && $request->jenis_ikan_id != 0) {
        $query->where('jenisikan_id', $request->jenis_ikan_id);
    }

    $fishindos = $query->get();
    $data = FishindoResource::collection($fishindos);

    return response()->json([
        'status' => true,
        'data' => $data,
    ]);
}

   public function store(Request $request)
{
    Log::info('🔹 Incoming Fishindo Request', $request->all());

    $validated = $request->validate([
        'user_id_by' => 'required|exists:users,id',
        'lokasi' => 'required|string|max:255',
        'nelayan' => 'required|string|max:255',
        'timbangan' => 'required|numeric|min:0',
        'harga' => 'required|numeric|min:0',
        'jenisikan_id' => 'required|exists:jenisikans,id',

        'images_fish.*' => 'nullable|image|mimes:jpg,jpeg,png|max:75000',
        'images_timbangan.*' => 'nullable|image|mimes:jpg,jpeg,png|max:75000',
    ]);

    try {
     $fishindo = Fishindo::create([
    'user_id_by' => $validated['user_id_by'],
    'lokasi' => $validated['lokasi'],
    'nelayan' => $validated['nelayan'],
    'timbangan' => $validated['timbangan'],
    'harga' => $validated['harga'],
    'jenisikan_id' => $validated['jenisikan_id'],
    'date' => now()->toDateString(), // tambahkan ini
]);

// Upload imagesFish
Log::info('HAS images_fish', [$request->hasFile('images_fish')]);

if ($request->hasFile('images_fish')) {
    Log::info('images_fish COUNT', [
        count($request->file('images_fish'))
    ]);

    foreach ($request->file('images_fish') as $image) {
        Log::info('images_fish FILE', [
            'name' => $image->getClientOriginalName(),
            'size' => $image->getSize(),
        ]);

        $path = $image->store('images_fish', 'public');

        Log::info('images_fish STORED', [
            'path' => $path,
        ]);

        $fishindo->images_fish()->create([
            'image_path' => $path
        ]);
    }
}

// Upload imagesTimbangan
if ($request->hasFile('images_timbangan')) {
    foreach ($request->file('images_timbangan') as $image) {
        $path = $image->store('images_timbangan', 'public');
        $fishindo->images_timbangan()->create([
            'image_path' => $path
        ]);
    }
}

// Load relasi sesuai nama method di model
return response()->json([
    'success' => true,
    'message' => 'Data berhasil disimpan',
    'data' => $fishindo->load(['jenisikan','images_fish','images_timbangan','userBy']),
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
public function show(string $id)
   {
    $fishindo = Fishindo::with(['jenisikan', 'userBy', 'userTo','images_fish', 'images_timbangan'])->find($id);

    if (!$fishindo) {
        return response()->json([
            'message' => 'Data tidak ditemukan',
            'data' => null
        ], 404);
    }

    return response()->json([
        'message' => 'Data ditemukan',
        'data' => new FishindoResource($fishindo)
    ]);
   }
    public function update(Request $request, string $id)
    {
        try {
            $fishindo = Fishindo::findOrFail($id);

            // Validasi input
            $validated = $request->validate([
               'lokasi' => 'required|string|max:255',
               'nelayan' => 'required|string|max:255',
               'timbangan' => 'required|numeric|min:0',
               'harga' => 'required|numeric|min:0',
               'jenisikan_id' => 'required|exists:jenisikans,id',
            ]);

             if ($request->filled('date')) {
            $validated['date'] = Carbon::parse($request->date)
                ->setTimeFromTimeString(now()->format('H:i:s'));
        } else {
            // tetap gunakan tanggal lama
            $validated['date'] = $fishindo->date;
        }

            $fishindo->update($validated);
            // Update assignment dengan data yang sudah divalidasi
            $fishindo->update($validated);

            return response()->json([
                'message' => 'Fishindo updated successfully',
                'data' => new FishindoResource($fishindo->load(['jenisikan']))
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
    public function exportReport()
{
    return Excel::download(
        new FishindoExport,
        'laporan_fishindo_' . now()->format('Ymd_His') . '.xlsx'
    );
}
    public function indexdelete()
    {
        $fishindo = Fishindo::withTrashed()->get();

        return response()->json([
            'message' => 'Data ditemukan',
            'data' => FishindoResource::collection($fishindo)
        ]);
    }
    public function destroy(Fishindo $fishindo)
    {
        $fishindo->delete();
        return response()->json([
            'message' => 'Data berhasil dihapus (soft delete)'
        ]);
    }
    public function restore($id)
    {
        $fishindo = Fishindo::withTrashed()->findOrFail($id);
        $fishindo->restore();

        return response()->json([
            'message' => 'Data berhasil direstore',
            'data' => new FishindoResource($fishindo)
        ]);
    }
     public function forceDelete($id)
    {
        $fishindo = Fishindo::withTrashed()->findOrFail($id);
        $fishindo->forceDelete();

        return response()->json(['message' => 'Data dihapus permanen.']);
    }
   public function jenisikan_list()
    {
        return JenisikanResource::collection(Jenisikan::all());
    }
}
