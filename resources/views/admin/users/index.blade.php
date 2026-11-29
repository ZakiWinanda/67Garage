@extends('admin.layout')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')

{{-- Header / Action Bar --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
    <div>
        <h2 style="font-family:var(--font-body); font-size:1.3rem; font-weight:800; color:var(--gray-900); margin-bottom:4px;">
            Daftar Pengguna Terdaftar
        </h2>
        <p style="font-family:var(--font-ui); font-size:13px; color:var(--gray-500);">
            Total: {{ $users->total() }} pelanggan terdaftar dalam sistem bengkel
        </p>
    </div>
    <div style="display:flex; gap:12px; align-items:center;">
        <form method="GET" action="{{ route('admin.users') }}" class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau email...">
            @if($search)
                <a href="{{ route('admin.users') }}" style="color:var(--gray-400); font-size:12px;"><i class="fas fa-times"></i></a>
            @endif
        </form>
        <a href="{{ route('admin.users.create') }}" class="btn-admin-primary" id="btnCreateUser">
            <i class="fas fa-plus"></i> Tambah Pengguna
        </a>
    </div>
</div>

{{-- Users Table Card --}}
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <div class="admin-card-title">Tabel Akun Pengguna</div>
            <div class="admin-card-subtitle">Kelola hak akses, status, dan informasi kontak pelanggan</div>
        </div>
        @if($search)
            <span class="badge badge-user">Hasil filter: "{{ $search }}"</span>
        @endif
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Nama & Email</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Role</th>
                    <th>Terdaftar Sejak</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $u)
                <tr>
                    <td style="color:var(--gray-400); font-weight:600;">
                        {{ $users->firstItem() + $index }}
                    </td>
                    <td>
                        <div class="user-cell">
                            <div class="user-cell-avatar">
                                {{ strtoupper(substr($u->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="user-cell-name">{{ $u->name }}</div>
                                <div class="user-cell-email">{{ $u->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        {{ $u->phone ?? '—' }}
                    </td>
                    <td style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ $u->address ?? '—' }}
                    </td>
                    <td>
                        @if($u->role === 'admin')
                            <span class="badge badge-admin"><i class="fas fa-shield-alt"></i> Admin</span>
                        @else
                            <span class="badge badge-user"><i class="fas fa-user"></i> Pelanggan</span>
                        @endif
                    </td>
                    <td style="color:var(--gray-500); font-size:12px;">
                        {{ $u->created_at->format('d M Y') }}
                    </td>
                    <td>
                        <div class="action-btns" style="justify-content:flex-end;">
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn-icon edit" title="Edit Akun" id="btnEditUser-{{ $u->id }}">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.users.delete', $u) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $u->name }}?');"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon delete" title="Hapus Akun" id="btnDeleteUser-{{ $u->id }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:48px 20px; color:var(--gray-400);">
                        <i class="fas fa-users-slash" style="font-size:36px; margin-bottom:12px; display:block; opacity:0.4;"></i>
                        <p style="font-weight:600; margin-bottom:4px;">Tidak ada pengguna ditemukan</p>
                        <p style="font-size:12px;">Coba gunakan kata kunci pencarian yang lain.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="pagination-wrap">
        <div style="font-size:13px; color:var(--gray-500);">
            Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} akun
        </div>
        <div>
            {{ $users->links() }}
        </div>
    </div>
    @endif
</div>

@endsection
