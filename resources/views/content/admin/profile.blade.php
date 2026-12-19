@extends('layouts/contentNavbarLayout')

@section('title', 'Profil Saya')

@section('content')
  @if(session('success'))
    <div class="mansaba-alert is-success alert-dismissible fade show" role="alert">
      <i class="icon-base ti tabler-circle-check"></i>
      <span>{{ session('success') }}</span>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="mansaba-alert is-danger alert-dismissible fade show" role="alert">
      <i class="icon-base ti tabler-alert-circle"></i>
      <span>{{ session('error') }}</span>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  @endif

  @if($errors->any())
    <div class="mansaba-alert is-danger alert-dismissible fade show" role="alert">
      <i class="icon-base ti tabler-alert-circle"></i>
      <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  @endif

  <div class="mansaba-page-head d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="mansaba-page-icon mansaba-icon-emerald">
        <i class="icon-base ti tabler-user"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">Profil Saya</h5>
        <p class="mansaba-page-subtitle">Kelola informasi akun dan keamanan kata sandi Anda</p>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="mansaba-panel h-100">
        <div class="mansaba-panel-body text-center py-5">
          <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center fw-bold"
            style="width:76px;height:76px;border-radius:5px;background:rgba(20,83,60,0.1);color:#14533c;font-size:2rem;border:1px solid rgba(20,83,60,0.18);">
            {{ strtoupper(substr($user->name, 0, 1)) }}
          </div>
          <h5 class="fw-bold mansaba-text-strong mb-1">{{ $user->name }}</h5>
          <p class="mansaba-muted-sm mb-3">{{ $user->email }}</p>
          @php
            $roleTone = $user->isSuperAdmin() ? 'is-danger' : ($user->isAdmin() ? 'is-emerald' : ($user->isOperator() ? 'is-info' : 'is-warning'));
          @endphp
          <span class="mansaba-badge {{ $roleTone }}">{{ ucwords(str_replace('_', ' ', $user->role)) }}</span>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="mansaba-panel mb-4">
        <div class="mansaba-panel-head">
          <h6 class="mansaba-panel-title">Informasi Profil</h6>
        </div>
        <div class="mansaba-panel-body">
          <form class="mansaba-form" action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <button type="submit" class="mansaba-btn-primary">
              <i class="icon-base ti tabler-device-floppy"></i> Simpan Perubahan
            </button>
          </form>
        </div>
      </div>

      <div class="mansaba-panel">
        <div class="mansaba-panel-head">
          <h6 class="mansaba-panel-title">Ubah Kata Sandi</h6>
        </div>
        <div class="mansaba-panel-body">
          <form class="mansaba-form" action="{{ route('admin.profile.password') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3 mb-3">
              <div class="col-12">
                <label for="current_password" class="form-label">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required>
                @error('current_password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="password" class="form-label">Kata Sandi Baru <span class="text-danger">*</span></label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
              </div>
            </div>
            <button type="submit" class="mansaba-btn-primary">
              <i class="icon-base ti tabler-key"></i> Ubah Kata Sandi
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
