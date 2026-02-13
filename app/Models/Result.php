<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'method', 'score', 'rank', 'calculation_details'
    ];

    protected $casts = [
        'score' => 'decimal:6',
        'calculation_details' => 'array',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
