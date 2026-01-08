<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ikan extends Model
{
    protected $table = 'Ikans';

    protected $fillable = ['name'];

    public function fishindo()
    {
        return $this->hasMany(Fishindo::class, 'jenisikan_id');
    }
}
