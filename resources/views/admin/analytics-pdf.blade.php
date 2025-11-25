<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Engagement Analytics Report</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1, h2, h3, h4 {
            margin: 0 0 10px 0;
        }

        .mb-1 { margin-bottom: 4px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 12px; }
        .mb-4 { margin-bottom: 16px; }

        .text-right { text-align: right; }
        .small-text { font-size: 10px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
        }

        th {
            background-color: #f0f0f0;
        }

        .section-divider {
            border-top: 2px solid #999;
            margin: 12px 0;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }

        .badge-success { background-color: #d1e7dd; color: #0f5132; }
        .badge-info { background-color: #cff4fc; color: #055160; }
        .badge-warning { background-color: #fff3cd; color: #664d03; }
        .badge-danger { background-color: #f8d7da; color: #842029; }

        .heatmap-cell {
            font-size: 9px;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Engagement Analytics Report</h1>
    <p class="small-text mb-3">Generated on: {{ now()->format('F d, Y H:i:s') }}</p>

    <h3 class="mb-1">Event Engagement Overview</h3>
    <table class="mb-3">
        <tbody>
            <tr>
                <th style="width: 35%;">Total Events</th>
                <td>{{ $totalEvents }}</td>
            </tr>
            <tr>
                <th>Total Attendees</th>
                <td>{{ $totalAttendees }}</td>
            </tr>
            <tr>
                <th>Average Attendees per Event</th>
                <td>{{ $avgAttendeesPerEvent }}</td>
            </tr>
            <tr>
                <th>Most Active Organization</th>
                <td>
                    @if($mostActiveOrg)
                        {{ $mostActiveOrg->name }} ({{ $mostActiveOrg->events_count }} events)
                    @else
                        N/A
                    @endif
                </td>
            </tr>
            <tr>
                <th>Least Active Organization</th>
                <td>
                    @if($leastActiveOrg)
                        {{ $leastActiveOrg->name }} ({{ $leastActiveOrg->events_count }} events)
                    @else
                        N/A
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="section-divider"></div>

    <h3 class="mb-1">Participation Trends (Last 12 Months)</h3>
    <table class="mb-3">
        <thead>
            <tr>
                <th>Month</th>
                <th class="text-right">Attendance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($participationTrends as $row)
                <tr>
                    <td>
                        @php
                            $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $row['month'])->format('M Y');
                        @endphp
                        {{ $monthLabel }}
                    </td>
                    <td class="text-right">{{ $row['count'] }}</td>
                </tr>
            @endforeach
            @if($participationTrends === [] || count($participationTrends) === 0)
                <tr>
                    <td colspan="2">No participation data for the last 12 months.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <h4 class="mb-1">Peak Engagement by Month (Current Year)</h4>
    <table class="mb-3">
        <thead>
            <tr>
                <th>Month</th>
                <th class="text-right">Attendees</th>
            </tr>
        </thead>
        <tbody>
            @php
                $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            @endphp
            @foreach($peakEngagementByMonth as $index => $count)
                <tr>
                    <td>{{ $months[$index] }}</td>
                    <td class="text-right">{{ $count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-divider"></div>

    <h3 class="mb-1">Engagement by Event Type</h3>
    <table class="mb-3">
        <thead>
            <tr>
                <th>Event Type</th>
                <th class="text-right">Events</th>
            </tr>
        </thead>
        <tbody>
            @forelse($engagementByType as $row)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $row->type)) }}</td>
                    <td class="text-right">{{ $row->count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No event data available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3 class="mb-1">Organization Engagement Levels (Top 10)</h3>
    <table class="mb-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Organization</th>
                <th class="text-right">Events Organized</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orgEngagementLevels as $index => $org)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $org->name }}</td>
                    <td class="text-right">{{ $org->events_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No organizations found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-divider"></div>

    <h3 class="mb-1">User Segment Engagement</h3>
    <table class="mb-3">
        <thead>
            <tr>
                <th>User Segment</th>
                <th class="text-right">Participations</th>
                <th class="text-right">Percentage</th>
            </tr>
        </thead>
        <tbody>
            @forelse($userSegmentPercentages as $role => $data)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $role)) }}</td>
                    <td class="text-right">{{ $data['count'] }}</td>
                    <td class="text-right">{{ $data['percentage'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No user segment participation recorded.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-divider"></div>

    <h3 class="mb-1">Top Performing Events</h3>
    <table class="mb-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Event Name</th>
                <th>Organization</th>
                <th class="text-right">Attendees</th>
                <th class="text-right">Sponsors</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topEvents as $index => $event)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $event['name'] }}</td>
                    <td>{{ $event['organization'] }}</td>
                    <td class="text-right">{{ $event['attendees'] }}</td>
                    <td class="text-right">{{ $event['sponsors'] }}</td>
                    <td>{{ ucfirst($event['status']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No events found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3 class="mb-1">Low Engagement Events</h3>
    <table class="mb-3">
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th class="text-right">Attendees</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lowEngagementEvents as $event)
                <tr>
                    <td>{{ $event->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</td>
                    <td class="text-right">{{ $event->participants_count }}</td>
                    <td>{{ ucfirst($event->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No low engagement events. Great job!</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-divider"></div>

    <h3 class="mb-1">Sponsorship Analytics</h3>
    <table class="mb-2">
        <tbody>
            <tr>
                <th style="width: 35%;">Total Sponsorship Amount</th>
                <td>₱{{ number_format($totalSponsorship, 2) }}</td>
            </tr>
            <tr>
                <th>Most Sponsored Event</th>
                <td>
                    @if($mostSponsoredEvent)
                        {{ $mostSponsoredEvent->title }} (₱{{ number_format($mostSponsoredEvent->sponsorships_sum_amount, 2) }})
                    @else
                        N/A
                    @endif
                </td>
            </tr>
            <tr>
                <th>QR-based Sponsorship</th>
                <td>₱{{ number_format($qrVsCashSponsorship['qr'], 2) }}</td>
            </tr>
            <tr>
                <th>Cash Sponsorship</th>
                <td>₱{{ number_format($qrVsCashSponsorship['cash'], 2) }}</td>
            </tr>
        </tbody>
    </table>

    <h4 class="mb-1">Top Sponsors</h4>
    <table class="mb-3">
        <thead>
            <tr>
                <th>Sponsor Name</th>
                <th class="text-right">Events</th>
                <th class="text-right">Total Amount (₱)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topSponsors as $sponsor)
                <tr>
                    <td>{{ $sponsor->sponsor_name }}</td>
                    <td class="text-right">{{ $sponsor->count }}</td>
                    <td class="text-right">{{ number_format($sponsor->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No sponsor data available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h4 class="mb-1">Sponsorship Trend (Last 12 Months)</h4>
    <table class="mb-3">
        <thead>
            <tr>
                <th>Month</th>
                <th class="text-right">Total Sponsorship (₱)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sponsorshipTrend as $row)
                <tr>
                    <td>
                        @php
                            $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $row['month'])->format('M Y');
                        @endphp
                        {{ $monthLabel }}
                    </td>
                    <td class="text-right">{{ number_format($row['total'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No sponsorship trend data available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-divider"></div>

    <h3 class="mb-1">Activity Heatmap (Events by Day & Hour)</h3>
    <table>
        <thead>
            <tr>
                <th>Day</th>
                @for($hour = 0; $hour < 24; $hour++)
                    <th class="heatmap-cell">{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @php
                $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                $maxActivity = 0;
                foreach($activityHeatmap as $dayData) {
                    if (!empty($dayData)) {
                        $maxActivity = max($maxActivity, max($dayData));
                    }
                }
            @endphp
            @foreach([1,2,3,4,5,6,7] as $dayNum)
                <tr>
                    <td><strong>{{ $days[$dayNum - 1] }}</strong></td>
                    @for($hour = 0; $hour < 24; $hour++)
                        @php
                            $count = $activityHeatmap[$dayNum][$hour] ?? 0;
                            $intensity = $maxActivity > 0 ? ($count / $maxActivity) : 0;
                            $bg = $count > 0 ? (255 - intval(155 * $intensity)) : 248; // simple grayscale
                            $bgColor = "rgb(".$bg.",".$bg.",255)";
                        @endphp
                        <td class="heatmap-cell" style="background-color: {{ $count > 0 ? $bgColor : '#f8f9fa' }};">
                            {{ $count > 0 ? $count : '' }}
                        </td>
                    @endfor
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
