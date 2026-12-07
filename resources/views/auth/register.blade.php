@extends('layouts.layout')

@section('title', 'Daftar Akun - ProjectSIA')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
        <div class="card auth-card shadow-lg my-4">
            <div class="card-body p-4 p-sm-5">

                <div class="text-center mb-4">
                    <div class="cute-icon">
                        <i class="fas fa-seedling" aria-hidden="true"></i>
                    </div>

                    <h1 class="h4 font-weight-bold mt-3">
                        Yuk, Buat Akun!
                    </h1>

                    <p class="text-muted">
                        Lengkapi datamu untuk mulai belajar 🌷
                    </p>
                </div>

                @include('partials.errors')

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    @include('partials.profil-fields')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password">Password</label>

                                <input class="form-control"
                                       type="password"
                                       id="password"
                                       name="password"
                                       minlength="8"
                                       placeholder="Minimal 8 karakter"
                                       autocomplete="new-password"
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password_confirmation">
                                    Ulangi password
                                </label>

                                <input class="form-control"
                                       type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       minlength="8"
                                       autocomplete="new-password"
                                       required>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-primary btn-block py-3"
                            type="submit">
                        <i class="fas fa-heart mr-1"></i>
                        Buat Akun
                    </button>
                </form>

                <hr>

                <div class="text-center">
                    <a href="{{ route('login') }}">
                        Sudah punya akun? Login
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection