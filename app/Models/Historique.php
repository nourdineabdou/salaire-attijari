<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Auth\User;

class Historique extends Model
{
    use HasFactory;
    public function user()
	{
		return $this->belongsTo(User::class , 'user_id');
	}

    public function reglesSalaire()
	{
		return $this->belongsTo(ReglesSalaire::class);
	}
}
