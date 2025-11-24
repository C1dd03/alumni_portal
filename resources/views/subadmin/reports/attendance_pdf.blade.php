<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Event Attendance Report - {{ $organization->name }}</title>
    <style>
        @page {
            margin: 2cm;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
        }
        
        .header h2 {
            color: #666;
            margin: 5px 0;
            font-size: 18px;
            font-weight: normal;
        }
        
        .info-section {
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        
        .info-section p {
            margin: 5px 0;
        }
        
        .summary-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        
        .summary-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 15px;
            background: #e9ecef;
            border: 1px solid #dee2e6;
        }
        
        .summary-item h3 {
            margin: 0;
            color: #007bff;
            font-size: 24px;
        }
        
        .summary-item p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 11px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th {
            background-color: #007bff;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
        }
        
        td {
            padding: 10px 8px;
            border-bottom: 1px solid #dee2e6;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
        }
        
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #dee2e6;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $organization->name }}</h1>
        <h2>Event Attendance Report</h2>
        <p style="margin: 10px 0 0 0; color: #666;">Generated on {{ now()->format('F d, Y h:i A') }}</p>
    </div>

    @if(!empty($filters['start_date']) || !empty($filters['end_date']) || !empty($filters['event_type']))
    <div class="info-section">
        <strong>Applied Filters:</strong>
        @if(!empty($filters['start_date']))
            <p>Start Date: {{ \Carbon\Carbon::parse($filters['start_date'])->format('M d, Y') }}</p>
        @endif
        @if(!empty($filters['end_date']))
            <p>End Date: {{ \Carbon\Carbon::parse($filters['end_date'])->format('M d, Y') }}</p>
        @endif
        @if(!empty($filters['event_type']))
            <p>Event Type: {{ ucfirst($filters['event_type']) }}</p>
        @endif
    </div>
    @endif

    <div class="summary-grid">
        <div class="summary-item">
            <h3>{{ $summary['total_events'] }}</h3>
            <p>Total Events</p>
        </div>
        <div class="summary-item">
            <h3>{{ $summary['total_registered'] }}</h3>
            <p>Total Registered</p>
        </div>
        <div class="summary-item">
            <h3>{{ $summary['total_attended'] }}</h3>
            <p>Total Attended</p>
        </div>
        <div class="summary-item">
            <h3>{{ $summary['average_rate'] }}%</h3>
            <p>Avg. Attendance Rate</p>
        </div>
    </div>

    <h3 style="color: #007bff; margin-bottom: 15px;">Detailed Attendance Records</h3>
    
    <table>
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th style="text-align: center;">Registered</th>
                <th style="text-align: center;">Attended</th>
                <th style="text-align: center;">Absent</th>
                <th style="text-align: center;">Late</th>
                <th style="text-align: center;">Rate</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendanceData as $data)
                <tr>
                    <td>{{ $data['event']->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($data['event']->event_date)->format('M d, Y') }}</td>
                    <td style="text-align: center;">{{ $data['registered'] }}</td>
                    <td style="text-align: center;"><span class="badge badge-success">{{ $data['attended'] }}</span></td>
                    <td style="text-align: center;"><span class="badge badge-danger">{{ $data['absent'] }}</span></td>
                    <td style="text-align: center;"><span class="badge badge-warning">{{ $data['late'] }}</span></td>
                    <td style="text-align: center;"><strong>{{ $data['rate'] }}%</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #999;">No attendance data available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>This is a computer-generated report from {{ $organization->name }} Alumni Portal System.</p>
        <p>Report generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>
    </div>
</body>
</html>
