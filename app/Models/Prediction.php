<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    protected $fillable = [
        'image_path',
        'predicted_class',
        'confidence',
        'all_probabilities',
    ];

    protected $casts = [
        'all_probabilities' => 'array',
    ];
}