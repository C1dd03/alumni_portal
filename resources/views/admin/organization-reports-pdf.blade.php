<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Organization Performance Reports</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1, h2, h3 {
            margin: 0 0 10px 0;
        }

        .text-right {
            text-align: right;
        }

        .mb-1 {
            margin-bottom: 4px;
        }

        .mb-2 {
            margin-bottom: 8px;
        }

        .mb-3 {
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
        }

        th {
            background-color: #f0f0f0;
        }

        .summary-table th {
            width: 40%;
        }

        .small-text {
            font-size: 10px;
        }
    </style>
</head>
<body>
    <h1>Organization Performance Reports</h1>
    <p class="mb-2 small-text">
        Generated on: {{ now()->format('F d, Y H:i:s') }}
    </p>

    @if(!empty($filters))
        <h3 class="mb-1">Applied Filters</h3>
        <table class="summary-table mb-3">
            <tbody>
                @if(!empty($filters['status']))
                    <tr>
                        <th>Status</th>
                        <td>{{ ucfirst($filters['status']) }}</td>
                    </tr>
                @endif
                @if(!empty($filters['date_range']))
                    <tr>
                        <th>Date Range</th>
                        <td>{{ ucfirst($filters['date_range']) }}</td>
                    </tr>
                @endif
                @if(!empty($filters['event_category']))
                    <tr>
                        <th>Event Category</th>
                        <td>{{ ucfirst($filters['event_category']) }}</td>
                    </tr>
                @endif
                @if(!empty($filters['funding_type']))
                    <tr>
                        <th>Funding Type</th>
                        <td>{{ $filters['funding_type'] === 'qr_code' ? 'QR Code' : 'Cash' }}</td>
                    </tr>
                @endif
                @if(!empty($filters['attendance_level']))
                    <tr>
                        <th>Attendance Level</th>
                        <td>
                            @if($filters['attendance_level'] === 'high')
                                High (>50)
                            @elseif($filters['attendance_level'] === 'medium')
                                Medium (20-50)
                            @elseif($filters['attendance_level'] === 'low')
                                Low (<20)
                            @else
                                {{ ucfirst($filters['attendance_level']) }}
                            @endif
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endif

    <h3 class="mb-1">Summary</h3>
    <table class="summary-table mb-3">
        <tbody>
            <tr>
                <th>Total Organizations</th>
                <td>{{ $totalOrganizations }}</td>
            </tr>
            <tr>
                <th>Total Events</th>
                <td>{{ $totalEvents }}</td>
            </tr>
            <tr>
                <th>Total Attendance</th>
                <td>{{ $totalAttendance }}</td>
            </tr>
            <tr>
                <th>Total Funds</th>
                <td>₱{{ number_format($totalFunds, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <h3 class="mb-1">Organization Overview</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 4%;">#</th>
                <th style="width: 24%;">Organization Name</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;" class="text-right">Members</th>
                <th style="width: 10%;" class="text-right">Events</th>
                <th style="width: 12%;" class="text-right">Attendance</th>
                <th style="width: 15%;" class="text-right">Total Funds (₱)</th>
                <th style="width: 15%;" class="text-right">Performance Score</th>
            </tr>
        </thead>
        <tbody>
            @forelse($organizations as $index => $org)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $org->name }}</td>
                    <td>{{ ucfirst($org->status) }}</td>
                    <td class="text-right">{{ $org->members_count }}</td>
                    <td class="text-right">{{ $org->events_count }}</td>
                    <td class="text-right">{{ $org->total_attendance }}</td>
                    <td class="text-right">{{ number_format($org->total_funds, 2) }}</td>
                    <td class="text-right">{{ number_format($org->performance_score, 1) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No organizations found for the selected filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
