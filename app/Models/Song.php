<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
   protected $fillable = ['albuns_id', 'title', 'is_explict', 'durations_seconds', 'track_number', 'audio_path'];

   public function albuns()
   {
      return $this->belongsTo(Album::class);
   }

   public function playlists()
   {
      return $this->belongsToMany(Playlist::class);
   }
}
