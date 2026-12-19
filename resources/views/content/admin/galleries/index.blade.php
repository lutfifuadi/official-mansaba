@extends('layouts/contentNavbarLayout')

@section('title', 'Kelola Galeri')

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
        <i class="icon-base ti tabler-photo"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">Galeri</h5>
        <p class="mansaba-page-subtitle">Kelola album foto kegiatan, fasilitas, dan dokumentasi madrasah</p>
      </div>
    </div>
    <a href="{{ route('admin.galleries.create') }}" class="mansaba-btn-primary">
      <i class="icon-base ti tabler-plus"></i> Tambah Galeri
    </a>
  </div>

  <div class="mansaba-panel">
    <div class="mansaba-panel-head d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <h6 class="mansaba-panel-title">Daftar Album Galeri</h6>
        <span class="mansaba-badge is-neutral">{{ $galleries->total() }} album</span>
      </div>
      <div class="mansaba-search-wrap">
        <i class="icon-base ti tabler-search"></i>
        <input type="text" class="mansaba-search-input" data-table-search="#table-galleries" placeholder="Cari judul atau kategori...">
      </div>
    </div>

    <div class="table-responsive">
      <table class="table mansaba-table mb-0" id="table-galleries">
        <thead>
          <tr>
            <th style="width:52px;">#</th>
            <th>Album</th>
            <th>Pratinjau Foto</th>
            <th>Kategori</th>
            <th class="text-end" style="width:104px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($galleries as $item)
            <tr>
              <td class="mansaba-muted-sm">{{ $galleries->firstItem() + $loop->index }}</td>
              <td>
                <div class="fw-semibold mansaba-text-strong">{{ $item->title }}</div>
                <div class="mansaba-muted-xs">{{ $item->images->count() }} foto</div>
              </td>
              <td>
                @if($item->images->count() > 0)
                  <div class="d-flex align-items-center gap-1">
                    @foreach($item->images->take(4) as $gi)
                      <img src="{{ \App\Helpers\StorageHelper::url($gi->image) }}" alt="{{ $item->title }}" class="mansaba-thumb">
                    @endforeach
                    @if($item->images->count() > 4)
                      <span class="mansaba-badge is-neutral" style="height:40px; padding:0 0.6rem;">+{{ $item->images->count() - 4 }}</span>
                    @endif
                  </div>
                @else
                  <span class="mansaba-badge is-neutral">Tidak ada gambar</span>
                @endif
              </td>
              <td>
                @if($item->category)
                  <span class="mansaba-badge is-emerald">{{ $item->category }}</span>
                @else
                  <span class="mansaba-muted-sm">—</span>
                @endif
              </td>
              <td>
                <div class="d-flex align-items-center justify-content-end gap-1">
                  <a href="{{ route('admin.galleries.edit', $item->id) }}" class="mansaba-action-btn" title="Ubah">
                    <i class="icon-base ti tabler-pencil"></i>
                  </a>
                  <form action="{{ route('admin.galleries.destroy', $item->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Yakin ingin menghapus galeri ini?')">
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
                  <div class="mansaba-empty-icon"><i class="icon-base ti tabler-photo-off"></i></div>
                  <div class="fw-semibold mansaba-text-strong mb-1">Belum ada album galeri</div>
                  <p class="mansaba-muted-sm mb-3">Unggah dokumentasi foto kegiatan madrasah pertama Anda.</p>
                  <a href="{{ route('admin.galleries.create') }}" class="mansaba-btn-primary">
                    <i class="icon-base ti tabler-plus"></i> Tambah Galeri
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($galleries->hasPages())
      <div class="mansaba-panel-foot d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="mansaba-muted-xs">Menampilkan {{ $galleries->firstItem() }}–{{ $galleries->lastItem() }} dari {{ $galleries->total() }} album</span>
        {{ $galleries->links() }}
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
