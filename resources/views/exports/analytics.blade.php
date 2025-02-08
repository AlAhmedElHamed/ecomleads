<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Analytics Export</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .section {
            margin-bottom: 40px;
        }
        .section-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #2d3748;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .date-range {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Analytics Report</h1>
            <div class="date-range">
                {{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}
            </div>
        </div>

        @if(isset($data['quality_metrics']))
        <div class="section">
            <h2 class="section-title">Lead Quality Metrics</h2>
            <table>
                <thead>
                    <tr>
                        <th>Quality Level</th>
                        <th>Count</th>
                        <th>Percentage</th>
                        <th>Average Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['quality_metrics']['distribution'] as $level => $metrics)
                    <tr>
                        <td>{{ ucfirst($level) }}</td>
                        <td>{{ $metrics['count'] }}</td>
                        <td>{{ $metrics['percentage'] }}%</td>
                        <td>{{ $metrics['average_score'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        @if(isset($data['trends']))
        <div class="section">
            <h2 class="section-title">Quality Trends</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Hot Leads</th>
                        <th>Warm Leads</th>
                        <th>Cold Leads</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['trends'] as $date => $trends)
                    <tr>
                        <td>{{ $date }}</td>
                        <td>{{ $trends['hot']['count'] ?? 0 }}</td>
                        <td>{{ $trends['warm']['count'] ?? 0 }}</td>
                        <td>{{ $trends['cold']['count'] ?? 0 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        @if(isset($data['rules']))
        <div class="section">
            <h2 class="section-title">Top Performing Rules</h2>
            <table>
                <thead>
                    <tr>
                        <th>Rule Name</th>
                        <th>Matches</th>
                        <th>Total Score</th>
                        <th>Average Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['rules'] as $rule)
                    <tr>
                        <td>{{ $rule['rule_name'] }}</td>
                        <td>{{ $rule['matches'] }}</td>
                        <td>{{ $rule['total_score'] }}</td>
                        <td>{{ $rule['average_score'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        @if(isset($data['campaign_comparison']))
        <div class="section">
            <h2 class="section-title">Campaign Quality Comparison</h2>
            <table>
                <thead>
                    <tr>
                        <th>Campaign</th>
                        <th>Total Leads</th>
                        <th>Average Score</th>
                        <th>Hot %</th>
                        <th>Warm %</th>
                        <th>Cold %</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['campaign_comparison'] as $campaign)
                    <tr>
                        <td>{{ $campaign['campaign_name'] }}</td>
                        <td>{{ $campaign['total_leads'] }}</td>
                        <td>{{ $campaign['average_score'] }}</td>
                        <td>{{ $campaign['quality_distribution']['hot'] ?? 0 }}%</td>
                        <td>{{ $campaign['quality_distribution']['warm'] ?? 0 }}%</td>
                        <td>{{ $campaign['quality_distribution']['cold'] ?? 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</body>
</html>
