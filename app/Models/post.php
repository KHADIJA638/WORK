<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class post extends Model
{
    use HasFactory;
    
    
protected $table = 'posts';

    // Les colonnes autorisées pour l’insertion en masse
    protected $fillable = ['title', 'content', 'author', 'status'];
}
