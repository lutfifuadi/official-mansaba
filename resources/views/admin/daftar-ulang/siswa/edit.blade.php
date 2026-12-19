@extends('layouts/contentNavbarLayout')

@section('title', 'Ubah Data Siswa')

@section('content')
<div class="mansaba-page-head d-flex flex-wrap align-items-center justify-content-between gap-3">
  <div class="d-flex align-items-center gap-3">
    <div class="mansaba-page-icon mansaba-icon-emerald">
      <i class="icon-base ti tabler-user-edit"></i>
    </div>
    <div>
      <h5 class="mansaba-page-title mb-0">Ubah Data Siswa</h5>
      <p class="mansaba-page-subtitle">Perbarui biodata {{ $siswa->nama_lengkap ?? 'siswa' }}</p>
    </div>
  </div>
  <a href="{{ route('admin.daftar-ulang-siswa.index') }}" class="mansaba-btn-outline">
    <i class="icon-base ti tabler-arrow-left"></i> Kembali
  </a>
</div>

<form class="mansaba-form" action="{{ route('admin.daftar-ulang-siswa.update', $siswa->id ?? 1) }}" method="POST">
  @csrf
  @method('PUT')
  <div class="row g-4 justify-content-center">
    <div class="col-lg-8">
      <div class="mansaba-panel mb-4">
        <div class="mansaba-panel-head">
          <h6 class="mansaba-panel-title">Data Siswa</h6>
        </div>
        <div class="mansaba-panel-body">
          <div class="row g-3">
            <div class="col-md-5">
              <label for="nis" class="form-label">NIS (Nomor Induk Siswa) <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('nis') is-invalid @enderror" id="nis" name="nis" placeholder="Contoh: 260009" value="{{ old('nis', $siswa->nis ?? '') }}" required>
              @error('nis')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-7">
              <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" id="nama_lengkap" name="nama_lengkap" placeholder="Nama lengkap sesuai akta kelahiran" value="{{ old('nama_lengkap', $siswa->nama_lengkap ?? '') }}" required>
              @error('nama_lengkap')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="kelas_asal" class="form-label">Kelas / Sekolah Asal <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('kelas_asal') is-invalid @enderror" id="kelas_asal" name="kelas_asal" placeholder="Contoh: X, XI, atau MTs Persis 60" value="{{ old('kelas_asal', $siswa->kelas_asal ?? '') }}" required>
              @error('kelas_asal')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="kelas_tujuan" class="form-label">Kelas Tujuan <span class="text-danger">*</span></label>
              <select class="form-select @error('kelas_tujuan') is-invalid @enderror" id="kelas_tujuan" name="kelas_tujuan" required>
                <option value="">Pilih Kelas Tujuan</option>
                <option value="X" {{ old('kelas_tujuan', $siswa->kelas_tujuan ?? '') == 'X' ? 'selected' : '' }}>Kelas X</option>
                <option value="XI" {{ old('kelas_tujuan', $siswa->kelas_tujuan ?? '') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                <option value="XII" {{ old('kelas_tujuan', $siswa->kelas_tujuan ?? '') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
              </select>
              @error('kelas_tujuan')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="jurusan" class="form-label">Jurusan</label>
              <input type="text" class="form-control @error('jurusan') is-invalid @enderror" id="jurusan" name="jurusan" placeholder="Contoh: IPA, IPS, Keagamaan, TKJ, TBSM, TABUS" value="{{ old('jurusan', $siswa->jurusan ?? '') }}">
              <div class="form-text">Opsional untuk kelas X.</div>
              @error('jurusan')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="periode_id" class="form-label">Periode Aktif <span class="text-danger">*</span></label>
              <select class="form-select @error('periode_id') is-invalid @enderror" id="periode_id" name="periode_id" required>
                <option value="">Pilih Periode Aktif</option>
                @foreach($periodes as $periode)
                  <option value="{{ $periode->id }}" {{ old('periode_id', $siswa->periode_id ?? '') == $periode->id ? 'selected' : '' }}>
                    {{ $periode->tahun_ajaran }} (Kelas {{ $periode->kelas_target }})
                  </option>
                @endforeach
              </select>
              @error('periode_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <div class="mansaba-form-actions">
        <a href="{{ route('admin.daftar-ulang-siswa.index') }}" class="mansaba-btn-outline">Batal</a>
        <button type="submit" class="mansaba-btn-primary">
          <i class="icon-base ti tabler-device-floppy"></i> Simpan Perubahan
        </button>
      </div>
    </div>
  </div>
</form>
@endsection
