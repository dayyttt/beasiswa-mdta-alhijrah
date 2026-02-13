<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'year', 'start_date', 'end_date', 
        'quota', 'status', 'description'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function isOpen()
    {
        return $this->status === 'open' 
            && now()->between($this->start_date, $this->end_date);
    }
}
