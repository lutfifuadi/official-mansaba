@extends('layouts/contentNavbarLayout')

@section('title', 'Kelola Prestasi')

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
      <div class="mansaba-page-icon mansaba-icon-amber">
        <i class="icon-base ti tabler-trophy"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">Prestasi</h5>
        <p class="mansaba-page-subtitle">Dokumentasikan capaian akademik dan non-akademik siswa madrasah</p>
      </div>
    </div>
    <a href="{{ route('admin.achievements.create') }}" class="mansaba-btn-primary">
      <i class="icon-base ti tabler-plus"></i> Tambah Prestasi
    </a>
  </div>

  <div class="mansaba-panel">
    <div class="mansaba-panel-head d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <h6 class="mansaba-panel-title">Daftar Prestasi</h6>
        <span class="mansaba-badge is-neutral">{{ $achievements->total() }} item</span>
      </div>
      <div class="mansaba-search-wrap">
        <i class="icon-base ti tabler-search"></i>
        <input type="text" class="mansaba-search-input" data-table-search="#table-achievements" placeholder="Cari judul, siswa, tingkat...">
      </div>
    </div>

    <div class="table-responsive">
      <table class="table mansaba-table mb-0" id="table-achievements">
        <thead>
          <tr>
            <th style="width:52px;">#</th>
            <th>Prestasi</th>
            <th>Nama Siswa</th>
            <th>Kategori</th>
            <th>Tingkat</th>
            <th>Ekstrakurikuler</th>
            <th>Tanggal</th>
            <th class="text-end" style="width:104px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($achievements as $item)
            <tr>
              <td class="mansaba-muted-sm">{{ $achievements->firstItem() + $loop->index }}</td>
              <td>
                <div class="d-flex align-items-center gap-3">
                  @if(!empty($item->image))
                    <img src="{{ \App\Helpers\StorageHelper::url($item->image) }}" alt="{{ $item->title }}" class="mansaba-thumb">
                  @else
                    <span class="mansaba-thumb-placeholder"><i class="icon-base ti tabler-trophy"></i></span>
                  @endif
                  <div class="fw-semibold mansaba-text-strong text-truncate" style="max-width:260px;" title="{{ $item->title }}">
                    {{ $item->title }}
                  </div>
                </div>
              </td>
              <td class="mansaba-text-sm">{{ $item->student_name }}</td>
              <td>
                <span class="mansaba-badge {{ $item->category === 'Akademik' ? 'is-emerald' : 'is-info' }}">{{ $item->category ?? '-' }}</span>
              </td>
              <td>
                @php
                  $levelTone = match($item->level) {
                    'Internasional' => 'is-success',
                    'Nasional' => 'is-emerald',
                    'Provinsi' => 'is-warning',
                    'Kota' => 'is-info',
                    default => 'is-neutral',
                  };
                @endphp
                <span class="mansaba-badge {{ $levelTone }}">{{ $item->level }}</span>
              </td>
              <td>
                @if($item->extracurriculars->isNotEmpty())
                  <div class="d-flex flex-wrap gap-1">
                    @foreach($item->extracurriculars as $ekskul)
                      <span class="mansaba-badge is-neutral">{{ $ekskul->name }}</span>
                    @endforeach
                  </div>
                @else
                  <span class="mansaba-muted-sm">—</span>
                @endif
              </td>
              <td class="mansaba-muted-sm text-nowrap">{{ $item->achievement_date ? $item->achievement_date->locale('id')->translatedFormat('d M Y') : '-' }}</td>
              <td>
                <div class="d-flex align-items-center justify-content-end gap-1">
                  <a href="{{ route('admin.achievements.edit', $item->id) }}" class="mansaba-action-btn" title="Ubah">
                    <i class="icon-base ti tabler-pencil"></i>
                  </a>
                  <form action="{{ route('admin.achievements.destroy', $item->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Yakin ingin menghapus prestasi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="mansaba-action-btn is-danger" title="Hapus">
                      <i class="icon-base ti tabler-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8">
                <div class="mansaba-empty">
                  <div class="mansaba-empty-icon"><i class="icon-base ti tabler-trophy-off"></i></div>
                  <div class="fw-semibold mansaba-text-strong mb-1">Belum ada data prestasi</div>
                  <p class="mansaba-muted-sm mb-3">Tambahkan pencapaian siswa untuk ditampilkan pada halaman publik Prestasi.</p>
                  <a href="{{ route('admin.achievements.create') }}" class="mansaba-btn-primary">
                    <i class="icon-base ti tabler-plus"></i> Tambah Prestasi
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($achievements->hasPages())
      <div class="mansaba-panel-foot d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="mansaba-muted-xs">Menampilkan {{ $achievements->firstItem() }}–{{ $achievements->lastItem() }} dari {{ $achievements->total() }} prestasi</span>
        {{ $achievements->links() }}
      </div>
    @endif
  </div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-table-search]').forEach(function (input) {
    const table = document.querySelector(input.dataset.tableSearch);
    if (!table) return;
    input.addEventListener('input', function () {
      const q = this.value.trim().toLowerCase();
      table.querySelectorAll('tbody tr').forEach(function (tr) {
        if (tr.querySelector('.mansaba-empty')) return;
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  });
});
</script>
@endsection
