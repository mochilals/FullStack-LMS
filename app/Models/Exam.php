<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    // ... kode yang sudah ada ...

    /**
     * Relasi ke tabel Question
     */

    protected $fillable = ['title', 'duration'];
    
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}