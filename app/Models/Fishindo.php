<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fishindo extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id_by',
        'user_id_to',
        'lokasi',
        'nelayan',
        'timbangan',
        'harga',
        'jenisikan_id',
        'date',
    ];
    public function images_fish()
{
    return $this->hasMany(Imagefish::class, 'fishindo_id');
}

public function images_timbangan()
{
    return $this->hasMany(Imagetimbangan::class, 'fishindo_id');
}
public function jenisikan()
{
    return $this->belongsTo(Jenisikan::class, 'jenisikan_id');
}
    public function userBy()
    {
        return $this->belongsTo(User::class, 'user_id_by');
    }

    public function userTo()
    {
        return $this->belongsTo(User::class, 'user_id_to');
    }
}
