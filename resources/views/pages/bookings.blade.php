@extends('layouts.app')

@push('styles')
<style>
    .btn-action-group {
        display: inline-flex;
        gap: 4px;
        align-items: center;
    }
    .btn-approve {
        background: #059669;
        color: #ffffff !important;
        border: 1px solid #059669;
        padding: 3px 9px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }
    .btn-approve:hover {
        background: #047857;
        color: #ffffff !important;
    }
    .btn-cancel {
        background: #ffffff;
        color: #b91c1c !important;
        border: 1px solid #fca5a5;
        padding: 3px 9px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }
    .btn-cancel:hover {
        background: #fef2f2;
        color: #991b1b !important;
    }
    .btn-complete {
        background: #2b579a;
        color: #ffffff !important;
        border: 1px solid #2b579a;
        padding: 3px 9px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }
    .btn-complete:hover {
        background: #1e3f73;
        color: #ffffff !important;
    }
</style>
@endpush

@section('header-actions')
    @if(Auth::user()?->isAdmin())
    <div class="button-datapick">
        <a href="" data-toggle="modal" data-target="#lap-peminjaman" data-backdrop="static">Filter Date Range</a>
    </div>
    @endif

    <div class="button-add">
        <a href="" data-toggle="modal" data-target="#ajukanpinjam" data-backdrop="static">+ Request Booking</a>
    </div>
@endsection

@section('content')
@php
    $user = Auth::user();
    $isStaff = $user && $user->isStaff();
    $isAdmin = $user && $user->isAdmin();
@endphp

@if($isStaff && !empty($jumlah_menunggu))
<div style="background:#fffbeb; border:1px solid #fde68a; color:#92400e; padding:9px 14px; margin-bottom:12px; font-size:12.5px;">
    There are <strong>{{ $jumlah_menunggu }} booking request(s)</strong> awaiting approval.
</div>
@endif

@if(session('pesan_sukses'))
<div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:9px 14px; margin-bottom:12px; font-size:12.5px;">
    {{ session('pesan_sukses') }}
</div>
@endif

@if(session('pesan_error'))
<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:9px 14px; margin-bottom:12px; font-size:12.5px;">
    {{ session('pesan_error') }}
</div>
@endif

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:10px;">
    <div class="cp-pill-group">
        <a href="{{ route('bookings.index', ['periode' => 'semua']) }}"
           class="cp-pill-link {{ $filter_periode === 'semua' ? 'active' : '' }}">
            All Records
        </a>
        <a href="{{ route('bookings.index', ['periode' => 'hari_ini']) }}"
           class="cp-pill-link {{ $filter_periode === 'hari_ini' ? 'active' : '' }}">
            Today ({{ date('d/m') }})
        </a>
        <a href="{{ route('bookings.index', ['periode' => 'kemarin']) }}"
           class="cp-pill-link {{ $filter_periode === 'kemarin' ? 'active' : '' }}">
            Yesterday
        </a>
    </div>

    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
        <span style="font-size:12px; color:#64748b;">Total: <strong>{{ $tb->count() }}</strong> record(s)</span>
        <a href="{{ route('bookings.export', ['periode' => $filter_periode]) }}" target="_blank" class="btn-mq-outline">
            Export CSV
        </a>
        <a href="{{ route('bookings.print', ['periode' => $filter_periode]) }}" target="_blank" class="btn-mq-outline">
            Print Report
        </a>
    </div>
</div>

