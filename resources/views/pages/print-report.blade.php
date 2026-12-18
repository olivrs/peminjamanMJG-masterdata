<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meeting Room Booking Report - PT Medquest Jaya Global</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 15mm 15mm 15mm;
        }
        * {
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        body {
            background: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 20px;
        }
        .print-toolbar {
            background: #0f172a;
            color: #ffffff;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }
        .print-btn {
            background: #2b579a;
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .print-btn:hover {
            background: #1e3f73;
        }
        .back-btn {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 8px 16px;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }
        .back-btn:hover {
            background: rgba(255, 255, 255, 0.25);
        }
        .report-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 28px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            max-width: 1100px;
            margin: 0 auto;
        }
        .header-corp {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 3px double #2b579a;
            padding-bottom: 16px;
            margin-bottom: 18px;
        }
        .brand-name {
            font-size: 20px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.3px;
            line-height: 1.15;
        }
        .brand-sub {
            font-size: 11px;
            color: #2b579a;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-top: 3px;
        }
        .corp-info {
            text-align: right;
            font-size: 11px;
            color: #64748b;
            line-height: 1.5;
        }
        .report-title {
            text-align: center;
            margin: 16px 0 18px 0;
        }
        .report-title h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .report-title p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #64748b;
        }
        .meta-grid {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 12px;
        }
        .table-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        table.data-table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
            font-size: 11.5px;
            margin-bottom: 24px;
        }
        table.data-table th {
            background: #0f172a;
            color: #ffffff;
            text-align: left;
            padding: 10px 12px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #0f172a;
        }
        table.data-table td {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            vertical-align: top;
        }
        table.data-table tr:nth-child(even) {
            background: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-primary { background: #e0f2fe; color: #1e40af; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }
        .signature-section {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 24px;
            margin-top: 32px;
            page-break-inside: avoid;
        }
        .sig-box {
            text-align: center;
            width: 220px;
            font-size: 12px;
        }
        .sig-space { height: 60px; }
        .sig-line {
            border-bottom: 1px solid #0f172a;
            margin-bottom: 5px;
            font-weight: 700;
            color: #0f172a;
        }
        .sig-role { font-size: 11px; color: #64748b; }

        @media (max-width: 767.98px) {
            body { padding: 12px; }
            .report-card { padding: 16px; }
            .corp-info { text-align: left; }
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .print-toolbar { display: none !important; }
            .report-card { border: none; box-shadow: none; padding: 0; max-width: 100%; }
            table.data-table th {
                background: #1e293b !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <div class="print-toolbar">
        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
            <a href="{{ route('bookings.index') }}" class="back-btn">&larr; Back</a>
            <span style="font-size:13.5px; font-weight:600;">Print Preview - Meeting Room Booking Report</span>
        </div>
        <div>
            <button onclick="window.print()" class="print-btn">Print / Save as PDF</button>
        </div>
    </div>

    <div class="report-card">
        <div class="header-corp">
            <div>
                <div class="brand-name">PT MEDQUEST JAYA GLOBAL</div>
                <div class="brand-sub">Medical Equipment &amp; Healthcare Solutions</div>
            </div>
            <div class="corp-info">
                <strong>General Affairs &amp; Internal Operations</strong><br>
                Meeting Room Management &amp; Booking System<br>
                Jakarta, Indonesia
            </div>
        </div>

        @php
            $periodLabels = ['hari_ini' => 'Today', 'kemarin' => 'Yesterday', 'semua' => 'All Records'];
            $periodText = $periodLabels[$periode] ?? ucfirst(str_replace('_', ' ', $periode));
        @endphp
        <div class="report-title">
            <h2>MEETING ROOM BOOKING &amp; SCHEDULE SUMMARY</h2>
            <p>Period: <strong>{{ $periodText }}</strong></p>
        </div>

        <div class="meta-grid">
            <div><strong>Printed Date:</strong> <span>{{ $tanggal_cetak }}</span></div>
            <div><strong>Printed By:</strong> <span>{{ $dicetak_oleh }}</span></div>
            <div><strong>Total Records:</strong> <span>{{ $peminjaman->count() }} Booking(s)</span></div>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 35px; text-align:center;">No</th>
                        <th style="width: 90px;">Booking ID</th>
                        <th style="width: 140px;">Meeting Schedule</th>
                        <th style="width: 130px;">Room</th>
                        <th>Agenda / Notes</th>
                        <th style="width: 160px;">Requester / Dept</th>
                        <th style="width: 95px; text-align:center;">Status</th>
                        <th style="width: 105px; text-align:center;">Check-In</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($peminjaman->isEmpty())
                        <tr>
                            <td colspan="8" align="center" style="padding:20px; color:#94a3b8;">
                                No booking records found for this period.
                            </td>
                        </tr>
                    @else
                        @foreach ($peminjaman as $idx => $row)
                        @php
                            $st = $row->status_pinjam;
                            $badgeClass = match ($st) {
                                'Selesai' => 'badge-success',
                                'Menunggu' => 'badge-warning',
                                'Dibatalkan' => 'badge-danger',
                                default => 'badge-primary',
                            };
                        @endphp
                        <tr>
                            <td align="center">{{ $idx + 1 }}</td>
                            <td><strong>{{ $row->id_peminjaman }}</strong></td>
                            <td>
                                <strong>{{ $row->tanggal_meeting ? date('d/m/Y', strtotime($row->tanggal_meeting)) : '-' }}</strong><br>
                                <span style="color:#64748b; font-size:10.5px;">{{ $row->jam_meeting ? substr($row->jam_meeting, 0, 5) : '-' }} WIB</span>
                            </td>
                            <td><strong style="color:#2b579a;">{{ $row->ruangan_dipinjam }}</strong></td>
                            <td>{{ $row->keterangan }}</td>
                            <td>
                                <strong>{{ $row->nama_peminjam ?: $row->peminjam }}</strong><br>
                                <span style="color:#64748b; font-size:10.5px;">{{ $row->departemen_peminjam ?: 'General' }}</span>
                            </td>
                            <td align="center"><span class="badge {{ $badgeClass }}">{{ $row->statusLabel() }}</span></td>
                            <td align="center" style="font-size:10.5px;">
                                @if ($row->waktu_checkin)
                                    <span style="color:#166534; font-weight:700;">&#10003; Checked-In</span><br>
                                    <span style="color:#64748b; font-size:9.5px;">{{ date('H:i', strtotime($row->waktu_checkin)) }} WIB</span>
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <div class="signature-section">
            <div class="sig-box">
                <div>Front Desk / Receptionist</div>
                <div class="sig-space"></div>
                <div class="sig-line">( ........................................ )</div>
                <div class="sig-role">Operations Receptionist</div>
            </div>
            <div class="sig-box">
                <div>Reviewed &amp; Approved By,</div>
                <div class="sig-space"></div>
                <div class="sig-line">( ........................................ )</div>
                <div class="sig-role">General Affairs / Operations Head</div>
            </div>
        </div>
    </div>

</body>
</html>
