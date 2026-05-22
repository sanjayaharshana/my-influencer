<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $quotation->reference }} — {{ config('app.name', 'MyInfluence') }}</title>
    <link rel="stylesheet" href="{{ asset('css/quotation-invoice.css') }}?v={{ is_file(public_path('css/quotation-invoice.css')) ? filemtime(public_path('css/quotation-invoice.css')) : '1' }}">
    <style>
        body {
            margin: 0;
            padding: 24px;
            background: #fff;
            color: #1a1a1a;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .up-quotation-invoice {
            max-width: 720px;
            margin: 0 auto;
            border-color: #ccc;
            background: #fff;
        }
        .up-quotation-invoice-title,
        .up-quotation-invoice-dl dd {
            color: #1a1a1a;
        }
        .up-quotation-invoice-print-toolbar {
            max-width: 720px;
            margin: 0 auto 16px;
            display: flex;
            gap: 8px;
        }
        .up-quotation-invoice-print-toolbar button {
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background: #f5f5f5;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .up-quotation-invoice-print-toolbar .btn-gold {
            background: #c9a227;
            border-color: #9a7630;
            color: #111;
        }
        @media print {
            .up-quotation-invoice-print-toolbar {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="up-quotation-invoice-print-toolbar">
        <button type="button" class="btn btn-gold" onclick="window.print()">Print / Save as PDF</button>
        <button type="button" class="btn btn-outline" onclick="window.close()">Close</button>
    </div>

    @include('message::partials.quotation-invoice-body', [
        'quotation' => $quotation,
        'platformLabels' => $platformLabels,
        'showPaymentBadge' => true,
    ])

    <script>
        window.addEventListener('load', function () {
            window.setTimeout(function () { window.print(); }, 350);
        });
    </script>
</body>
</html>