<table class="cp-table">
    <thead>
        <tr>
            <th style="width:40px; text-align:center;">No.</th>
            <th style="width:95px;">ID</th>
            <th>Requester &amp; Department</th>
            <th>Meeting Room</th>
            <th style="width:145px;">Date &amp; Time</th>
            <th>Agenda</th>
            <th style="width:100px; text-align:center;">Status</th>
            <th style="width:130px; text-align:center;">Check-In</th>
            <th style="text-align:center; min-width: 155px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @if($tb->isEmpty())
        <tr>
            <td align="center" colspan="9" style="padding: 24px !important; color:#64748b; text-align:center;">
                No room booking records found.
            </td>
        </tr>
        @endif

        @foreach ($tb as $idx => $baris)
        <tr>
            <td align="center" style="text-align:center;">{{ $idx + 1 }}</td>
            <td>{{ $baris->id_peminjaman }}</td>
            <td>
                <strong>{{ $baris->nama_peminjam ?: $baris->peminjam }}</strong>
                @if($baris->departemen_peminjam || $baris->telepon_peminjam)
                <div style="font-size:11px; color:#64748b;">
                    {{ $baris->departemen_peminjam ?? '' }}
                    {{ $baris->telepon_peminjam ? ' - ' . $baris->telepon_peminjam : '' }}
                </div>
                @endif
            </td>
            <td>{{ $baris->ruangan_dipinjam }}</td>
            <td>
                @if($baris->tanggal_meeting && $baris->jam_meeting)
                    {{ date('d/m/Y', strtotime($baris->tanggal_meeting)) }}, {{ substr($baris->jam_meeting, 0, 5) }}
                @else
                    -
                @endif
            </td>
            <td>{{ $baris->keterangan }}</td>
            <td align="center" style="text-align:center;">
                @if($baris->status_pinjam === 'Menunggu')
                    <span class="badge-status status-menunggu">Pending</span>
                @elseif($baris->status_pinjam === 'Disetujui')
                    <span class="badge-status status-disetujui">Approved</span>
                @elseif($baris->status_pinjam === 'Selesai')
                    <span class="badge-status status-selesai">Completed</span>
                @else
                    <span class="badge-status status-dibatalkan">Cancelled</span>
                @endif
            </td>
            <td align="center" style="text-align:center;">
                @if($baris->status_pinjam === 'Disetujui')
                    @if($baris->waktu_checkin)
                        <span style="color:#065f46; font-size:11.5px; font-weight:600;">
                            Checked In ({{ date('H:i', strtotime($baris->waktu_checkin)) }})
                        </span>
                    @else
                        @php
                            $mStart = strtotime($baris->tanggal_meeting . ' ' . $baris->jam_meeting);
                            $tolerance = $mStart + 600;
                            $now = time();
                            $isToday = ($baris->tanggal_meeting === date('Y-m-d'));
                        @endphp
                        @if(!$isToday || $now < $mStart)
                            <span style="color:#64748b; font-size:11px;">Not started</span>
                        @elseif($now > $tolerance)
                            <span style="color:#b91c1c; font-size:11px;">Past deadline</span>
                        @else
                            <a href="{{ route('bookings.checkin', ['id' => $baris->id_peminjaman]) }}" class="btn-approve">
                                Check-In
                            </a>
                        @endif
                    @endif
                @elseif($baris->status_pinjam === 'Selesai')
                    <span style="color:#475569; font-size:11.5px;">Completed</span>
                @else
                    <span style="color:#94a3b8;">-</span>
                @endif
            </td>
            <td align="center" style="text-align:center;">
                <div class="btn-action-group">
                    @if($isStaff)
                        @if($baris->status_pinjam === 'Menunggu')
                            <a href="" data-toggle="modal" data-target="#setujui{{ $baris->id_peminjaman }}" data-backdrop="static" class="btn-approve">Approve</a>
                            <a href="" data-toggle="modal" data-target="#batalkan{{ $baris->id_peminjaman }}" data-backdrop="static" class="btn-cancel">Reject</a>
                        @elseif($baris->status_pinjam === 'Disetujui')
                            <a href="" data-toggle="modal" data-target="#selesaikan{{ $baris->id_peminjaman }}" data-backdrop="static" class="btn-complete">Complete</a>
                            <a href="" data-toggle="modal" data-target="#batalkan{{ $baris->id_peminjaman }}" data-backdrop="static" class="btn-cancel">Cancel</a>
                        @endif
                    @endif

                    @if($user && $user->level === 'Pengguna' && $baris->status_pinjam === 'Menunggu')
                        <a href="" data-toggle="modal" data-target="#batalkan{{ $baris->id_peminjaman }}" data-backdrop="static" class="btn-cancel">Cancel</a>
                    @endif

                    @if($baris->status_pinjam === 'Menunggu')
                        <div class="button-edit">
                            <a href="" data-toggle="modal" data-target="#suntingpinjam{{ $baris->id_peminjaman }}" data-backdrop="static">Edit</a>
                        </div>
                    @endif

                    @if(in_array($baris->status_pinjam, ['Disetujui', 'Selesai'], true))
                        <div class="dropdown" style="display:inline-block;">
                            <button class="btn-mq-outline dropdown-toggle" type="button" data-toggle="dropdown" style="font-size:11px; padding:3px 7px;">
                                Calendar
                            </button>
                            <ul class="dropdown-menu dropdown-menu-right" style="font-size:12px; min-width:150px; border:1px solid #cbd5e1; padding:4px 0;">
                                <li>
                                    <a href="{{ route('bookings.calendar.google', ['id' => $baris->id_peminjaman]) }}" target="_blank" style="padding:5px 12px; display:block; color:#212529;">
                                        Google Calendar
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('bookings.calendar.ics', ['id' => $baris->id_peminjaman]) }}" style="padding:5px 12px; display:block; color:#212529;">
                                        Outlook (.ics)
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endif

                    @if($isAdmin)
                        <div class="button-delete">
                            <a href="" data-toggle="modal" data-target="#hapuspinjam{{ $baris->id_peminjaman }}" data-backdrop="static">Delete</a>
                        </div>
                    @endif
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div id="ajukanpinjam" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>Room Booking Request Form</span>
                <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('bookings.store') }}">
                    @csrf
                    <ul>
                        <input type="hidden" name="id_peminjaman" value="{{ $next_booking_id }}">
                        <li>
                            <div><i class="lnr lnr-tag"></i></div><input type="text" value="{{ $next_booking_id }}" disabled />
                        </li>
                        <input type="hidden" name="peminjam" value="{{ $user?->fullname ?? '' }}">
                        <input type="hidden" name="waktu_pengajuan" value="{{ date('Y-m-d H:i:s') }}">
                        <li>
                            <div><i class="lnr lnr-user"></i></div><input type="text" name="nama_peminjam" placeholder="Requester full name" maxlength="50" value="{{ $user?->fullname ?? '' }}" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-apartment"></i></div><input type="text" name="departemen_peminjam" placeholder="Department / Division" maxlength="50" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-phone-handset"></i></div><input type="tel" name="telepon_peminjam" placeholder="Phone number" maxlength="20" pattern="[0-9+\-\s]{8,20}" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-layers"></i></div><select name="nama_ruangan" required>
                                <option value="">Select Meeting Room</option>
                                @foreach($tb_ruangan as $baris_ruangan)
                                    <option value="{{ $baris_ruangan->nama_ruangan }}" {{ $selected_room === $baris_ruangan->nama_ruangan ? 'selected' : '' }}>
                                        {{ $baris_ruangan->nama_ruangan }}@if(isset($baris_ruangan->kapasitas)) ({{ $baris_ruangan->kapasitas }} people)@endif
                                    </option>
                                @endforeach
                            </select>
                        </li>
                        <li>
                            <div><i class="lnr lnr-calendar-full"></i></div><input type="date" name="tanggal_meeting" min="{{ date('Y-m-d') }}" value="{{ $selected_date }}" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-clock"></i></div><select name="jam_meeting" required>
                                <option value="">Select Time Slot</option>
                                @foreach($booking_slots as $booking_slot)
                                @php
                                    $slotTaken = in_array($booking_slot, $occupied_slots, true);
                                    $slotElapsed = in_array($booking_slot, $elapsed_booking_slots, true);
                                @endphp
                                <option value="{{ $booking_slot }}" {{ ($slotTaken || $slotElapsed) ? 'disabled' : '' }} {{ ($selected_time === $booking_slot && !$slotTaken && !$slotElapsed) ? 'selected' : '' }}>
                                    {{ $booking_slot }} - {{ date('H:i', strtotime($booking_slot) + 3600) }}{{ $slotTaken ? ' (Booked)' : ($slotElapsed ? ' (Time Passed)' : '') }}
                                </option>
                                @endforeach
                            </select>
                        </li>
                        <li>
                            <div><i class="lnr lnr-text-format"></i></div><input type="text" name="keterangan" placeholder="Meeting agenda" maxlength="50" required />
                        </li>
                        <hr />
                        <li>
                            <input type="submit" value="Submit Request" />
                        </li>
                    </ul>
                </form>
            </div>

            <div class="modal-footer">
                <span>Please ensure all booking details are accurate.</span>
            </div>
        </div>
    </div>
