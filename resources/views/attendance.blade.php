<!DOCTYPE html>
<html>
<head>
    <title>Attendance System</title>
    <head>
    <title>Attendance System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #2c3e50;
            color: white;
        }

        button {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-checkin {
            background-color: #27ae60;
            color: white;
        }

        .btn-checkout {
            background-color: #e74c3c;
            color: white;
        }

        .btn-view {
            background-color: #3498db;
            color: white;
        }

        .details-row {
            display: none;
            background-color: #f9f9f9;
        }

        .late {
            color: red;
            font-weight: bold;
        }

        .ontime {
            color: green;
            font-weight: bold;
        }

        .total-hours {
            font-weight: bold;
        }
    </style>
</head>
</head>
<body>

<h2>Attendance System</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
@endif

<h3>Filter By Month</h3>

<form method="GET" action="/">
    <label>Month:</label>
    <select name="month">
        @for($m = 1; $m <= 12; $m++)
            <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
            </option>
        @endfor
    </select>

    <label>Year:</label>
    <select name="year">
        @for($y = now()->year; $y >= now()->year - 5; $y--)
            <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
                {{ $y }}
            </option>
        @endfor
    </select>

    <button type="submit">Filter</button>
</form>

<hr>

<table>
    <tr>
        <th>Employee</th>
        <th>Total Hours</th>
        <th>Actions</th>
        <th>Details</th>
    </tr>

@foreach($employees as $employee)

    @php
        $totalHours = $employee->attendances->sum('total_hours');
    @endphp

    <tr>
        <td>{{ $employee->name }}</td>

        <td class="total-hours">
            {{ number_format($totalHours, 2) }} hrs
        </td>

        <td>
            <form action="/check-in/{{ $employee->id }}" method="POST" style="display:inline;">
                @csrf
                <button class="btn-checkin">Check In</button>
            </form>

            <form action="/check-out/{{ $employee->id }}" method="POST" style="display:inline;">
                @csrf
                <button class="btn-checkout">Check Out</button>
            </form>
        </td>

        <td>
            <button class="btn-view" onclick="toggleDetails({{ $employee->id }})">
                View Details
            </button>
        </td>
    </tr>

    <tr id="details{{ $employee->id }}" class="details-row">
        <td colspan="4">
            @if($employee->attendances->count())
                @foreach($employee->attendances as $attendance)
                    <div>
                        {{ $attendance->date }} |
                        {{ $attendance->check_in }} -
                        {{ $attendance->check_out ?? '—' }} |
                        {{ $attendance->total_hours ?? '—' }} hrs |
                        <span class="{{ $attendance->status == 'Late' ? 'late' : 'ontime' }}">
                            {{ $attendance->status }}
                        </span>
                    </div>
                @endforeach
            @else
                No records found.
            @endif
        </td>
    </tr>

@endforeach

</table>

<script>
    function toggleDetails(id) {
        var row = document.getElementById("details" + id);

        if (row.style.display === "table-row") {
            row.style.display = "none";
        } else {
            row.style.display = "table-row";
        }
    }
</script>
</body>
</html>