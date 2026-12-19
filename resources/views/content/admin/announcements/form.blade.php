@extends('layouts/contentNavbarLayout')

@section('title', isset($announcement) ? 'Ubah Pengumuman' : 'Tambah Pengumuman')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/quill/editor.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/quill/quill.js'])
@endsection

@section('content')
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
        <h5 class="mansaba-page-title mb-0">{{ isset($announcement) ? 'Ubah Pengumuman' : 'Tambah Pengumuman Baru' }}</h5>
        <p class="mansaba-page-subtitle">{{ isset($announcement) ? 'Perbarui isi atau jadwal tayang pengumuman' : 'Buat pengumuman baru untuk tampil di website resmi' }}</p>
      </div>
    </div>
    <a href="{{ route('admin.announcements.index') }}" class="mansaba-btn-outline">
      <i class="icon-base ti tabler-arrow-left"></i> Kembali
    </a>
  </div>

  <form id="announcement-form" class="mansaba-form" action="{{ isset($announcement) ? route('admin.announcements.update', $announcement->id) : route('admin.announcements.store') }}" method="POST">
    @csrf
    @isset($announcement)
      @method('PUT')
    @endisset

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Isi Pengumuman</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="title" class="form-label">Judul Pengumuman <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                value="{{ old('title', isset($announcement) ? $announcement->title : '') }}" placeholder="Contoh: Jadwal Penilaian Akhir Semester" required>
              @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-0">
              <label for="content" class="form-label">Konten <span class="text-danger">*</span></label>
              <div id="quill-editor" style="min-height: 280px; border-radius: 5px;">{!! old('content', isset($announcement) ? $announcement->content : '') !!}</div>
              <textarea class="d-none" id="content" name="content">{{ old('content', isset($announcement) ? $announcement->content : '') }}</textarea>
              @error('content')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Jadwal &amp; Status</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="published_at" class="form-label">Tanggal Publikasi</label>
              <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" id="published_at" name="published_at"
                value="{{ old('published_at', isset($announcement) && $announcement->published_at ? $announcement->published_at->format('Y-m-d\TH:i') : '') }}">
              @error('published_at')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="p-3" style="border:1px solid var(--bs-border-color,#e3e8e6); border-radius:5px; background:#f8faf9;">
              <div class="form-check form-switch mb-0">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                  {{ old('is_active', isset($announcement) ? $announcement->is_active : true) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="is_active">Pengumuman Aktif</label>
              </div>
              <div class="form-text mt-1 mb-0">Nonaktifkan jika pengumuman sudah selesai berlaku.</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="mansaba-form-actions">
          <a href="{{ route('admin.announcements.index') }}" class="mansaba-btn-outline">Batal</a>
          <button type="submit" class="mansaba-btn-primary">
            <i class="icon-base ti tabler-device-floppy"></i>
            {{ isset($announcement) ? 'Perbarui Pengumuman' : 'Simpan Pengumuman' }}
          </button>
        </div>
      </div>
    </div>
  </form>
@endsection

@section('page-script')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var quill = new Quill('#quill-editor', {
      theme: 'snow',
      placeholder: 'Tulis konten pengumuman di sini...',
      modules: {
        toolbar: [
          [{ 'header': [2, 3, false] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ 'list': 'ordered'}, { 'list': 'bullet' }],
          ['link'],
          ['clean']
        ]
      }
    });
    var form = document.getElementById('announcement-form');
    var input = document.getElementById('content');
    if (form && input) {
      form.addEventListener('submit', function() { input.value = quill.root.innerHTML; });
    }
  });
</script>
@endsection
