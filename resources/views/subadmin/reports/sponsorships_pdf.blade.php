<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sponsorship & Donation Report - {{ $organization->name }}</title>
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
            border-bottom: 3px solid #ffc107;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #ffc107;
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
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #ffc107;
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
            background: #fff3cd;
            border: 1px solid #ffc107;
        }
        
        .summary-item h3 {
            margin: 0;
            color: #856404;
            font-size: 20px;
        }
        
        .summary-item p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 11px;
        }
        
        .breakdown-section {
            margin-bottom: 30px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .breakdown-section h3 {
            color: #856404;
            margin-top: 0;
        }
        
        .breakdown-item {
            display: inline-block;
            width: 48%;
            padding: 10px;
            margin: 5px 0;
            background: white;
            border-left: 3px solid #ffc107;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th {
            background-color: #ffc107;
            color: #333;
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
        
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .badge-info {
            background-color: #17a2b8;
            color: white;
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
        <h2>Sponsorship & Donation Report</h2>
        <p style="margin: 10px 0 0 0; color: #666;">Generated on {{ now()->format('F d, Y h:i A') }}</p>
    </div>

    @if(!empty($filters['start_date']) || !empty($filters['end_date']) || !empty($filters['status']))
    <div class="info-section">
        <strong>Applied Filters:</strong>
        @if(!empty($filters['start_date']))
            <p>Start Date: {{ \Carbon\Carbon::parse($filters['start_date'])->format('M d, Y') }}</p>
        @endif
        @if(!empty($filters['end_date']))
            <p>End Date: {{ \Carbon\Carbon::parse($filters['end_date'])->format('M d, Y') }}</p>
        @endif
        @if(!empty($filters['status']))
            <p>Status: {{ ucfirst($filters['status']) }}</p>
        @endif
    </div>
    @endif

    <div class="summary-grid">
        <div class="summary-item">
            <h3>₱{{ number_format($stats['total_amount'], 2) }}</h3>
            <p>Total Amount</p>
        </div>
        <div class="summary-item">
            <h3>{{ $stats['total_sponsors'] }}</h3>
            <p>Total Sponsors</p>
        </div>
        <div class="summary-item">
            <h3>₱{{ number_format($stats['qr_donations'], 2) }}</h3>
            <p>QR Donations</p>
        </div>
        <div class="summary-item">
            <h3>₱{{ number_format($stats['cash_donations'], 2) }}</h3>
            <p>Cash Donations</p>
        </div>
    </div>

    <div class="breakdown-section">
        <h3>Donation Breakdown</h3>
        <div class="breakdown-item">
            <strong>QR Code Donations:</strong> ₱{{ number_format($stats['qr_donations'], 2) }}
            <br>
            <small>{{ $stats['total_amount'] > 0 ? round(($stats['qr_donations'] / $stats['total_amount']) * 100, 1) : 0 }}% of total</small>
        </div>
        <div class="breakdown-item" style="float: right;">
            <strong>Cash Donations:</strong> ₱{{ number_format($stats['cash_donations'], 2) }}
            <br>
            <small>{{ $stats['total_amount'] > 0 ? round(($stats['cash_donations'] / $stats['total_amount']) * 100, 1) : 0 }}% of total</small>
        </div>
        <div style="clear: both;"></div>
    </div>

    <h3 style="color: #856404; margin-bottom: 15px;">Detailed Sponsorship Records</h3>
    
    <table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Sponsor</th>
                <th style="text-align: right;">Amount</th>
                <th>Type</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sponsorships as $sponsorship)
                <tr>
                    <td>{{ $sponsorship->event->title }}</td>
                    <td>{{ $sponsorship->user->name ?? 'Anonymous' }}</td>
                    <td style="text-align: right;"><strong>₱{{ number_format($sponsorship->amount, 2) }}</strong></td>
                    <td>
                        @if($sponsorship->type == 'qr_code')
                            <span class="badge badge-info">QR Code</span>
                        @else
                            <span class="badge badge-warning">Cash</span>
                        @endif
                    </td>
                    <td>
                        @if($sponsorship->status == 'confirmed')
                            <span class="badge badge-success">Confirmed</span>
                        @elseif($sponsorship->status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @else
                            <span class="badge badge-danger">Cancelled</span>
                        @endif
                    </td>
                    <td>{{ $sponsorship->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">No sponsorship data available.</td>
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
