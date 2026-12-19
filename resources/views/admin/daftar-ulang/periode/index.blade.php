@extends('layouts/contentNavbarLayout')

@section('title', 'Periode Daftar Ulang')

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

<div class="mansaba-page-head d-flex flex-wrap align-items-center justify-content-between gap-3">
  <div class="d-flex align-items-center gap-3">
    <div class="mansaba-page-icon mansaba-icon-teal">
      <i class="icon-base ti tabler-calendar-event"></i>
    </div>
    <div>
      <h5 class="mansaba-page-title mb-0">Periode Daftar Ulang</h5>
      <p class="mansaba-page-subtitle">Atur jadwal buka, tutup, dan status aktif per tingkat kelas</p>
    </div>
  </div>
  <a href="{{ route('admin.daftar-ulang.index') }}" class="mansaba-btn-outline">
    <i class="icon-base ti tabler-checklist"></i> Verifikasi
  </a>
</div>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="mansaba-panel">
      <div class="mansaba-panel-head">
        <h6 class="mansaba-panel-title" id="periode-form-title">Tambah / Ubah Periode</h6>
      </div>
      <div class="mansaba-panel-body">
        <form class="mansaba-form" action="{{ route('admin.daftar-ulang-periode.store') }}" method="POST">
          @csrf
          <input type="hidden" id="periode_id" name="id" value="{{ old('id') }}">

          <div class="mb-3">
            <label for="tahun_ajaran" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('tahun_ajaran') is-invalid @enderror" id="tahun_ajaran" name="tahun_ajaran" placeholder="Contoh: 2026/2027" value="{{ old('tahun_ajaran') }}" required>
            @error('tahun_ajaran')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="kelas_target" class="form-label">Kelas Target <span class="text-danger">*</span></label>
            <select class="form-select @error('kelas_target') is-invalid @enderror" id="kelas_target" name="kelas_target" required>
              <option value="">Pilih Kelas Target</option>
              <option value="X" {{ old('kelas_target') == 'X' ? 'selected' : '' }}>Kelas X</option>
              <option value="XI" {{ old('kelas_target') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
              <option value="XII" {{ old('kelas_target') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
            </select>
            @error('kelas_target')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="row g-3 mb-3">
            <div class="col-6">
              <label for="tanggal_buka" class="form-label">Tanggal Buka <span class="text-danger">*</span></label>
              <input type="date" class="form-control @error('tanggal_buka') is-invalid @enderror" id="tanggal_buka" name="tanggal_buka" value="{{ old('tanggal_buka') }}" required>
              @error('tanggal_buka')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-6">
              <label for="tanggal_tutup" class="form-label">Tanggal Tutup <span class="text-danger">*</span></label>
              <input type="date" class="form-control @error('tanggal_tutup') is-invalid @enderror" id="tanggal_tutup" name="tanggal_tutup" value="{{ old('tanggal_tutup') }}" required>
              @error('tanggal_tutup')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="p-3 mb-3" style="border:1px solid var(--bs-border-color,#e3e8e6); border-radius:5px; background:#f8faf9;">
            <div class="form-check form-switch mb-0">
              <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold" for="is_active">Aktifkan Periode Ini</label>
            </div>
            <div class="form-text mt-1 mb-0">Mengaktifkan periode ini otomatis menonaktifkan periode lain untuk kelas target yang sama.</div>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <button type="reset" class="mansaba-btn-outline" id="btn-reset-periode">Atur Ulang</button>
            <button type="submit" class="mansaba-btn-primary">
              <i class="icon-base ti tabler-device-floppy"></i> Simpan Periode
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="mansaba-panel h-100">
      <div class="mansaba-panel-head d-flex align-items-center justify-content-between">
        <h6 class="mansaba-panel-title">Daftar Periode</h6>
        <span class="mansaba-badge is-neutral">{{ $periodes->count() }} periode</span>
      </div>
      <div class="table-responsive">
        <table class="table mansaba-table mb-0">
          <thead>
            <tr>
              <th>Tahun Ajaran</th>
              <th>Kelas</th>
              <th>Jadwal</th>
              <th>Status</th>
              <th class="text-end" style="width:72px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($periodes as $periode)
              <tr>
                <td><span class="fw-semibold mansaba-text-strong">{{ $periode->tahun_ajaran }}</span></td>
                <td><span class="mansaba-badge is-emerald">Kelas {{ $periode->kelas_target }}</span></td>
                <td class="mansaba-muted-sm text-nowrap">
                  {{ $periode->tanggal_buka->locale('id')->translatedFormat('d M Y') }} – {{ $periode->tanggal_tutup->locale('id')->translatedFormat('d M Y') }}
                </td>
                <td>
                  @if(!$periode->is_active)
                    <span class="mansaba-badge is-neutral">Nonaktif</span>
                  @elseif(today()->lt($periode->tanggal_buka))
                    <span class="mansaba-badge is-warning">Belum Buka</span>
                  @elseif(today()->gt($periode->tanggal_tutup))
                    <span class="mansaba-badge is-danger">Sudah Tutup</span>
                  @else
                    <span class="mansaba-badge is-success">Berjalan</span>
                  @endif
                </td>
                <td class="text-end">
                  <button type="button" class="mansaba-action-btn btn-edit-periode"
                    data-id="{{ $periode->id }}"
                    data-tahun="{{ $periode->tahun_ajaran }}"
                    data-kelas="{{ $periode->kelas_target }}"
                    data-buka="{{ $periode->tanggal_buka->format('Y-m-d') }}"
                    data-tutup="{{ $periode->tanggal_tutup->format('Y-m-d') }}"
                    data-active="{{ $periode->is_active ? '1' : '0' }}"
                    title="Ubah">
                    <i class="icon-base ti tabler-pencil"></i>
                  </button>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5">
                  <div class="mansaba-empty">
                    <div class="mansaba-empty-icon"><i class="icon-base ti tabler-calendar-off"></i></div>
                    <div class="fw-semibold mansaba-text-strong mb-1">Belum ada periode daftar ulang</div>
                    <p class="mansaba-muted-sm mb-0">Tambahkan periode baru melalui formulir di samping.</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const editButtons = document.querySelectorAll('.btn-edit-periode');
  const idInput = document.getElementById('periode_id');
  const tahunInput = document.getElementById('tahun_ajaran');
  const kelasInput = document.getElementById('kelas_target');
  const bukaInput = document.getElementById('tanggal_buka');
  const tutupInput = document.getElementById('tanggal_tutup');
  const activeInput = document.getElementById('is_active');
  const formTitle = document.getElementById('periode-form-title');
  const resetBtn = document.getElementById('btn-reset-periode');

  editButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      idInput.value = this.getAttribute('data-id');
      tahunInput.value = this.getAttribute('data-tahun');
      kelasInput.value = this.getAttribute('data-kelas');
      bukaInput.value = this.getAttribute('data-buka');
      tutupInput.value = this.getAttribute('data-tutup');
      activeInput.checked = this.getAttribute('data-active') === '1';
      if (formTitle) formTitle.textContent = 'Ubah Periode';
    });
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', function() {
      idInput.value = '';
      if (formTitle) formTitle.textContent = 'Tambah / Ubah Periode';
    });
  }
});
</script>
@endsection
