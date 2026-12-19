@extends('layouts/contentNavbarLayout')

@section('title', isset($news) ? 'Ubah Berita' : 'Tambah Berita')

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

  {{-- Page Header --}}
  <div class="mansaba-page-head d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="mansaba-page-icon mansaba-icon-emerald">
        <i class="icon-base ti tabler-news"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">{{ isset($news) ? 'Ubah Berita' : 'Tambah Berita Baru' }}</h5>
        <p class="mansaba-page-subtitle">{{ isset($news) ? 'Perbarui konten, gambar sampul, atau status publikasi berita' : 'Tulis artikel baru untuk dipublikasikan di website resmi' }}</p>
      </div>
    </div>
    <a href="{{ route('admin.news.index') }}" class="mansaba-btn-outline">
      <i class="icon-base ti tabler-arrow-left"></i> Kembali
    </a>
  </div>

  <form id="news-form" class="mansaba-form" action="{{ isset($news) ? route('admin.news.update', $news->id) : route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($news)
      @method('PUT')
    @endisset

    <div class="row g-4">
      {{-- Main Content Column --}}
      <div class="col-lg-8">
        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Konten Berita</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="title" class="form-label">Judul Berita <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                value="{{ old('title', isset($news) ? $news->title : '') }}" placeholder="Contoh: Siswa MAN 1 Kota Bandung Raih Juara Nasional" required>
              @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-0">
              <label for="content" class="form-label">Isi Konten <span class="text-danger">*</span></label>
              <div id="quill-editor" style="min-height: 320px; border-radius: 5px;">{!! old('content', isset($news) ? $news->content : '') !!}</div>
              <textarea class="d-none" id="content" name="content">{{ old('content', isset($news) ? $news->content : '') }}</textarea>
              @error('content')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      {{-- Sidebar Settings Column --}}
      <div class="col-lg-4">
        <div class="mansaba-panel mb-4">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Pengaturan Publikasi</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="category" class="form-label">Kategori</label>
              <select class="form-select @error('category') is-invalid @enderror" id="category" name="category">
                <option value="">Pilih Kategori</option>
                <option value="Akademik" {{ old('category', isset($news) ? $news->category : '') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                <option value="Non-Akademik" {{ old('category', isset($news) ? $news->category : '') == 'Non-Akademik' ? 'selected' : '' }}>Non-Akademik</option>
                <option value="Pengumuman" {{ old('category', isset($news) ? $news->category : '') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                <option value="Kegiatan" {{ old('category', isset($news) ? $news->category : '') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                <option value="Prestasi" {{ old('category', isset($news) ? $news->category : '') == 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
              </select>
              @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="author" class="form-label">Penulis</label>
              <input type="text" class="form-control @error('author') is-invalid @enderror" id="author" name="author"
                value="{{ old('author', isset($news) ? $news->author : auth()->user()->name) }}">
              @error('author')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="published_at" class="form-label">Tanggal Publikasi</label>
              <input type="date" class="form-control @error('published_at') is-invalid @enderror" id="published_at" name="published_at"
                value="{{ old('published_at', isset($news) && $news->published_at ? $news->published_at->format('Y-m-d') : '') }}">
              @error('published_at')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="p-3 rounded" style="border:1px solid var(--bs-border-color,#e3e8e6); border-radius:5px !important; background:#f8faf9;">
              <div class="form-check form-switch mb-0">
                <input type="hidden" name="is_published" value="0">
                <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1"
                  {{ old('is_published', isset($news) ? $news->is_published : false) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="is_published">Publikasikan Berita</label>
              </div>
              <div class="form-text mt-1 mb-0">Jika nonaktif, berita akan disimpan sebagai draf.</div>
            </div>
          </div>
        </div>

        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Gambar Sampul</h6>
          </div>
          <div class="mansaba-panel-body">
            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image"
              accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
            <div class="form-text mb-2">Format: JPG, PNG, GIF, atau WebP.</div>
            @error('image')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            @isset($news)
              @if($news->image)
                <div class="mansaba-preview-box mt-2">
                  <img src="{{ \App\Helpers\StorageHelper::url($news->image) }}" alt="{{ $news->title }}">
                  <div class="form-text mt-2">Kosongkan jika tidak ingin mengganti gambar.</div>
                </div>
              @endif
            @endisset
          </div>
        </div>
      </div>

      {{-- Action Bar --}}
      <div class="col-12">
        <div class="mansaba-form-actions">
          <a href="{{ route('admin.news.index') }}" class="mansaba-btn-outline">Batal</a>
          <button type="submit" class="mansaba-btn-primary">
            <i class="icon-base ti tabler-device-floppy"></i>
            {{ isset($news) ? 'Perbarui Berita' : 'Simpan Berita' }}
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
      placeholder: 'Tulis konten berita di sini...',
      modules: {
        toolbar: {
          container: [
            [{ 'header': [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            ['blockquote', 'code-block'],
            [{ 'align': [] }],
            ['link', 'image'],
            ['clean']
          ],
          handlers: {
            image: imageHandler
          }
        }
      }
    });

    function imageHandler() {
      var input = document.createElement('input');
      input.setAttribute('type', 'file');
      input.setAttribute('accept', 'image/jpeg,image/png,image/jpg,image/gif,image/webp');
      input.click();

      input.onchange = function() {
        var file = input.files[0];
        if (!file) return;

        var formData = new FormData();
        formData.append('image', file);
        formData.append('_token', '{{ csrf_token() }}');

        var range = quill.getSelection(true);
        var toolbar = quill.getModule('toolbar');
        var btn = toolbar.container.querySelector('.ql-image');
        btn.classList.add('ql-loading');

        fetch('{{ route("admin.upload.image") }}', {
          method: 'POST',
          body: formData
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          if (data.url) {
            quill.insertEmbed(range.index, 'image', data.url);
            quill.setSelection(range.index + 1);
          }
        })
        .catch(function() {
          alert('Gagal mengunggah gambar. Silakan coba lagi.');
        })
        .finally(function() {
          btn.classList.remove('ql-loading');
        });
      };
    }

    var form = document.getElementById('news-form');
    var contentInput = document.getElementById('content');
    if (form && contentInput) {
      form.addEventListener('submit', function() {
        contentInput.value = quill.root.innerHTML;
      });
    }
  });
</script>
@endsection
