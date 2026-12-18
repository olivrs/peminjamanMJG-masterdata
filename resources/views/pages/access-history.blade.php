@extends('layouts.app')

@section('header-actions')
    @if(Auth::user()?->isStaff())
    <div class="button-datapick">
        <a href="{{ route('access.download') }}">Download Data</a>
    </div>
    @endif
@endsection

@section('content')
<table class="cp-table">
    <thead>
        <tr>
            <th>No.</th>
            <th>Card / Check-In ID</th>
            <th>Room Name</th>
            <th>Access Opened</th>
            <th>Access Closed</th>
            <th>Access Status</th>
        </tr>
    </thead>
    <tbody>
        @if($tb->isEmpty())
        <tr>
            <td align="center" colspan="6" style="text-align:center;">No room access records found.</td>
        </tr>
        @else
            @foreach ($tb as $idx => $baris)
            <tr>
                <td align="center" style="text-align:center;">{{ $idx + 1 }}</td>
                <td align="center" style="text-align:center;">{{ $baris->id_kartu }}</td>
                <td align="center" style="text-align:center;">{{ $baris->nama_ruangan }}</td>
                <td align="center" style="text-align:center;">{{ date('d/m/Y H:i', strtotime($baris->waktu_akses)) }}</td>
                <td align="center" style="text-align:center;">
                    @if(empty($baris->waktu_tutup) || str_starts_with((string) $baris->waktu_tutup, '0000-00-00') || date('d/m/Y H:i', strtotime($baris->waktu_tutup)) === '01/01/1970 07:00')
                        -
                    @else
                        {{ date('d/m/Y H:i', strtotime($baris->waktu_tutup)) }}
                    @endif
                </td>
                <td align="center" style="text-align:center;">{{ $baris->statusLabel() }}</td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>
@endsection
