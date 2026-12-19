@extends('layouts/contentNavbarLayout')

@section('title', 'Kelola Pengumuman')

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
        <i class="icon-base ti tabler-speakerphone"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">Pengumuman</h5>
        <p class="mansaba-page-subtitle">Kelola pengumuman resmi dan pemberitahuan penting madrasah</p>
      </div>
    </div>
    <a href="{{ route('admin.announcements.create') }}" class="mansaba-btn-primary">
      <i class="icon-base ti tabler-plus"></i> Tambah Pengumuman
    </a>
  </div>

  <div class="mansaba-panel">
    <div class="mansaba-panel-head d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <h6 class="mansaba-panel-title">Daftar Pengumuman</h6>
        <span class="mansaba-badge is-neutral">{{ $announcements->total() }} item</span>
      </div>
      <div class="mansaba-search-wrap">
        <i class="icon-base ti tabler-search"></i>
        <input type="text" class="mansaba-search-input" data-table-search="#table-announcements" placeholder="Cari judul atau status...">
      </div>
    </div>

    <div class="table-responsive">
      <table class="table mansaba-table mb-0" id="table-announcements">
        <thead>
          <tr>
            <th style="width:52px;">#</th>
            <th>Judul Pengumuman</th>
            <th>Status</th>
            <th>Tanggal Publikasi</th>
            <th class="text-end" style="width:104px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($announcements as $item)
            <tr>
              <td class="mansaba-muted-sm">{{ $announcements->firstItem() + $loop->index }}</td>
              <td>
                <div class="fw-semibold mansaba-text-strong text-truncate" style="max-width:440px;" title="{{ $item->title }}">
                  {{ $item->title }}
                </div>
              </td>
              <td>
                @if($item->is_active)
                  <span class="mansaba-badge is-success">Aktif</span>
                @else
                  <span class="mansaba-badge is-neutral">Nonaktif</span>
                @endif
              </td>
              <td class="mansaba-muted-sm text-nowrap">{{ $item->published_at ? $item->published_at->locale('id')->translatedFormat('d M Y, H:i') : '-' }}</td>
              <td>
                <div class="d-flex align-items-center justify-content-end gap-1">
                  <a href="{{ route('admin.announcements.edit', $item->id) }}" class="mansaba-action-btn" title="Ubah">
                    <i class="icon-base ti tabler-pencil"></i>
                  </a>
                  <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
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
              <td colspan="5">
                <div class="mansaba-empty">
                  <div class="mansaba-empty-icon"><i class="icon-base ti tabler-speakerphone-off"></i></div>
                  <div class="fw-semibold mansaba-text-strong mb-1">Belum ada pengumuman</div>
                  <p class="mansaba-muted-sm mb-3">Tambahkan pengumuman agar informasi penting segera tampil kepada warga madrasah.</p>
                  <a href="{{ route('admin.announcements.create') }}" class="mansaba-btn-primary">
                    <i class="icon-base ti tabler-plus"></i> Tambah Pengumuman
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($announcements->hasPages())
      <div class="mansaba-panel-foot d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="mansaba-muted-xs">Menampilkan {{ $announcements->firstItem() }}–{{ $announcements->lastItem() }} dari {{ $announcements->total() }} pengumuman</span>
        {{ $announcements->links() }}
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
