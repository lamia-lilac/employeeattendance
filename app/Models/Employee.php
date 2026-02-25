<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Attendance;   // Add this line

class Employee extends Model
{
    protected $fillable = ['name', 'email'];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}