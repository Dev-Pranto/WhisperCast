<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TranscriptionJob extends Model
{
    protected $fillable = ['media_file_id', 'status', 'progress_percentage', 'transcribed_text', 'summary'];

    public function mediaFile()
    {
        return $this->belongsTo(MediaFile::class);
    }
}