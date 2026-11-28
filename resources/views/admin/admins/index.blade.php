@extends('layouts.admin')

@section('title', 'Kelola Admin — Tanoh Nanggroe')
@section('admin-page-title', 'Kelola Admin')

@section('content')
    <div class="admin-page">
        <div class="admin-page-heading">
            <div>
                <span class="eyebrow">Pengaturan akses</span>
                <h2>Kelola Admin</h2>
                <p>Tambah administrator dan atur akses akun yang sudah terdaftar.</p>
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

        <section class="admin-panel admin-create-panel" aria-labelledby="create-admin-title">
            <div class="admin-panel-heading">
                <div>
                    <h3 id="create-admin-title">Tambah admin</h3>
                    <p>Akun baru langsung aktif dan dapat masuk ke panel admin.</p>
                </div>
            </div>
            <form class="admin-form-grid" method="POST" action="{{ route('admin.admins.store') }}">
                @csrf
                <label class="admin-form-field">
                    <span>Nama</span>
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
                </label>
                <label class="admin-form-field">
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </label>
                <label class="admin-form-field">
                    <span>Password awal</span>
                    <input type="password" name="password" minlength="12" autocomplete="new-password" required>
                </label>
                <label class="admin-form-field">
                    <span>Konfirmasi password</span>
                    <input type="password" name="password_confirmation" minlength="12" autocomplete="new-password" required>
                </label>
                <div class="admin-form-actions admin-form-actions--full">
                    <button class="admin-button" type="submit">Tambah admin</button>
                </div>
            </form>
        </section>

        <section class="admin-panel admin-admin-list" aria-labelledby="admin-list-title">
            <div class="admin-panel-heading">
                <div>
                    <h3 id="admin-list-title">Daftar admin</h3>
                    <p>{{ $admins->count() }} akun terdaftar</p>
                </div>
            </div>
            <div class="admin-management-list">
                @forelse ($admins as $admin)
                    @php($isCurrentAdmin = $admin->id === $currentAdminId)
                    <article class="admin-management-card">
                        <div class="admin-management-heading">
                            <div>
                                <h4>{{ $admin->name }}</h4>
                                <p>{{ $admin->email }}</p>
                            </div>
                            <span class="admin-status {{ $admin->is_active ? 'is-active' : 'is-inactive' }}">
                                {{ $admin->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>

                        <form class="admin-form-grid admin-edit-form" method="POST" action="{{ route('admin.admins.update', $admin) }}">
                            @csrf
                            @method('PUT')
                            <label class="admin-form-field">
                                <span>Nama</span>
                                <input type="text" name="name" value="{{ $admin->name }}" autocomplete="name" required>
                            </label>
                            <label class="admin-form-field">
                                <span>Email</span>
                                <input type="email" name="email" value="{{ $admin->email }}" autocomplete="email" required>
                            </label>
                            <div class="admin-form-actions admin-form-actions--full">
                                <button class="admin-button admin-button--secondary" type="submit">Simpan perubahan</button>
                            </div>
                        </form>

                        <div class="admin-management-actions">
                            @if ($isCurrentAdmin)
                                <span class="admin-self-note">Akun Anda — status dan penghapusan dikunci</span>
                            @else
                                <form method="POST" action="{{ route('admin.admins.status', $admin) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_active" value="{{ $admin->is_active ? 0 : 1 }}">
                                    <button class="admin-button admin-button--secondary" type="submit">
                                        {{ $admin->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}" onsubmit="return confirm('Hapus akun admin ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="admin-button admin-button--danger" type="submit">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="admin-empty">Belum ada akun admin.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
