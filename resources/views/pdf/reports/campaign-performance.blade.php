<x-pdf.rtl-layout>
    <x-slot:title>
        {{ __('reports.campaign_performance.title') }}
    </x-slot:title>

    <x-slot:meta>
        {{ __('reports.campaign_performance.period', ['start' => $startDate, 'end' => $endDate]) }}
    </x-slot:meta>

    {{-- Campaign Overview --}}
    <div class="section">
        <h2 class="section-title">{{ __('reports.campaign_performance.overview') }}</h2>
        <div class="metrics">
            <div class="metric-card">
                <div class="metric-value">{{ $campaign->budget_formatted }}</div>
                <div class="metric-label">{{ __('reports.metrics.total_budget') }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-value">{{ $campaign->spent_formatted }}</div>
                <div class="metric-label">{{ __('reports.metrics.total_spent') }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-value">{{ $campaign->leads_count }}</div>
                <div class="metric-label">{{ __('reports.metrics.total_leads') }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-value">{{ $campaign->conversion_rate }}%</div>
                <div class="metric-label">{{ __('reports.metrics.conversion_rate') }}</div>
            </div>
        </div>
    </div>

    {{-- Performance Metrics --}}
    <div class="section">
        <h2 class="section-title">{{ __('reports.campaign_performance.metrics') }}</h2>
        <table>
            <thead>
                <tr>
                    <th>{{ __('reports.table.metric') }}</th>
                    <th>{{ __('reports.table.value') }}</th>
                    <th>{{ __('reports.table.change') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ __('reports.metrics.cost_per_lead') }}</td>
                    <td>{{ $metrics->cost_per_lead_formatted }}</td>
                    <td>{{ $metrics->cost_per_lead_change }}%</td>
                </tr>
                <tr>
                    <td>{{ __('reports.metrics.lead_quality') }}</td>
                    <td>{{ $metrics->lead_quality_score }}/10</td>
                    <td>{{ $metrics->lead_quality_change }}%</td>
                </tr>
                <tr>
                    <td>{{ __('reports.metrics.engagement_rate') }}</td>
                    <td>{{ $metrics->engagement_rate }}%</td>
                    <td>{{ $metrics->engagement_rate_change }}%</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Lead Sources --}}
    <div class="section">
        <h2 class="section-title">{{ __('reports.campaign_performance.sources') }}</h2>
        <table>
            <thead>
                <tr>
                    <th>{{ __('reports.table.source') }}</th>
                    <th>{{ __('reports.table.leads') }}</th>
                    <th>{{ __('reports.table.conversion') }}</th>
                    <th>{{ __('reports.table.cost') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leadSources as $source)
                    <tr>
                        <td>{{ __("reports.sources.$source->name") }}</td>
                        <td>{{ $source->leads_count }}</td>
                        <td>{{ $source->conversion_rate }}%</td>
                        <td>{{ $source->cost_formatted }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Recommendations --}}
    <div class="section">
        <h2 class="section-title">{{ __('reports.campaign_performance.recommendations') }}</h2>
        <ul>
            @foreach($recommendations as $recommendation)
                <li>{{ $recommendation }}</li>
            @endforeach
        </ul>
    </div>
</x-pdf.rtl-layout>
