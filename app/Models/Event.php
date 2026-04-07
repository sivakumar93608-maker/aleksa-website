<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'event_date',
        'location',
        'type',
        'banner_image',
        'capacity',
        'user_id',
        'published',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function registrationCount()
    {
        return $this->registrations()->count();
    }
}
