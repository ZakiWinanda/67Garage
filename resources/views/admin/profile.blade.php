@extends('admin.layout')

@section('title', 'Profil Admin')
@section('page-title', 'Profil Administrator')

@section('content')

<div class="admin-card" style="max-width:760px;">
    <div class="admin-card-header">
        <div>
            <div class="admin-card-title">Profil Saya</div>
            <div class="admin-card-subtitle">Perbarui data profil dan keamanan akun admin Anda</div>
        </div>
        <div>
            <span class="badge badge-admin"><i class="fas fa-shield-alt"></i> {{ strtoupper($user->role) }}</span>
        </div>
    </div>

    <div style="padding:28px;">
        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-section">
                <div class="form-section-title">Data Diri</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap <span style="color:var(--accent-red)">*</span></label>
                        <div class="input-wrap">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" id="name" name="name" class="form-input @error('name') error @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                        </div>
                        @error('name')
                            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Alamat Email</label>
                        <div class="input-wrap">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="email" class="form-input"
                                   value="{{ $user->email }}" disabled style="opacity:0.7;cursor:not-allowed;">
                        </div>
                        <span style="font-size:11px;color:var(--text-muted);margin-top:4px;display:block;">Email akun admin bersifat permanen.</span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="phone">Nomor Telepon / WhatsApp</label>
                        <div class="input-wrap">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="text" id="phone" name="phone" class="form-input @error('phone') error @enderror"
                                   value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890">
                        </div>
                        @error('phone')
                            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address">Alamat</label>
                    <div class="input-wrap">
                        <i class="fas fa-map-marker-alt input-icon" style="top:14px;"></i>
                        <textarea id="address" name="address" class="form-input @error('address') error @enderror"
                                  rows="3" placeholder="Alamat bengkel atau domisili">{{ old('address', $user->address) }}</textarea>
                    </div>
                    @error('address')
                        <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <div class="form-section-title">Ganti Kata Sandi (Opsional)</div>
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">
                    Biarkan kolom di bawah ini kosong jika tidak ingin mengubah kata sandi Anda.
                </p>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Kata Sandi Baru</label>
                        <div class="input-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password" name="password"
                                   class="form-input @error('password') error @enderror"
                                   placeholder="Minimal 8 karakter">
                        </div>
                        @error('password')
                            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                        <div class="input-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-input"
                                   placeholder="Ulangi kata sandi baru">
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:28px;">
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
