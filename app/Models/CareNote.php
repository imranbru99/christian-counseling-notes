<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareNote extends Model
{
    protected $table = 'care_notes';

    protected $fillable = ['theme_word', 'met_on', 'next_on', 'counselor', 'confidential', 'session_no', 'care_note'];

    protected $casts = ['met_on' => 'date', 'next_on' => 'date', 'confidential' => 'boolean'];
}
