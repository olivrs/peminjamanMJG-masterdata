@extends('layouts.app')

@section('content')
@php
    $totAgenda   = (int) ($total_agenda ?? 0);
    $totRuang    = (int) ($total_ruangan ?? 0);
    $totHariIni  = (int) ($booking_hari_ini ?? 0);
    $cntMenunggu = (int) ($status_counts['menunggu'] ?? 0);
    $isAdmin     = Auth::user()?->isAdmin();
@endphp

<div class="cp-header-row no-print">
    <h1 class="cp-page-title">Meeting Room Booking Dashboard</h1>
    <div class="cp-header-actions">
        <a href="{{ route('bookings.index') }}" class="btn-mq-outline">Room Bookings</a>
        <a href="{{ route('rooms.availability') }}" class="btn-mq-primary">+ Book a Room</a>
    </div>
</div>

<div class="summary-strip no-print">
    <div class="summary-box">
        <div class="summary-label">Total Meeting Rooms</div>
        <div class="summary-val">{{ $totRuang }}</div>
        <div class="summary-note">Registered rooms</div>
    </div>
    <div class="summary-box">
        <div class="summary-label">Today's Schedule</div>
        <div class="summary-val">{{ $totHariIni }}</div>
        <div class="summary-note">Date {{ date('d/m/Y') }}</div>
    </div>
    <div class="summary-box">
        <div class="summary-label">Pending Approval</div>
        <div class="summary-val">{{ $cntMenunggu }}</div>
        <div class="summary-note">New requests</div>
    </div>
    <div class="summary-box">
        <div class="summary-label">Total Bookings</div>
        <div class="summary-val">{{ $totAgenda }}</div>
        <div class="summary-note">All-time records</div>
    </div>
</div>

<div class="cp-table-card" style="margin-bottom:14px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
        <strong style="color:#212529; font-size:13.5px;">Today's Room Schedule ({{ date('d/m/Y') }})</strong>
        <a href="{{ route('bookings.index', ['periode' => 'hari_ini']) }}" style="font-size:12px;">View Details &rarr;</a>
    </div>

    <table class="cp-table">
        <thead>
            <tr>
                <th style="width:45px; text-align:center;">No.</th>
                <th style="width:110px;">Time</th>
                <th style="width:190px;">Meeting Room</th>
                <th style="width:220px;">Requester / Department</th>
                <th>Agenda / Purpose</th>
                <th style="width:120px; text-align:center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @if($jadwal_hari_ini->isEmpty())
            <tr>
                <td colspan="6" align="center" style="text-align:center; padding:18px !important; color:#64748b;">
                    No meeting room bookings scheduled for today.
                </td>
            </tr>
            @else
                @foreach($jadwal_hari_ini as $idx => $jh)
                <tr>
                    <td align="center" style="text-align:center;">{{ $idx + 1 }}</td>
                    <td><strong>{{ $jh->jam_meeting ? substr($jh->jam_meeting, 0, 5) . ' WIB' : '-' }}</strong></td>
                    <td>{{ $jh->ruangan_dipinjam }}</td>
                    <td>
                        {{ $jh->nama_peminjam ?: $jh->peminjam }}
                        @if($jh->departemen_peminjam)
                            <span style="color:#64748b;">({{ $jh->departemen_peminjam }})</span>
                        @endif
                    </td>
                    <td>{{ $jh->keterangan }}</td>
                    <td align="center" style="text-align:center;">
                        @if($jh->status_pinjam === 'Menunggu')
                            <span class="badge-status status-menunggu">Pending</span>
                        @elseif($jh->status_pinjam === 'Disetujui')
                            <span class="badge-status status-disetujui">Approved</span>
                        @elseif($jh->status_pinjam === 'Selesai')
                            <span class="badge-status status-selesai">Completed</span>
                        @else
                            <span class="badge-status status-dibatalkan">Cancelled</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>

<div class="cp-table-card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
        <strong style="color:#212529; font-size:13.5px;">Meeting Rooms List</strong>
        @if($isAdmin)
            <a href="{{ route('rooms.index') }}" style="font-size:12px;">Manage Rooms &rarr;</a>
        @endif
    </div>

    <table class="cp-table">
        <thead>
            <tr>
                <th style="width:45px; text-align:center;">No.</th>
                <th style="width:110px;">Room ID</th>
                <th>Meeting Room Name</th>
                <th style="width:130px; text-align:center;">Capacity</th>
                <th style="width:130px; text-align:center;">Status</th>
                <th style="width:160px; text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @if($rooms->isEmpty())
            <tr>
                <td colspan="6" align="center" style="text-align:center; padding:18px !important; color:#64748b;">
                    No rooms registered yet.
                </td>
            </tr>
            @else
                @foreach($rooms as $idx => $r)
                <tr>
                    <td align="center" style="text-align:center;">{{ $idx + 1 }}</td>
                    <td>{{ $r->id_ruangan }}</td>
                    <td><strong>{{ $r->nama_ruangan }}</strong></td>
                    <td align="center" style="text-align:center;">{{ (int) $r->kapasitas }} people</td>
                    <td align="center" style="text-align:center;">
                        <span class="badge-status status-disetujui">{{ $r->statusLabel() }}</span>
                    </td>
                    <td align="center" style="text-align:center;">
                        <div class="button-edit">
                            <a href="{{ route('rooms.availability', ['ruangan' => $r->nama_ruangan]) }}">Check Slots</a>
                        </div>
                        @if($isAdmin)
                        <div class="button-edit">
                            <a href="{{ route('rooms.qr', ['roomKey' => $r->room_qr_key ?: $r->id_ruangan]) }}" target="_blank">QR</a>
                        </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>
@endsection
