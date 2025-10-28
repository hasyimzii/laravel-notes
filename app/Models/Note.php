<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Note extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'reminder_time',
    ];

    protected $casts = [
        'reminder_time' => 'datetime',
    ];

    public $appends = [
        'image_url',
    ];

    public function imageUrl() : Attribute 
    {
        return Attribute::make(
            get: fn() => storageAsset($this->image),
        );
    }

    public function noteUsers()
    {
        return $this->hasMany(NoteUser::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'note_users');
    }
}
