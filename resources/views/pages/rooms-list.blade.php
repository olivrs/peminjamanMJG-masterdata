@extends('layouts.app')

@section('content')
<table class="cp-table">
    <thead>
        <tr>
            <th>No.</th>
            <th>Meeting Room</th>
            <th>Capacity</th>
        </tr>
    </thead>
    <tbody>
        @if($tb->isEmpty())
        <tr>
            <td align="center" colspan="3" style="text-align:center;">No meeting rooms registered yet.</td>
        </tr>
        @else
            @foreach ($tb as $idx => $baris)
            <tr>
                <td align="center" style="text-align:center;">{{ $idx + 1 }}</td>
                <td>{{ $baris->nama_ruangan }}</td>
                <td align="center" style="text-align:center;">{{ isset($baris->kapasitas) ? $baris->kapasitas . ' people' : 'Not set' }}</td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>
@endsection
