Date Range: {{ date('d/m/Y', strtotime($tanggal_awal)) }} to {{ date('d/m/Y', strtotime($tanggal_akhir)) }}
<br />
<br />
<table border="1">
    <tr>
        <th>No.</th>
        <th>Booking ID</th>
        <th>User</th>
        <th>Room</th>
        <th>Submitted</th>
        <th>Approved</th>
        <th>Completed</th>
        <th>Status</th>
    </tr>
    @if($tb->isEmpty())
    <tr>
        <td align="center" colspan="8">No booking records found in this date range.</td>
    </tr>
    @else
        @foreach ($tb as $idx => $baris)
        <tr>
            <td align="center">{{ $idx + 1 }}</td>
            <td align="center">{{ $baris->id_peminjaman }}</td>
            <td>{{ $baris->peminjam }}</td>
            <td align="center">{{ $baris->ruangan_dipinjam }}</td>
            <td align="center">{{ date('d/m/Y H:i', strtotime($baris->waktu_pengajuan)) }}</td>
            <td align="center">{{ $baris->waktu_penyetujuan ? date('d/m/Y H:i', strtotime($baris->waktu_penyetujuan)) : '-' }}</td>
            <td align="center">{{ $baris->waktu_pengembalian ? date('d/m/Y H:i', strtotime($baris->waktu_pengembalian)) : '-' }}</td>
            <td>{{ $baris->statusLabel() }}</td>
        </tr>
        @endforeach
    @endif
</table>
