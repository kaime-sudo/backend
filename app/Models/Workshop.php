<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'date',
        'location',
        'max_participants',
        'language',
        'is_public',
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_public' => 'boolean',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function registeredUsers()
    {
        return $this->belongsToMany(User::class, 'registrations')
                    ->withPivot('status')
                    ->withTimestamps();
    }

    public function getAvailableSpotsAttribute()
    {
        return $this->max_participants - $this->registrations()
            ->where('status', 'confirmé')
            ->count();
    }

    public function isFull()
    {
        return $this->available_spots <= 0;
    }
    // app/Models/Workshop.php

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }
}