</div>

@foreach ($tb as $baris)
    @if($baris->status_pinjam === 'Menunggu')
    <div id="suntingpinjam{{ $baris->id_peminjaman }}" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Edit Meeting Agenda</span>
                    <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('bookings.update') }}">
                        @csrf
                        <ul>
                            <input type="hidden" name="id_peminjaman" value="{{ $baris->id_peminjaman }}">
                            <li>
                                <div><i class="lnr lnr-tag"></i></div><input type="text" value="{{ $baris->id_peminjaman }}" disabled />
                            </li>
                            <li>
                                <div><i class="lnr lnr-text-format"></i></div><input type="text" name="keterangan" placeholder="Meeting agenda" maxlength="50" value="{{ $baris->keterangan }}" required />
                            </li>
                            <hr />
                            <li>
                                <input type="submit" value="Save" />
                            </li>
                        </ul>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($isAdmin)
    <div id="hapuspinjam{{ $baris->id_peminjaman }}" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Delete Booking Record</span>
                    <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('bookings.destroy') }}">
                        @csrf
                        <ul>
                            <input type="hidden" name="id_peminjaman" value="{{ $baris->id_peminjaman }}">
                            <li>
                                <p>Delete booking <span>{{ $baris->id_peminjaman }}</span> from the system?</p>
                            </li>
                            <hr />
                            <li>
                                <input type="submit" value="Delete" />
                            </li>
                        </ul>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($isStaff && $baris->status_pinjam === 'Menunggu')
    <div id="setujui{{ $baris->id_peminjaman }}" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Approve Room Booking</span>
                    <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('bookings.approve') }}">
                        @csrf
                        <ul>
                            <input type="hidden" name="id_peminjaman" value="{{ $baris->id_peminjaman }}">
                            <input type="hidden" name="waktu_penyetujuan" value="{{ date('Y-m-d H:i:s') }}">
                            <li>
                                <p>Approve booking request <span>{{ $baris->id_peminjaman }}</span> for {{ $baris->ruangan_dipinjam }}?</p>
                            </li>
                            <hr />
                            <li>
                                <input type="submit" value="Approve" />
                            </li>
                        </ul>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(in_array($baris->status_pinjam, ['Menunggu', 'Disetujui'], true))
    <div id="batalkan{{ $baris->id_peminjaman }}" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Cancel Room Booking</span>
                    <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('bookings.cancel') }}">
                        @csrf
                        <ul>
                            <input type="hidden" name="id_peminjaman" value="{{ $baris->id_peminjaman }}">
                            <input type="hidden" name="waktu_pembatalan" value="{{ date('Y-m-d H:i:s') }}">
                            <li>
                                <p>Cancel booking request <span>{{ $baris->id_peminjaman }}</span> for {{ $baris->ruangan_dipinjam }}?</p>
                            </li>
                            <hr />
                            <li>
                                <input type="submit" value="Cancel Booking" />
                            </li>
                        </ul>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($isStaff && $baris->status_pinjam === 'Disetujui')
    <div id="selesaikan{{ $baris->id_peminjaman }}" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Complete Room Booking</span>
                    <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('bookings.complete') }}">
                        @csrf
                        <ul>
                            <input type="hidden" name="id_peminjaman" value="{{ $baris->id_peminjaman }}">
                            <input type="hidden" name="waktu_pengembalian" value="{{ date('Y-m-d H:i:s') }}">
                            <li>
                                <p>Mark booking <span>{{ $baris->id_peminjaman }}</span> for {{ $baris->ruangan_dipinjam }} as completed?</p>
                            </li>
                            <hr />
                            <li>
                                <input type="submit" value="Complete" />
                            </li>
                        </ul>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

@if($isAdmin)
<div id="lap-peminjaman" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>Room Booking Report</span>
                <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('reports.filter') }}">
                    @csrf
                    <ul>
                        <li>
                            <div><i class="lnr lnr-calendar-full"></i></div><input type="text" name="tgl_awal" class="datepicker-report" placeholder="Start date" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-calendar-full"></i></div><input type="text" name="tgl_akhir" class="datepicker-report" placeholder="End date" required />
                        </li>
                        <hr />
                        <li>
                            <input type="submit" value="Show Report" />
                        </li>
                    </ul>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function () {
        $('.datepicker-report').datepicker({
            format: "yyyy-mm-dd",
            autoclose: true
        });
        @if($selected_time)
        $('#ajukanpinjam').modal('show');
        @endif
    });
</script>
@endpush
