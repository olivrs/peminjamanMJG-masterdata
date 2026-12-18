@extends('layouts.app')

@section('content')
<form method="get" action="{{ route('rooms.availability') }}" class="availability-filter">
    <div class="filter-group">
        <label for="availability-date">Date</label>
        <input id="availability-date" type="date" name="tanggal" min="{{ date('Y-m-d') }}" value="{{ $tanggal }}" required>
    </div>
    <div class="filter-group">
        <label for="availability-room">Meeting Room</label>
        <select id="availability-room" name="ruangan" required>
            @foreach ($tb as $baris)
            <option value="{{ $baris->nama_ruangan }}" {{ $nama_ruangan === $baris->nama_ruangan ? 'selected' : '' }}>
                {{ $baris->nama_ruangan }}@if(isset($baris->kapasitas)) ({{ $baris->kapasitas }} people)@endif
            </option>
            @endforeach
        </select>
    </div>
    <button type="submit">View Schedule</button>
</form>

@if($tb->isEmpty())
    <p>No meeting rooms registered yet.</p>
@else
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
        <div>
            <strong style="color:#212529; font-size:14px;">{{ $nama_ruangan }}</strong>
            <span style="color:#64748b; margin-left:6px;">Date: {{ date('d/m/Y', strtotime($tanggal)) }}</span>
        </div>
        <div style="font-size:12px; color:#64748b;">
            Click an available time slot to submit a booking request.
        </div>
    </div>

    <div class="availability-slots">
        @foreach ($slots as $slot)
            @php
                $isBooked = in_array($slot, $booked_slots, true);
                $isElapsed = in_array($slot, $elapsed_slots, true);
                $endSlot = date('H:i', strtotime($slot) + 3600);
            @endphp
            @if($isBooked || $isElapsed)
                <button class="availability-slot unavailable" type="button" disabled>
                    <strong>{{ $slot }} - {{ $endSlot }}</strong>
                    <small>{{ $isBooked ? 'Already Booked' : 'Time Passed' }}</small>
                </button>
            @else
                <a class="availability-slot available" href="{{ route('bookings.index', ['nama_ruangan' => $nama_ruangan, 'tanggal_meeting' => $tanggal, 'jam_meeting' => $slot]) }}">
                    <strong>{{ $slot }} - {{ $endSlot }}</strong>
                    <small>Available (Select)</small>
                </a>
            @endif
        @endforeach
    </div>
@endif
@endsection
