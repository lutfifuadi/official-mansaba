@extends('layouts/contentNavbarLayout')

@section('title', 'Kelola Layanan')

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
        <i class="icon-base ti tabler-apps"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">Layanan Daring</h5>
        <p class="mansaba-page-subtitle">Kelola daftar layanan publik, tautan, persyaratan, dan prosedur</p>
      </div>
    </div>
    <a href="{{ route('admin.services.create') }}" class="mansaba-btn-primary">
      <i class="icon-base ti tabler-plus"></i> Tambah Layanan
    </a>
  </div>

  <div class="mansaba-panel">
    <div class="mansaba-panel-head d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <h6 class="mansaba-panel-title">Daftar Layanan</h6>
        <span class="mansaba-badge is-neutral">{{ $services->total() }} item</span>
      </div>
      <div class="mansaba-search-wrap">
        <i class="icon-base ti tabler-search"></i>
        <input type="text" class="mansaba-search-input" data-table-search="#table-services" placeholder="Cari nama, kategori, URL...">
      </div>
    </div>

    <div class="table-responsive">
      <table class="table mansaba-table mb-0" id="table-services">
        <thead>
          <tr>
            <th style="width:68px;">Urutan</th>
            <th>Nama Layanan</th>
            <th>Ikon</th>
            <th>Kategori</th>
            <th>Tautan</th>
            <th>Status</th>
            <th class="text-end" style="width:104px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($services as $item)
            <tr>
              <td><span class="mansaba-badge is-neutral">{{ $item->sort_order }}</span></td>
              <td class="fw-semibold mansaba-text-strong">{{ $item->name }}</td>
              <td>
                <span class="d-inline-flex align-items-center gap-2">
                  <span class="mansaba-mini-icon" style="background: {{ ($item->icon_color ?: '#14533c') }}18; color: {{ $item->icon_color ?: '#14533c' }};">
                    <i class="icon-base ti tabler-{{ $item->icon ?: 'apps' }}"></i>
                  </span>
                  <code class="small">{{ $item->icon }}</code>
                </span>
              </td>
              <td>
                @if($item->category)
                  <span class="mansaba-badge is-warning">{{ $item->category }}</span>
                @else
                  <span class="mansaba-muted-sm">—</span>
                @endif
              </td>
              <td>
                @if($item->url && $item->url !== '#')
                  <a href="{{ $item->url }}" target="_blank" rel="noopener" class="text-truncate d-inline-block small" style="max-width:220px; color:#14533c;">
                    {{ $item->url }}
                  </a>
                @else
                  <span class="mansaba-muted-sm">—</span>
                @endif
              </td>
              <td>
                @if($item->is_active)
                  <span class="mansaba-badge is-success">Aktif</span>
                @else
                  <span class="mansaba-badge is-neutral">Nonaktif</span>
                @endif
              </td>
              <td>
                <div class="d-flex align-items-center justify-content-end gap-1">
                  <a href="{{ route('admin.services.edit', $item->id) }}" class="mansaba-action-btn" title="Ubah">
                    <i class="icon-base ti tabler-pencil"></i>
                  </a>
                  <form action="{{ route('admin.services.destroy', $item->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Yakin ingin menghapus layanan {{ $item->name }}?')">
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
              <td colspan="7">
                <div class="mansaba-empty">
                  <div class="mansaba-empty-icon"><i class="icon-base ti tabler-world-off"></i></div>
                  <div class="fw-semibold mansaba-text-strong mb-1">Belum ada layanan daring</div>
                  <p class="mansaba-muted-sm mb-3">Tambahkan layanan agar mudah diakses oleh siswa, orang tua, dan masyarakat.</p>
                  <a href="{{ route('admin.services.create') }}" class="mansaba-btn-primary">
                    <i class="icon-base ti tabler-plus"></i> Tambah Layanan
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($services->hasPages())
      <div class="mansaba-panel-foot d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="mansaba-muted-xs">Menampilkan {{ $services->firstItem() }}–{{ $services->lastItem() }} dari {{ $services->total() }} layanan</span>
        {{ $services->links() }}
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
