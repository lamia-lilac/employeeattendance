<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'total_hours',
        'status'
    ];

    // Each attendance belongs to one employee
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
