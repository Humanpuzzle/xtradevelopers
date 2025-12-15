<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'limit',
        'starts_at',
        'image_path',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
    ];

    public function eventRegistrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
}
