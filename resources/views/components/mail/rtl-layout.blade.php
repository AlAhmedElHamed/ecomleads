@props(['direction' => session('direction', 'ltr')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <style>
        /* Base */
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            direction: {{ $direction }};
            background-color: #f3f4f6;
            color: #1f2937;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            text-align: {{ $direction === 'rtl' ? 'right' : 'left' }};
        }

        .wrapper {
            margin: 0;
            padding: 0;
            width: 100%;
            -premailer-cellpadding: 0;
            -premailer-cellspacing: 0;
            -premailer-width: 100%;
        }

        .content {
            margin: 0;
            padding: 0;
            width: 100%;
            -premailer-cellpadding: 0;
            -premailer-cellspacing: 0;
            -premailer-width: 100%;
        }

        /* Header */
        .header {
            padding: 25px 0;
            text-align: center;
        }

        .header a {
            color: #1f2937;
            font-size: 19px;
            font-weight: bold;
            text-decoration: none;
        }

        /* Body */
        .body {
            margin: 0;
            padding: 0;
            width: 100%;
            -premailer-cellpadding: 0;
            -premailer-cellspacing: 0;
            -premailer-width: 100%;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .inner-body {
            margin: 0 auto;
            padding: 0;
            width: 570px;
            -premailer-cellpadding: 0;
            -premailer-cellspacing: 0;
            -premailer-width: 570px;
            background-color: #ffffff;
        }

        /* Footer */
        .footer {
            margin: 0 auto;
            padding: 0;
            text-align: center;
            width: 570px;
            -premailer-cellpadding: 0;
            -premailer-cellspacing: 0;
            -premailer-width: 570px;
        }

        /* Tables */
        .table table {
            margin: 30px auto;
            width: 100%;
            -premailer-cellpadding: 0;
            -premailer-cellspacing: 0;
            -premailer-width: 100%;
        }

        .table th {
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
            text-align: {{ $direction === 'rtl' ? 'right' : 'left' }};
        }

        .table td {
            color: #1f2937;
            font-size: 15px;
            line-height: 18px;
            padding: 10px 0;
            text-align: {{ $direction === 'rtl' ? 'right' : 'left' }};
        }

        /* Buttons */
        .button {
            border-radius: 4px;
            color: #ffffff;
            display: inline-block;
            text-decoration: none;
            -webkit-text-size-adjust: none;
            background-color: #2563eb;
            border-top: 10px solid #2563eb;
            border-right: 18px solid #2563eb;
            border-bottom: 10px solid #2563eb;
            border-left: 18px solid #2563eb;
        }

        .button-primary {
            background-color: #2563eb;
            border-top: 10px solid #2563eb;
            border-right: 18px solid #2563eb;
            border-bottom: 10px solid #2563eb;
            border-left: 18px solid #2563eb;
        }

        /* Panels */
        .panel {
            margin: 0 0 21px;
        }

        .panel-content {
            background-color: #f3f4f6;
            padding: 16px;
        }

        .panel-item {
            padding: 0;
        }

        .panel-item p:last-of-type {
            margin-bottom: 0;
            padding-bottom: 0;
        }

        /* RTL Specific */
        [dir="rtl"] .button {
            text-align: center;
        }

        [dir="rtl"] .header,
        [dir="rtl"] .footer {
            text-align: center;
        }

        [dir="rtl"] .content,
        [dir="rtl"] .wrapper,
        [dir="rtl"] .body {
            direction: rtl;
        }

        [dir="rtl"] .panel-content {
            text-align: right;
        }
    </style>
</head>
<body>
    <table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table class="content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
                    <!-- Header -->
                    <tr>
                        <td class="header">
                            {{ $header ?? '' }}
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td class="body">
                            <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td class="content-cell">
                                        {{ $slot }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td>
                            <table class="footer" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td class="content-cell" align="center">
                                        {{ $footer ?? '' }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
