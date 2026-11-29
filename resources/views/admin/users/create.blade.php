@extends('admin.layout')

@section('title', 'Tambah Pengguna Baru')
@section('page-title', 'Tambah Pengguna Baru')

@section('content')

<div style="margin-bottom:20px;">
    <a href="{{ route('admin.users') }}" class="btn-admin-secondary" style="font-size:12px; padding:6px 14px;">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pengguna
    </a>
</div>

<div class="admin-card" style="max-width:760px;">
    <div class="admin-card-header">
        <div>
            <div class="admin-card-title">Form Tambah Pengguna Baru</div>
            <div class="admin-card-subtitle">Buat akun untuk staf bengkel atau pelanggan 67 Garage</div>
        </div>
    </div>

    <div style="padding:28px;">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-section">
                <div class="form-section-title">Informasi Akun</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap <span style="color:var(--accent-red)">*</span></label>
                        <div class="input-wrap">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" id="name" name="name" class="form-input @error('name') error @enderror"
                                   placeholder="Contoh: Andi Pratama" value="{{ old('name') }}" required>
                        </div>
                        @error('name')
                            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Alamat Email <span style="color:var(--accent-red)">*</span></label>
                        <div class="input-wrap">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="email" name="email" class="form-input @error('email') error @enderror"
                                   placeholder="andi@gmail.com" value="{{ old('email') }}" required>
                        </div>
                        @error('email')
                            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="phone">Nomor Telepon / WhatsApp</label>
                        <div class="input-wrap">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="text" id="phone" name="phone" class="form-input @error('phone') error @enderror"
                                   placeholder="0812-3456-7890" value="{{ old('phone') }}">
                        </div>
                        @error('phone')
                            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="role">Hak Akses (Role) <span style="color:var(--accent-red)">*</span></label>
                        <div class="input-wrap">
                            <i class="fas fa-user-shield input-icon"></i>
                            <select id="role" name="role" class="form-input @error('role') error @enderror" style="appearance:auto;" required>
                                <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Pelanggan (User)</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator (Admin)</option>
                            </select>
                        </div>
                        @error('role')
                            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address">Alamat Lengkap</label>
                    <div class="input-wrap">
                        <i class="fas fa-map-marker-alt input-icon" style="top:14px;"></i>
                        <textarea id="address" name="address" class="form-input @error('address') error @enderror"
                                  rows="2" placeholder="Jl. Terusan Buah Batu No. 67, Bandung..." style="resize:vertical;">{{ old('address') }}</textarea>
                    </div>
                    @error('address')
                        <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <div class="form-section-title">Keamanan & Password</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Password <span style="color:var(--accent-red)">*</span></label>
                        <div class="input-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password" name="password" class="form-input @error('password') error @enderror"
                                   placeholder="Minimal 8 karakter" required>
                        </div>
                        @error('password')
                            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password <span style="color:var(--accent-red)">*</span></label>
                        <div class="input-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input"
                                   placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex; gap:12px; justify-content:flex-end; padding-top:16px; border-top:1px solid var(--gray-200);">
                <a href="{{ route('admin.users') }}" class="btn-admin-secondary">Batal</a>
                <button type="submit" class="btn-admin-primary" id="btnSubmitUser">
                    <i class="fas fa-save"></i> Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
