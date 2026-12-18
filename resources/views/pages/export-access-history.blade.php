<table border="1">
    <tr>
        <th>No.</th>
        <th>Card / Check-In ID</th>
        <th>Room Name</th>
        <th>Access Opened</th>
        <th>Access Closed</th>
        <th>Access Status</th>
    </tr>
    @if($tb->isEmpty())
    <tr>
        <td align="center" colspan="6">No room access records found.</td>
    </tr>
    @else
        @foreach ($tb as $idx => $baris)
        <tr>
            <td align="center">{{ $idx + 1 }}</td>
            <td align="center">{{ $baris->id_kartu }}</td>
            <td align="center">{{ $baris->nama_ruangan }}</td>
            <td align="center">{{ date('d/m/Y H:i', strtotime($baris->waktu_akses)) }}</td>
            <td align="center">
                @if(empty($baris->waktu_tutup) || str_starts_with((string) $baris->waktu_tutup, '0000-00-00') || date('d/m/Y H:i', strtotime($baris->waktu_tutup)) === '01/01/1970 07:00')
                    -
                @else
                    {{ date('d/m/Y H:i', strtotime($baris->waktu_tutup)) }}
                @endif
            </td>
            <td align="center">{{ $baris->statusLabel() }}</td>
        </tr>
        @endforeach
    @endif
</table>
