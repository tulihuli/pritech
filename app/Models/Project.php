<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'name', 
        'description', 
        'start_date', 
        'deadline'
    ];

    // A project belongs to a user / creator (Bonus Policy)
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // One-to-many relationship with Issues (Core)
    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class);
    }
}