<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['titre', 'description', 'image', 'lien_github'];

    // Ajoute juste cette ligne si tu veux être sûr que Laravel traite bien les dates
    public $timestamps = true;
}
