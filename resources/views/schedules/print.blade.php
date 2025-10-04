<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>جداول الأسابيع</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <h2>جداول الأسابيع</h2>
    <table>
        <thead>
            <tr>
                <th>المستوى</th>
                <th>المادة</th>
                <th>الأستاذ</th>
                <th>القاعة</th>
                <th>تاريخ البدء</th>
                <th>تاريخ الانتهاء</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $schedule)
            <tr>
                <td>{{ $schedule->level->name }}</td>
                <td>{{ $schedule->subject->name }}</td>
                <td>{{ $schedule->teacher->name }}</td>
                <td>{{ $schedule->room->name }}</td>
                <td>{{ $schedule->start_time }}</td>
                <td>{{ $schedule->end_time }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <button class="no-print" onclick="window.print()">طباعة الصفحة</button>
</body>

</html>