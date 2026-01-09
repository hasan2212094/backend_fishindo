<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jenisikan extends Model
{
    use HasFactory;

    protected $table = 'jenisikans';

    protected $fillable = ['ikan_id','name'];

    public function fishindo()
    {
        return $this->hasMany(Fishindo::class, 'jenisikan_id');
    }
      public function ikan()
    {
        return $this->belongsTo(Ikan::class, 'ikan_id');
    }
}
