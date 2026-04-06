<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Penting
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Penting

class Question extends Model
{
    // Tambahkan baris ini untuk mengizinkan input data
    protected $fillable = ['exam_id', 'question_text'];

    public function options()
    {
        return $this->hasMany(Option::class);
    }
}