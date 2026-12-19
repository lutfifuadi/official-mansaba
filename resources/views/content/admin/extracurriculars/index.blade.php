@extends('layouts/contentNavbarLayout')

@section('title', 'Kelola Ekstrakurikuler')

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
      <div class="mansaba-page-icon mansaba-icon-sky">
        <i class="icon-base ti tabler-users-group"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">Ekstrakurikuler</h5>
        <p class="mansaba-page-subtitle">Kelola unit kegiatan ekstrakurikuler, pembina, dan jadwal latihan</p>
      </div>
    </div>
    <a href="{{ route('admin.extracurriculars.create') }}" class="mansaba-btn-primary">
      <i class="icon-base ti tabler-plus"></i> Tambah Ekstrakurikuler
    </a>
  </div>

  <div class="mansaba-panel">
    <div class="mansaba-panel-head d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <h6 class="mansaba-panel-title">Daftar Ekstrakurikuler</h6>
        <span class="mansaba-badge is-neutral">{{ $extracurriculars->total() }} unit</span>
      </div>
      <div class="mansaba-search-wrap">
        <i class="icon-base ti tabler-search"></i>
        <input type="text" class="mansaba-search-input" data-table-search="#table-ekskul" placeholder="Cari nama, pembina, kategori...">
      </div>
    </div>

    <div class="table-responsive">
      <table class="table mansaba-table mb-0" id="table-ekskul">
        <thead>
          <tr>
            <th style="width:52px;">#</th>
            <th>Ekstrakurikuler</th>
            <th>Pembina</th>
            <th>Kategori</th>
            <th>Jadwal</th>
            <th class="text-end" style="width:128px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($extracurriculars as $item)
            <tr>
              <td class="mansaba-muted-sm">{{ $extracurriculars->firstItem() + $loop->index }}</td>
              <td>
                <div class="d-flex align-items-center gap-3">
                  @if(!empty($item->image))
                    <img src="{{ \App\Helpers\StorageHelper::url($item->image) }}" alt="{{ $item->name }}" class="mansaba-thumb">
                  @else
                    <span class="mansaba-thumb-placeholder"><i class="icon-base ti tabler-users"></i></span>
                  @endif
                  <span class="fw-semibold mansaba-text-strong">{{ $item->name }}</span>
                </div>
              </td>
              <td class="mansaba-text-sm">{{ $item->coach ?? '—' }}</td>
              <td>
                @if(!empty($item->category))
                  <span class="mansaba-badge is-info">{{ $item->category }}</span>
                @else
                  <span class="mansaba-muted-sm">—</span>
                @endif
              </td>
              <td class="mansaba-muted-sm">{{ $item->schedule ?? '—' }}</td>
              <td>
                <div class="d-flex align-items-center justify-content-end gap-1">
                  <a href="{{ route('public.extracurricular-detail', $item->slug ?? $item->id) }}" target="_blank" rel="noopener" class="mansaba-action-btn is-view" title="Lihat di Website">
                    <i class="icon-base ti tabler-eye"></i>
                  </a>
                  <a href="{{ route('admin.extracurriculars.edit', $item->id) }}" class="mansaba-action-btn" title="Ubah">
                    <i class="icon-base ti tabler-pencil"></i>
                  </a>
                  <form action="{{ route('admin.extracurriculars.destroy', $item->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Yakin ingin menghapus ekstrakurikuler ini?')">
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
              <td colspan="6">
                <div class="mansaba-empty">
                  <div class="mansaba-empty-icon"><i class="icon-base ti tabler-users-minus"></i></div>
                  <div class="fw-semibold mansaba-text-strong mb-1">Belum ada data ekstrakurikuler</div>
                  <p class="mansaba-muted-sm mb-3">Tambahkan unit kegiatan ekstrakurikuler agar dapat diakses siswa.</p>
                  <a href="{{ route('admin.extracurriculars.create') }}" class="mansaba-btn-primary">
                    <i class="icon-base ti tabler-plus"></i> Tambah Ekstrakurikuler
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($extracurriculars->hasPages())
      <div class="mansaba-panel-foot d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="mansaba-muted-xs">Menampilkan {{ $extracurriculars->firstItem() }}–{{ $extracurriculars->lastItem() }} dari {{ $extracurriculars->total() }} unit</span>
        {{ $extracurriculars->links() }}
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
