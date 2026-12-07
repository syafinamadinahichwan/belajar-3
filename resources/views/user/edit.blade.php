
@extends('layouts.layout')

@section('content')

<form action="{{ route('user.update', [$user->id]) }}" method="POST">
    @csrf
    @method('PUT')

    <fieldset>
        <legend>Edit Data Pengguna</legend>

        <div class="form-group row">
            <div class="col-md-5">
                <label for="usname">Username</label>
                <input id="usname" type="text" name="usname"
                       class="form-control"
                       value="{{ $user->username }}" required>
            </div>

            <div class="col-md-5">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" name="nama"
                       class="form-control"
                       value="{{ $user->name }}" required>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-5">
                <label for="roles">Roles</label>
                <select id="roles" name="roles[]"
                        class="form-control" required>
                    <option value="">--Pilih Roles--</option>
                    <option value="ADMIN"
                        {{ in_array('ADMIN', json_decode($user->roles ?? '[]', true) ?: []) ? 'selected' : '' }}>
                        Admin
                    </option>
                    <option value="STAFF"
                        {{ in_array('STAFF', json_decode($user->roles ?? '[]', true) ?: []) ? 'selected' : '' }}>
                        Staff
                    </option>
                    <option value="USER"
                        {{ in_array('USER', json_decode($user->roles ?? '[]', true) ?: []) ? 'selected' : '' }}>
                        User
                    </option>
                </select>
            </div>

            <div class="col-md-5">
                <label for="email">Email</label>
                <input id="email" type="email" name="email"
                       class="form-control"
                       value="{{ $user->email }}" required>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-5">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat"
                          class="form-control" required>{{ $user->address }}</textarea>
            </div>

            <div class="col-md-5">
                <label for="tlp">Nomor Telpon</label>
                <input id="tlp" type="text" name="tlp"
                       class="form-control"
                       value="{{ $user->phone }}" required>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-5">
                <label for="ubahpass">Ubah Password</label>
                <select id="ubahpass" name="ubahpass"
                        class="form-control">
                    <option value="tidak">Tidak</option>
                    <option value="ubah">Ya</option>
                </select>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-5">
                <label for="passw">Password Baru</label>
                <input id="passw" type="password"
                       name="passw" class="form-control">
            </div>

            <div class="col-md-5">
                <label for="kpassw">Konfirmasi Password Baru</label>
                <input id="kpassw" type="password"
                       name="kpassw" class="form-control">
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-5">
                <label for="status">Status</label>
                <select id="status" name="status"
                        class="form-control" required>
                    <option value="ACTIVE"
                        {{ $user->status == 'ACTIVE' ? 'selected' : '' }}>
                        AKTIF
                    </option>
                    <option value="INACTIVE"
                        {{ $user->status == 'INACTIVE' ? 'selected' : '' }}>
                        NON AKTIF
                    </option>
                </select>
            </div>
        </div>

        <div class="col-md-10">
            <input type="submit"
                   class="btn btn-success btn-send"
                   value="Update">

            <input type="button"
                   class="btn btn-primary btn-send"
                   value="Kembali"
                   onclick="history.go(-1)">
        </div>

        <hr>
    </fieldset>
</form>

@endsection
