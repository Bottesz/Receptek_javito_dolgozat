<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recept extends Model
{
    /** @use HasFactory<\Database\Factories\ReceptFactory> */
    use HasFactory;

    protected $table='recepts';
    protected $fillable=['nev','kat_id','kep_eleresi_ut'];

    public function Kategoria(){
        return $this->belongsTo(Kategoria::class,'kat_id');
    }
}
