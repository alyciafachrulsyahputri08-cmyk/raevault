@extends('layouts.shop')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Buat Akun</h2>
                    <p class="text-muted">Bergabung dengan komunitas fashion Raevault</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control rounded-pill @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-pill @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill @error('password') is-invalid @enderror" required>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-pill" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm mb-4">Daftar Sekarang</button>

                    <div class="text-center mb-4">
                        <span class="text-muted small">Atau daftar dengan</span>
                    </div>

                    <a href="{{ route('google.login') }}" class="btn btn-outline-dark w-100 py-3 rounded-pill fw-bold d-flex align-items-center justify-content-center gap-2">
                        <img src="https://www.google.com/favicon.ico" style="width: 18px;"> Google
                    </a>
                </form>

                <div class="text-center mt-5">
                    <p class="text-muted small">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Login Di Sini</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@endsection
