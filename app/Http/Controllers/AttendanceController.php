<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{
   

public function index(Request $request)
{
    $month = $request->month ?? now()->month;
    $year = $request->year ?? now()->year;

    $employees = Employee::with(['attendances' => function ($query) use ($month, $year) {
        $query->whereMonth('date', $month)
              ->whereYear('date', $year);
    }])->get();

    return view('attendance', compact('employees', 'month', 'year'));
}

    public function checkIn($id)
    {
        $today = Carbon::today();

        $exists = Attendance::where('employee_id', $id)
            ->whereDate('date', $today)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Already checked in today');
        }

       $now = Carbon::now();

$status = $now->format('H:i:s') > '09:30:00'
    ? 'Late'
    : 'On Time';

Attendance::create([
    'employee_id' => $id,
    'date' => $today,
    'check_in' => $now->format('H:i:s'),
    'status' => $status
]);

        return back()->with('success', 'Checked in successfully');
    }

    public function checkOut($id)
    {
        $attendance = Attendance::where('employee_id', $id)
            ->whereDate('date', today())
            ->first();

        if (!$attendance) {
            return back()->with('error', 'No check-in found today');
        }

        $checkIn = Carbon::parse($attendance->check_in);
        $checkOut = Carbon::now();

        if ($checkOut <= $checkIn) {
            return back()->with('error', 'Check-out must be after check-in');
        }

        $totalSeconds = $checkIn->diffInSeconds($checkOut);
$totalHours = round($totalSeconds / 3600, 2);
        $attendance->update([
            'check_out' => $checkOut->format('H:i:s'),
            'total_hours' => $totalHours
        ]);

        return back()->with('success', 'Checked out successfully');
    }
}
