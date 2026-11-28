@extends('layouts.admin')

@section('title', 'Akun Saya — Tanoh Nanggroe')
@section('admin-page-title', 'Akun Saya')

@section('content')
    <div class="admin-page admin-account-page">
        <div class="admin-page-heading">
            <div>
                <span class="eyebrow">Pengaturan pribadi</span>
                <h2>Akun Saya</h2>
                <p>Kelola informasi profil dan keamanan akun administrator Anda.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="admin-alert admin-alert--success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="admin-alert" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="admin-panel" aria-labelledby="profile-title">
            <div class="admin-panel-heading">
                <div>
                    <h3 id="profile-title">Informasi profil</h3>
                    <p>Perbarui nama dan email yang digunakan untuk akun ini.</p>
                </div>
            </div>
            <form class="admin-form-grid" method="POST" action="{{ route('admin.account.profile') }}">
                @csrf
                @method('PUT')
                <label class="admin-form-field">
                    <span>Nama</span>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}" autocomplete="name" required>
                </label>
                <label class="admin-form-field">
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}" autocomplete="email" required>
                </label>
                <div class="admin-form-actions admin-form-actions--full">
                    <button class="admin-button" type="submit">Simpan profil</button>
                </div>
            </form>
        </section>

        <section class="admin-panel admin-password-panel" aria-labelledby="password-title">
            <div class="admin-panel-heading">
                <div>
                    <h3 id="password-title">Ganti password</h3>
                    <p>Gunakan password baru minimal 12 karakter.</p>
                </div>
            </div>
            <form class="admin-form-grid" method="POST" action="{{ route('admin.account.password') }}">
                @csrf
                @method('PUT')
                <label class="admin-form-field admin-form-actions--full">
                    <span>Password saat ini</span>
                    <input type="password" name="current_password" autocomplete="current-password" required>
                </label>
                <label class="admin-form-field">
                    <span>Password baru</span>
                    <input type="password" name="password" minlength="12" autocomplete="new-password" required>
                </label>
                <label class="admin-form-field">
                    <span>Konfirmasi password baru</span>
                    <input type="password" name="password_confirmation" minlength="12" autocomplete="new-password" required>
                </label>
                <div class="admin-form-actions admin-form-actions--full">
                    <button class="admin-button" type="submit">Perbarui password</button>
                </div>
            </form>
        </section>
    </div>
@endsection
