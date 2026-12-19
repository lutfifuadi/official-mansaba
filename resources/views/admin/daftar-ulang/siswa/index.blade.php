@extends('layouts/contentNavbarLayout')

@section('title', 'Data Siswa Daftar Ulang')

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
    <div class="mansaba-page-icon mansaba-icon-emerald">
      <i class="icon-base ti tabler-users"></i>
    </div>
    <div>
      <h5 class="mansaba-page-title mb-0">Data Siswa Daftar Ulang</h5>
      <p class="mansaba-page-subtitle">Total terdaftar: <strong>{{ number_format($siswas->total()) }}</strong> siswa</p>
    </div>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.daftar-ulang.index') }}" class="mansaba-btn-outline">
      <i class="icon-base ti tabler-checklist"></i> Verifikasi
    </a>
    <a href="{{ route('admin.daftar-ulang-siswa.create') }}" class="mansaba-btn-primary">
      <i class="icon-base ti tabler-plus"></i> Tambah Siswa
    </a>
  </div>
</div>

<div class="mansaba-panel">
  <div class="mansaba-panel-head d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-2">
      <h6 class="mansaba-panel-title">Daftar Siswa</h6>
      <span class="mansaba-badge is-neutral">{{ number_format($siswas->total()) }} siswa</span>
    </div>
    <form action="" method="GET" class="d-flex flex-wrap align-items-center gap-2">
      <select name="kelas_tujuan" class="form-select form-select-sm" style="width:auto; border-radius:5px; box-shadow:none;" onchange="this.form.submit()">
        <option value="">Semua Kelas</option>
        <option value="X" {{ request('kelas_tujuan') === 'X' ? 'selected' : '' }}>Kelas X</option>
        <option value="XI" {{ request('kelas_tujuan') === 'XI' ? 'selected' : '' }}>Kelas XI</option>
        <option value="XII" {{ request('kelas_tujuan') === 'XII' ? 'selected' : '' }}>Kelas XII</option>
      </select>
      <div class="mansaba-search-wrap" style="min-width:220px;">
        <i class="icon-base ti tabler-search"></i>
        <input type="text" name="search" class="mansaba-search-input" placeholder="Cari nama atau NIS..." value="{{ request('search') }}">
      </div>
      <button type="submit" class="mansaba-btn-outline" style="padding:0.4rem 0.75rem;">Cari</button>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table mansaba-table mb-0">
      <thead>
        <tr>
          <th style="width:56px;">#</th>
          <th>NIS</th>
          <th>Nama Lengkap</th>
          <th>Kelas / Sekolah Asal</th>
          <th>Tujuan</th>
          <th>Jurusan</th>
          <th>Periode</th>
          <th class="text-end" style="width:104px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($siswas as $index => $siswa)
          <tr>
            <td class="mansaba-muted-sm">{{ $siswas->firstItem() + $index }}</td>
            <td><code class="fw-semibold" style="color:#14533c;">{{ $siswa->nis }}</code></td>
            <td><span class="fw-semibold mansaba-text-strong">{{ $siswa->nama_lengkap }}</span></td>
            <td class="mansaba-muted-sm">{{ $siswa->kelas_asal }}</td>
            <td><span class="mansaba-badge is-emerald">Kelas {{ $siswa->kelas_tujuan }}</span></td>
            <td>
              @if($siswa->jurusan)
                <span class="mansaba-badge is-info">{{ $siswa->jurusan }}</span>
              @else
                <span class="mansaba-muted-sm">—</span>
              @endif
            </td>
            <td class="mansaba-muted-sm text-nowrap">{{ $siswa->periode->tahun_ajaran ?? '-' }}</td>
            <td>
              <div class="d-flex align-items-center justify-content-end gap-1">
                <a href="{{ route('admin.daftar-ulang-siswa.edit', $siswa->id) }}" class="mansaba-action-btn" title="Ubah">
                  <i class="icon-base ti tabler-pencil"></i>
                </a>
                @if(in_array(auth()->user()->role, ['super_admin', 'admin', 'operator']))
                  <button type="button" class="mansaba-action-btn is-danger btn-delete-siswa" data-siswa-id="{{ $siswa->id }}" data-nama="{{ $siswa->nama_lengkap }}" title="Hapus">
                    <i class="icon-base ti tabler-trash"></i>
                  </button>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8">
              <div class="mansaba-empty">
                <div class="mansaba-empty-icon"><i class="icon-base ti tabler-users-minus"></i></div>
                <div class="fw-semibold mansaba-text-strong mb-1">Tidak ada data siswa ditemukan</div>
                <p class="mansaba-muted-sm mb-3">Coba ubah kata kunci pencarian atau tambahkan data siswa baru.</p>
                <a href="{{ route('admin.daftar-ulang-siswa.create') }}" class="mansaba-btn-primary">
                  <i class="icon-base ti tabler-plus"></i> Tambah Siswa
                </a>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($siswas->hasPages())
    <div class="mansaba-panel-foot d-flex flex-wrap align-items-center justify-content-between gap-2">
      <span class="mansaba-muted-xs">Menampilkan {{ $siswas->firstItem() }}–{{ $siswas->lastItem() }} dari {{ number_format($siswas->total()) }} siswa</span>
      {{ $siswas->appends(request()->query())->links() }}
    </div>
  @endif
</div>

<form id="delete-form" action="" method="POST" class="d-none">
  @csrf
  @method('DELETE')
</form>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const deleteButtons = document.querySelectorAll('.btn-delete-siswa');
  const deleteForm = document.getElementById('delete-form');

  deleteButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      const id = this.getAttribute('data-siswa-id');
      const nama = this.getAttribute('data-nama');

      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: `Data siswa "${nama}" akan dihapus permanen dari sistem!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          deleteForm.action = `/admin/daftar-ulang/siswa/${id}`;
          deleteForm.submit();
        }
      });
    });
  });
});
</script>
@endsection
