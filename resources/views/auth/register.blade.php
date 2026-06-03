@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="container h-p100">
    <div class="row align-items-center justify-content-md-center h-p100">
        <div class="col-12">
            <div class="row justify-content-center g-0">
                <div class="col-lg-5 col-md-5 col-12">
                    <div class="bg-white rounded10 shadow-lg">
                        <div class="content-top-agile p-20 pb-0">
                            <h2 class="text-primary">📦 Daftar Akun</h2>
                            <p class="mb-0">Buat akun baru untuk Koperasi</p>
                        </div>
                        <div class="p-40">
                            <form action="{{ route('register.post') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <span class="input-group-text bg-transparent"><i class="ti-user"></i></span>
                                        <input type="text" name="username" class="form-control ps-15 bg-transparent @error('username') is-invalid @enderror"
                                               placeholder="Username" value="{{ old('username') }}" required>
                                    </div>
                                    @error('username')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <span class="input-group-text bg-transparent"><i class="ti-email"></i></span>
                                        <input type="email" name="email" class="form-control ps-15 bg-transparent @error('email') is-invalid @enderror"
                                               placeholder="Email" value="{{ old('email') }}" required>
                                    </div>
                                    @error('email')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <span class="input-group-text bg-transparent"><i class="ti-lock"></i></span>
                                        <input type="password" name="password" class="form-control ps-15 bg-transparent @error('password') is-invalid @enderror"
                                               placeholder="Password (min 12 karakter)" required>
                                    </div>
                                    @error('password')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">Min 12 karakter, huruf besar, huruf kecil, dan tanda baca.</small>
                                </div>
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <span class="input-group-text bg-transparent"><i class="ti-lock"></i></span>
                                        <input type="password" name="password_confirmation" class="form-control ps-15 bg-transparent"
                                               placeholder="Konfirmasi Password" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <button type="submit" class="btn btn-info mt-10">DAFTAR</button>
                                    </div>
                                </div>
                            </form>
                            <div class="text-center">
                                <p class="mt-15 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-danger ms-5">Login</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
