<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteUser extends Model
{
    protected $fillable = [
        'title',
        'note_id',
        'user_id',
    ];

    public function note()
    {
        return $this->belongsTo(Note::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
