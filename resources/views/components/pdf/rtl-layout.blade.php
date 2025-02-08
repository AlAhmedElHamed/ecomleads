<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') . ' ' . __('Report') }}</title>
    <style>
        @font-face {
            font-family: 'Cairo';
            src: url('{{ storage_path('fonts/Cairo-Regular.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }};
            line-height: 1.6;
            color: #1f2937;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .logo {
            max-width: 200px;
            margin-bottom: 15px;
        }

        .report-title {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
            color: #111827;
        }

        .report-meta {
            margin-top: 10px;
            color: #6b7280;
            font-size: 14px;
        }

        .content {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th {
            background-color: #f3f4f6;
            padding: 12px;
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
            font-weight: bold;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            color: #1f2937;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
        }

        .metrics {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin: 20px 0;
        }

        .metric-card {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            margin: 10px;
            text-align: center;
            flex: 1;
            min-width: 150px;
        }

        .metric-value {
            font-size: 24px;
            font-weight: bold;
            color: #111827;
            margin: 10px 0;
        }

        .metric-label {
            color: #6b7280;
            font-size: 14px;
        }

        .chart-container {
            margin: 30px 0;
            padding: 20px;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .section {
            margin: 30px 0;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }

        /* RTL specific styles */
        [dir="rtl"] {
            text-align: right;
        }

        [dir="rtl"] .metric-card {
            float: right;
        }

        [dir="rtl"] .chart-container {
            direction: ltr; /* Charts should always be LTR */
        }

        /* Print specific styles */
        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }

            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        @if(isset($logo))
            <img src="{{ $logo }}" alt="{{ config('app.name') }}" class="logo">
        @endif
        <h1 class="report-title">{{ $title ?? '' }}</h1>
        <div class="report-meta">
            {{ $meta ?? '' }}
        </div>
    </div>

    <div class="content">
        {{ $slot }}
    </div>

    <div class="footer">
        <p>{{ __('Generated on') }}: {{ now()->format('Y-m-d H:i:s') }}</p>
        <p>{{ config('app.name') }} © {{ date('Y') }}</p>
    </div>
</body>
</html>
