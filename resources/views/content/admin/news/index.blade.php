@php use Illuminate\Support\Str; @endphp
@extends('layouts/contentNavbarLayout')

@section('title', 'Kelola Berita')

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

  {{-- Page Header --}}
  <div class="mansaba-page-head d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="mansaba-page-icon mansaba-icon-emerald">
        <i class="icon-base ti tabler-news"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">Berita</h5>
        <p class="mansaba-page-subtitle">Kelola artikel berita, informasi akademik, dan kegiatan madrasah</p>
      </div>
    </div>
    <a href="{{ route('admin.news.create') }}" class="mansaba-btn-primary">
      <i class="icon-base ti tabler-plus"></i> Tambah Berita
    </a>
  </div>

  {{-- Flat Table Panel --}}
  <div class="mansaba-panel">
    <div class="mansaba-panel-head d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <h6 class="mansaba-panel-title">Daftar Berita</h6>
        <span class="mansaba-badge is-neutral">{{ $news->total() }} item</span>
      </div>
      <div class="mansaba-search-wrap">
        <i class="icon-base ti tabler-search"></i>
        <input type="text" class="mansaba-search-input" data-table-search="#table-news" placeholder="Cari judul, kategori, penulis...">
      </div>
    </div>

    <div class="table-responsive">
      <table class="table mansaba-table mb-0" id="table-news">
        <thead>
          <tr>
            <th style="width:52px;">#</th>
            <th>Berita</th>
            <th>Kategori</th>
            <th>Penulis</th>
            <th>Publikasi</th>
            <th>Status</th>
            <th class="text-end" style="width:128px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($news as $item)
            <tr>
              <td class="mansaba-muted-sm">{{ $news->firstItem() + $loop->index }}</td>
              <td>
                <div class="d-flex align-items-center gap-3">
                  @if(!empty($item->image))
                    <img src="{{ \App\Helpers\StorageHelper::url($item->image) }}" alt="{{ $item->title }}" class="mansaba-thumb">
                  @else
                    <span class="mansaba-thumb-placeholder"><i class="icon-base ti tabler-news"></i></span>
                  @endif
                  <div class="min-w-0">
                    <div class="fw-semibold mansaba-text-strong text-truncate" style="max-width:360px;" title="{{ $item->title }}">
                      {{ Str::limit($item->title, 90) }}
                    </div>
                    <div class="mansaba-muted-xs text-truncate" style="max-width:320px;">/{{ $item->slug }}</div>
                  </div>
                </div>
              </td>
              <td>
                @php
                  $catTone = match($item->category) {
                    'Akademik' => 'is-emerald',
                    'Non-Akademik' => 'is-info',
                    'Pengumuman' => 'is-warning',
                    'Kegiatan' => 'is-success',
                    'Prestasi' => 'is-danger',
                    default => 'is-neutral',
                  };
                @endphp
                <span class="mansaba-badge {{ $catTone }}">{{ $item->category ?? 'Umum' }}</span>
              </td>
              <td class="mansaba-text-sm">{{ Str::limit($item->author, 24) }}</td>
              <td class="mansaba-muted-sm text-nowrap">{{ $item->published_at ? $item->published_at->locale('id')->translatedFormat('d M Y') : '-' }}</td>
              <td>
                @if($item->is_published)
                  <span class="mansaba-badge is-success">Terbit</span>
                @else
                  <span class="mansaba-badge is-warning">Draf</span>
                @endif
              </td>
              <td>
                <div class="d-flex align-items-center justify-content-end gap-1">
                  <a href="{{ route('public.news-detail', $item->slug) }}" target="_blank" rel="noopener" class="mansaba-action-btn is-view" title="Lihat di Website">
                    <i class="icon-base ti tabler-eye"></i>
                  </a>
                  <a href="{{ route('admin.news.edit', $item->id) }}" class="mansaba-action-btn" title="Ubah">
                    <i class="icon-base ti tabler-pencil"></i>
                  </a>
                  <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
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
                  <div class="mansaba-empty-icon"><i class="icon-base ti tabler-news-off"></i></div>
                  <div class="fw-semibold mansaba-text-strong mb-1">Belum ada data berita</div>
                  <p class="mansaba-muted-sm mb-3">Mulai tambahkan artikel berita pertama untuk portal madrasah.</p>
                  <a href="{{ route('admin.news.create') }}" class="mansaba-btn-primary">
                    <i class="icon-base ti tabler-plus"></i> Tambah Berita
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($news->hasPages())
      <div class="mansaba-panel-foot d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="mansaba-muted-xs">Menampilkan {{ $news->firstItem() }}–{{ $news->lastItem() }} dari {{ $news->total() }} berita</span>
        {{ $news->links() }}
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
