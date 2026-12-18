@extends('layouts.app')

@section('content')
@php
    $user = Auth::user();
    $rawLevel = $user?->level ?? 'Pengguna';
    $level = $user?->roleLabel() ?? 'User';
@endphp
<div style="line-height:1.65; color:#334155;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding-bottom:12px; border-bottom:1px solid #d8dee4; margin-bottom:16px;">
        <div>
            <strong style="font-size:14px; color:#212529;">User Guide &amp; Meeting Room Guidelines</strong>
            <div style="font-size:12px; color:#64748b;">PT Medquest Jaya Global &middot; Access Level: {{ $level }}</div>
        </div>
        <button onclick="window.print()" class="btn-mq-outline no-print">Print Guide</button>
    </div>

    <h6 style="font-weight:700; color:#212529; font-size:13px; margin-bottom:8px;">1. Room Booking Workflow</h6>
    <ol style="padding-left:18px; margin-bottom:18px; font-size:12.5px;">
        <li style="margin-bottom:6px;">
            <strong>Check Availability:</strong> Open the <em>Room Availability</em> menu, select your date and room to view available hourly slots (08:00 - 17:00 WIB).
        </li>
        <li style="margin-bottom:6px;">
            <strong>Submit a Request:</strong> Click an available time slot or click <em>+ Request Booking</em> on the <em>Room Bookings</em> page. Enter your name, department, phone number, and meeting agenda.
        </li>
        <li style="margin-bottom:6px;">
            <strong>Approval &amp; Calendar Sync:</strong> Requests are reviewed by Admin / Receptionist. Once approved, schedules can be added directly to Google Calendar or Outlook (.ics).
        </li>
        <li style="margin-bottom:6px;">
            <strong>Check-In Verification:</strong> Requesters must check in upon arriving at the room (via the <em>Check-In</em> button in the system or by scanning the room's door QR code) within <strong>10 minutes</strong> of the meeting start time.
        </li>
    </ol>

    <h6 style="font-weight:700; color:#212529; font-size:13px; margin-bottom:8px;">2. Room Usage Policy</h6>
    <ul style="padding-left:18px; margin-bottom:18px; font-size:12.5px;">
        <li style="margin-bottom:5px;">The check-in grace period is <strong>10 minutes</strong> from the scheduled start time. If not checked in within 10 minutes, the booking is automatically cancelled so other colleagues can book the room.</li>
        <li style="margin-bottom:5px;">If a meeting finishes early or is cancelled, please update the booking status or notify the Receptionist promptly.</li>
        <li style="margin-bottom:5px;">Keep the room and whiteboard clean, and turn off the TV/projector and AC after the meeting ends.</li>
    </ul>

    @if ($rawLevel === 'Admin')
    <h6 style="font-weight:700; color:#212529; font-size:13px; margin-bottom:8px;">3. System Accounts (Admin Only)</h6>
    <div style="overflow-x:auto;">
        <table class="cp-table" style="max-width:680px;">
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Admin</td>
                    <td><code>ryan</code></td>
                    <td><code>123123</code></td>
                    <td>Full management of rooms, user accounts, and approvals</td>
                </tr>
                <tr>
                    <td>Receptionist</td>
                    <td><code>operator</code></td>
                    <td><code>123123</code></td>
                    <td>Daily booking approvals, check-in verification, and reports</td>
                </tr>
                <tr>
                    <td>User</td>
                    <td><code>nawal</code></td>
                    <td><code>123123</code></td>
                    <td>Employee account for submitting room booking requests</td>
                </tr>
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
