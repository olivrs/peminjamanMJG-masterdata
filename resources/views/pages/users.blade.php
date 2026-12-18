@extends('layouts.app')

@section('header-actions')
<div class="button-add">
    <a href="" data-toggle="modal" data-target="#buatuser" data-backdrop="static">+ Add User</a>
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
            <th>Full Name</th>
            <th>Username</th>
            <th style="width:150px; text-align:center;">Role</th>
            <th style="width:160px; text-align:center;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tb as $idx => $user)
        <tr>
            <td align="center" style="text-align:center;">{{ $idx + 1 }}</td>
            <td><strong>{{ $user->fullname }}</strong></td>
            <td>{{ $user->username }}</td>
            <td align="center" style="text-align:center;">
                <span class="mq-dept-badge">{{ $user->roleLabel() }}</span>
            </td>
            <td align="center" style="text-align:center;">
                <div class="button-edit">
                    <a href="" data-toggle="modal" data-target="#suntinguser{{ $user->username }}" data-backdrop="static">Edit</a>
                </div>
                <div class="button-delete">
                    <a href="" data-toggle="modal" data-target="#hapususer{{ $user->username }}" data-backdrop="static">Delete</a>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div id="buatuser" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>Add User Account</span>
                <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf
                    <ul>
                        <li>
                            <div><i class="lnr lnr-text-format"></i></div><input type="text" name="fullname" placeholder="Full name" maxlength="50" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-user"></i></div><input type="text" name="username" placeholder="Username" maxlength="30" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-lock"></i></div><input type="password" name="password" placeholder="Password" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-layers"></i></div><select name="level" required>
                                <option value="" selected>Select Role</option>
                                <option value="Pengguna">User</option>
                                <option value="Resepsionis">Receptionist</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </li>
                        <hr />
                        <li>
                            <input type="submit" value="Add User" />
                        </li>
                    </ul>
                </form>
            </div>
        </div>
    </div>
</div>

@foreach ($tb as $user)
<div id="suntinguser{{ $user->username }}" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>Edit User Account</span>
                <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('users.update') }}">
                    @csrf
                    <ul>
                        <input type="hidden" name="username" value="{{ $user->username }}">
                        <li>
                            <div><i class="lnr lnr-text-format"></i></div><input type="text" name="fullname" placeholder="Full name" maxlength="50" value="{{ $user->fullname }}" required />
                        </li>
                        <li>
                            <div><i class="lnr lnr-user"></i></div><input type="text" value="{{ $user->username }}" disabled />
                        </li>
                        <li>
                            <div><i class="lnr lnr-layers"></i></div><select name="level" required>
                                <option value="">Select Role</option>
                                <option value="Pengguna" {{ $user->level === 'Pengguna' ? 'selected' : '' }}>User</option>
                                <option value="Resepsionis" {{ $user->level === 'Resepsionis' ? 'selected' : '' }}>Receptionist</option>
                                <option value="Admin" {{ $user->level === 'Admin' ? 'selected' : '' }}>Admin</option>
                            </select>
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

@foreach ($tb as $user)
<div id="hapususer{{ $user->username }}" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>Delete User Account</span>
                <button type="button" class="close" data-dismiss="modal"><span class="lnr lnr-cross-circle"></span></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('users.destroy') }}">
                    @csrf
                    <ul>
                        <input type="hidden" name="username" value="{{ $user->username }}">
                        <li>
                            <p>Delete user account <span>{{ $user->fullname }}</span> from the system?</p>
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
