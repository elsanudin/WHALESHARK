@extends('layouts.app1')
<!DOCTYPE html>
<html>
<head>
    <title>Kalender Hiu</title>

    <style>
        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            max-width: 500px;
            margin: 50px auto;
        }

        .day {
            background: #f5f5f5;
            border-radius: 10px;
            padding: 10px;
            height: 80px;
            position: relative;
        }

        .date {
            font-weight: bold;
        }

        .badge {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #1976d2;
            color: white;
            font-size: 12px;
            padding: 3px 6px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<h2 style="text-align:center;">📅 Kalender Kemunculan Hiu</h2>

<div class="calendar">
    @for ($i = 1; $i <= 30; $i++)
        @php
            $tanggal = "2026-04-" . str_pad($i, 2, '0', STR_PAD_LEFT);
            $jumlah = $data[$tanggal] ?? 0;
        @endphp

        <div class="day">
            <span class="date">{{ $i }}</span>

            @if($jumlah > 0)
                <div class="badge">{{ $jumlah }} 🦈</div>
            @endif
        </div>
    @endfor
</div>

</body>
</html>