@extends('layouts.layout')

@section('title', 'Login - ProjectSIA')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5 col-md-8">
        <div class="card auth-card shadow-lg my-4">
            <div class="card-body p-4 p-sm-5">

                <div class="text-center mb-4">
                    <div class="cute-icon">
                        <i class="fas fa-cat" aria-hidden="true"></i>
                    </div>

                    <h1 class="h4 font-weight-bold mt-3">
                        Hai, Selamat Datang!
                    </h1>

                    <p class="text-muted">
                        Sistem Informasi Akuntansi · Kelompok 1 🐾
                    </p>
                </div>

                @include('partials.errors')

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope mr-1"></i>
                            Email
                        </label>

                        <input class="form-control"
                               type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               autocomplete="username"
                               required
                               autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock mr-1"></i>
                            Password
                        </label>

                        <input class="form-control"
                               type="password"
                               id="password"
                               name="password"
                               autocomplete="current-password"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-normal">
                            <input type="checkbox"
                                   name="remember"
                                   {{ old('remember') ? 'checked' : '' }}>
                            Ingat saya
                        </label>
                    </div>

                    <button class="btn btn-primary btn-block py-3"
                            type="submit">
                        <i class="fas fa-heart mr-1"></i>
                        Login
                    </button>
                </form>

                <hr>

                <div class="text-center">
                    <a href="{{ route('register') }}">
                        Belum punya akun? Daftar 🌷
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection