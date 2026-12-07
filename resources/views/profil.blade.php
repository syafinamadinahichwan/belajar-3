@extends('layouts.layout')

@section('title', 'Profil Saya - ProjectSIA')

@section('content')
<h1 class="h3 text-gray-800 mb-4">
    Profil Saya 🌷
</h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">

            <div class="card-header font-weight-bold text-primary">
                Lengkapi Data Pengguna
            </div>

            <div class="card-body">
                <p class="text-muted">
                    Isi data asli milikmu. Perubahan tersimpan di tabel users.
                </p>

                @include('partials.errors')

                <form method="POST" action="{{ route('profil.update') }}">
                    @csrf
                    @method('PUT')

                    @include('partials.profil-fields', [
                        'profil' => auth()->user()
                    ])

                    <p class="small text-muted">
                        Roles dan status dikelola server.
                    </p>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i>
                        Simpan Profil
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection