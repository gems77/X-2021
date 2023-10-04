<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    use HasFactory;
    protected $primaryKey = "idFiliere";
    Protected $table = 'filieres';
    protected $fillable =[
        "nom"
    ];
}
