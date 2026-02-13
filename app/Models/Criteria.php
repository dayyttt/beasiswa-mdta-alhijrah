<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    use HasFactory;

    protected $table = 'criteria';

    protected $fillable = [
        'code', 'name', 'type', 'weight', 'description', 'is_active'
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function ahpComparisons1()
    {
        return $this->hasMany(AhpComparison::class, 'criteria_1_id');
    }

    public function ahpComparisons2()
    {
        return $this->hasMany(AhpComparison::class, 'criteria_2_id');
    }
}
