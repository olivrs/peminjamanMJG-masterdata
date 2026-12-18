<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $hal }} &middot; PT Medquest Jaya Global</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            border-radius: 0 !important;
        }
        body {
            background: #f4f6f9;
            font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 16px;
        }
        .qr-card {
            background: #ffffff;
            border: 1px solid #d8dee4;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            padding: 32px 24px;
            text-align: center;
            max-width: 420px;
            width: 100%;
            border-top: 4px solid #2b579a;
        }
        .qr-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .qr-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 20px;
        }
        .qr-box {
            background: #ffffff;
            padding: 14px;
            display: inline-block;
            border: 2px dashed #cbd5e1;
            margin-bottom: 18px;
        }
        .qr-box img {
            display: block;
            width: 210px;
            height: 210px;
            max-width: 100%;
        }
        .qr-desc {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.55;
            margin-bottom: 22px;
        }
        .badge-timer {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 14px;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .btn-print-qr { display: none !important; }
            .qr-card { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="qr-card">
        <div class="badge-timer">Check-In Deadline: 10 Minutes from Start Time</div>
        <div class="qr-title">{{ $room->nama_ruangan }}</div>
        <div class="qr-subtitle">PT Medquest Jaya Global &middot; Capacity: {{ (int) $room->kapasitas }} People</div>

        <div class="qr-box">
            @php
                $scanUrl = route('rooms.scan_qr', ['roomKey' => $room->room_qr_key]);
                $qrApi = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($scanUrl);
            @endphp
            <img src="{{ $qrApi }}" alt="Room QR Code" />
        </div>

        <div class="qr-desc">
            <strong>Scan this QR code when arriving at the room.</strong><br>
            If check-in is not completed within 10 minutes after the scheduled start time, the system automatically cancels the booking so the room remains available for other colleagues.
        </div>

        <a href="javascript:window.print()" class="btn btn-primary btn-block btn-print-qr" style="background:#2b579a; border-color:#2b579a;">Print Door QR Code</a>
    </div>
</body>
</html>
