@extends('layouts.app')

@section('header-actions')
<div class="button-add">
    <a href="" data-toggle="modal" data-target="#buatruangan" data-backdrop="static">+ Add Room</a>
</div>
@endsection

@section('content')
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

<table class="cp-table">
    <thead>
        <tr>
            <th style="width:50px; text-align:center;">No.</th>
            <th style="width:120px;">Room ID</th>
            <th>Meeting Room Name</th>
            <th style="width:130px; text-align:center;">Capacity</th>
            <th style="width:140px; text-align:center;">Status</th>
            <th style="width:210px; text-align:center;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tb as $idx => $baris)
        <tr>
            <td align="center" style="text-align:center;">{{ $idx + 1 }}</td>
            <td>{{ $baris->id_ruangan }}</td>
            <td><strong>{{ $baris->nama_ruangan }}</strong></td>
            <td align="center" style="text-align:center;">{{ isset($baris->kapasitas) ? $baris->kapasitas . ' people' : '-' }}</td>
            <td align="center" style="text-align:center;">
                <span class="badge-status status-disetujui">{{ $baris->statusLabel() }}</span>
            </td>
            <td align="center" style="text-align:center;">
                <div class="button-edit">
                    <a href="{{ route('rooms.qr', ['roomKey' => $baris->room_qr_key ?: $baris->id_ruangan]) }}" target="_blank">Print QR</a>
                </div>
                <div class="button-edit">
                    <a href="" data-toggle="modal" data-target="#suntingruangan{{ $baris->id_ruangan }}" data-backdrop="static">Edit</a>
                </div>
                <div class="button-delete">
                    <a href="" data-toggle="modal" data-target="#hapusruangan{{ $baris->id_ruangan }}" data-backdrop="static">Delete</a>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div id="buatruangan" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>Add Meeting Room</span>
                <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('rooms.store') }}">
                    @csrf
                    <ul>
                        <li>
                            <div><i class="lnr lnr-tag"></i></div><input type="text" name="id_ruangan" placeholder="Room ID" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-text-format"></i></div><input type="text" name="nama_ruangan" placeholder="Meeting room name" maxlength="50" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-users"></i></div><input type="number" name="kapasitas" placeholder="Capacity (people)" min="1" required />
                        </li>
                        <hr />
                        <li>
                            <input type="submit" value="Add Room" />
                        </li>
                    </ul>
                </form>
            </div>
        </div>
    </div>
</div>

@foreach ($tb as $baris)
<div id="suntingruangan{{ $baris->id_ruangan }}" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>Edit Meeting Room</span>
                <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('rooms.update') }}">
                    @csrf
                    <ul>
                        <input type="hidden" name="id_ruangan" value="{{ $baris->id_ruangan }}">
                        <li>
                            <div><i class="lnr lnr-tag"></i></div><input type="text" value="{{ $baris->id_ruangan }}" disabled />
                        </li>
                        <li>
                            <div><i class="lnr lnr-text-format"></i></div><input type="text" name="nama_ruangan" placeholder="Meeting room name" maxlength="50" value="{{ $baris->nama_ruangan }}" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-users"></i></div><input type="number" name="kapasitas" placeholder="Capacity (people)" min="1" value="{{ $baris->kapasitas ?? '' }}" required />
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
@endforeach

@foreach ($tb as $baris)
<div id="hapusruangan{{ $baris->id_ruangan }}" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>Delete Meeting Room</span>
                <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('rooms.destroy') }}">
                    @csrf
                    <ul>
                        <input type="hidden" name="id_ruangan" value="{{ $baris->id_ruangan }}">
                        <li>
                            <p>Delete room <span>{{ $baris->nama_ruangan }}</span> from the system?</p>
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
@endforeach
@endsection
