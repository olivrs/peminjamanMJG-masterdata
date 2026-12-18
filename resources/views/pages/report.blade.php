@extends('layouts.app')

@section('header-actions')
    @if(Auth::user()?->isAdmin())
    <div class="button-datapick">
        <a href="" data-toggle="modal" data-target="#unduh-lap-peminjaman" data-backdrop="static">Download Report</a>
    </div>
    @endif
@endsection

@section('content')
<div class="rentang" align="center">
    Date Range: {{ date('d/m/Y', strtotime($tanggal_awal)) }} to {{ date('d/m/Y', strtotime($tanggal_akhir)) }}
</div>

<table class="cp-table">
    <thead>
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
    </thead>
    <tbody>
        @if($tb->isEmpty())
        <tr>
            <td align="center" colspan="8" style="text-align:center;">No booking records found in this date range.</td>
        </tr>
        @else
            @foreach ($tb as $idx => $baris)
            <tr>
                <td align="center" style="text-align:center;">{{ $idx + 1 }}</td>
                <td align="center" style="text-align:center;">{{ $baris->id_peminjaman }}</td>
                <td>{{ $baris->peminjam }}</td>
                <td align="center" style="text-align:center;">{{ $baris->ruangan_dipinjam }}</td>
                <td align="center" style="text-align:center;">{{ date('d/m/Y H:i', strtotime($baris->waktu_pengajuan)) }}</td>
                <td align="center" style="text-align:center;">
                    {{ $baris->waktu_penyetujuan ? date('d/m/Y H:i', strtotime($baris->waktu_penyetujuan)) : '-' }}
                </td>
                <td align="center" style="text-align:center;">
                    {{ $baris->waktu_pengembalian ? date('d/m/Y H:i', strtotime($baris->waktu_pengembalian)) : '-' }}
                </td>
                <td>{{ $baris->statusLabel() }}</td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>

<div id="unduh-lap-peminjaman" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>Download Booking Report</span>
                <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('reports.download') }}">
                    @csrf
                    <ul>
                        <input type="hidden" name="tanggal_awal" value="{{ $tanggal_awal }}">
                        <input type="hidden" name="tanggal_akhir" value="{{ $tanggal_akhir }}">
                        <li>
                            <p>Download booking records from <span>{{ date('d/m/Y', strtotime($tanggal_awal)) }}</span> to <span>{{ date('d/m/Y', strtotime($tanggal_akhir)) }}</span>?</p>
                        </li>
                        <hr />
                        <li>
                            <input type="submit" value="Download" />
                        </li>
                    </ul>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
