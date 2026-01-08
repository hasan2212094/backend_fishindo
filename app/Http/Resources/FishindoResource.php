<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class FishindoResource extends JsonResource
{
   public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'user_id_by' => $this->user_id_by,
        'user_by_name' => $this->userBy?->name,
        'lokasi' => $this->lokasi,
        'nelayan' => $this->nelayan,
        'timbangan' => (float) $this->timbangan,
        'harga' => (float) $this->harga,

        'jenisikan' => [
            'id' => $this->jenisikan?->id,
            'name' => $this->jenisikan?->name,
        ],

       'images_fish' => $this->images_fish->map(
        fn ($img) => Storage::url($img->image_path)
    ),

    // ✅ images timbangan → ARRAY URL SAJA
    'images_timbangan' => $this->images_timbangan->map(
        fn ($img) => Storage::url($img->image_path)
    ),
        'date' => optional($this->created_at)->format('Y-m-d'),
        'created_at' => optional($this->created_at)->toDateTimeString(),
    ];
}
}
