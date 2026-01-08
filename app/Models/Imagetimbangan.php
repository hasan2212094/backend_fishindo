<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Imagetimbangan extends Model
{
    use HasFactory;
     protected $table = 'imagetimbangans';
     protected $fillable = [
        'fishindo_id',
        'image_path',
    ];
    public function fishindo()
    {
        return $this->belongsTo(Fishindo::class);
    }
}
