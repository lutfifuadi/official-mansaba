@extends('layouts/contentNavbarLayout')

@section('title', isset($user) ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
  @if(session('error'))
    <div class="mansaba-alert is-danger alert-dismissible fade show" role="alert">
      <i class="icon-base ti tabler-alert-circle"></i>
      <span>{{ session('error') }}</span>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  @endif

  <div class="mansaba-page-head d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="mansaba-page-icon mansaba-icon-emerald">
        <i class="icon-base ti tabler-users"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">{{ isset($user) ? 'Ubah Pengguna' : 'Tambah Pengguna Baru' }}</h5>
        <p class="mansaba-page-subtitle">{{ isset($user) ? 'Perbarui informasi akun dan hak akses' : 'Buat akun pengelola baru untuk Portal Admin' }}</p>
      </div>
    </div>
    <a href="{{ route('admin.users.index') }}" class="mansaba-btn-outline">
      <i class="icon-base ti tabler-arrow-left"></i> Kembali
    </a>
  </div>

  <form class="mansaba-form" action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST">
    @csrf
    @isset($user)
      @method('PUT')
    @endisset

    <div class="row g-4 justify-content-center">
      <div class="col-lg-8">
        <div class="mansaba-panel mb-4">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Informasi Akun</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', isset($user) ? $user->name : '') }}" required>
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', isset($user) ? $user->email : '') }}" required>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-12">
                <label for="role" class="form-label">Peran (Role) <span class="text-danger">*</span></label>
                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                  <option value="">Pilih Peran</option>
                  <option value="super_admin" {{ old('role', isset($user) ? $user->role : '') == 'super_admin' ? 'selected' : '' }}>Super Admin — Akses penuh seluruh sistem</option>
                  <option value="admin" {{ old('role', isset($user) ? $user->role : '') == 'admin' ? 'selected' : '' }}>Admin — Manajemen konten, tema, dan pengaturan</option>
                  <option value="operator" {{ old('role', isset($user) ? $user->role : '') == 'operator' ? 'selected' : '' }}>Operator — Daftar ulang, berita, dan layanan</option>
                  <option value="editor" {{ old('role', isset($user) ? $user->role : '') == 'editor' ? 'selected' : '' }}>Editor — Berita dan prestasi</option>
                </select>
                @error('role')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="password" class="form-label">
                  Kata Sandi {!! isset($user) ? '' : '<span class="text-danger">*</span>' !!}
                </label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" {{ isset($user) ? '' : 'required' }}>
                @isset($user)
                  <div class="form-text">Kosongkan jika tidak ingin mengganti kata sandi.</div>
                @endisset
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" {{ isset($user) ? '' : 'required' }}>
              </div>
            </div>
          </div>
        </div>

        <div class="mansaba-form-actions">
          <a href="{{ route('admin.users.index') }}" class="mansaba-btn-outline">Batal</a>
          <button type="submit" class="mansaba-btn-primary">
            <i class="icon-base ti tabler-device-floppy"></i>
            {{ isset($user) ? 'Perbarui Pengguna' : 'Simpan Pengguna' }}
          </button>
        </div>
      </div>
    </div>
  </form>
@endsection
