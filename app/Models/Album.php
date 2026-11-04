<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $table = 'albuns';
     
    protected $fillable = ['artist_id', 'title', 'release_year', 'cover_image'];

    public function songs(){
    return $this->hasMany(Song::class);
    }
}
