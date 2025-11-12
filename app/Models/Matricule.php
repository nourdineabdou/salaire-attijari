<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matricule extends Model
{
    use HasFactory;
    protected $fillable = [
        'matricule',
        'compte',
        'regles_salaire_id',
    ];

    public function reglesSalaire()
    {
        return $this->belongsTo(ReglesSalaire::class);
    }
}
