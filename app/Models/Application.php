<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id', 'student_id', 'status', 'application_date', 'notes'
    ];

    protected $casts = [
        'application_date' => 'date',
    ];

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
}
