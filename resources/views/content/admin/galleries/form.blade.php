@extends('layouts/contentNavbarLayout')

@section('title', isset($gallery) ? 'Ubah Galeri' : 'Tambah Galeri')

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
      <div class="mansaba-page-icon mansaba-icon-emerald">
        <i class="icon-base ti tabler-photo"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">{{ isset($gallery) ? 'Ubah Galeri' : 'Tambah Galeri Baru' }}</h5>
        <p class="mansaba-page-subtitle">{{ isset($gallery) ? 'Perbarui judul album, kategori, atau kelola foto yang terunggah' : 'Buat album galeri foto baru untuk website resmi' }}</p>
      </div>
    </div>
    <a href="{{ route('admin.galleries.index') }}" class="mansaba-btn-outline">
      <i class="icon-base ti tabler-arrow-left"></i> Kembali
    </a>
  </div>

  <form id="gallery-form" class="mansaba-form" action="{{ isset($gallery) ? route('admin.galleries.update', $gallery->id) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($gallery)
      @method('PUT')
    @endisset

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="mansaba-panel mb-4">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Informasi Album</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="title" class="form-label">Judul Album <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                value="{{ old('title', isset($gallery) ? $gallery->title : '') }}" placeholder="Contoh: Dokumentasi Wisuda Kelas XII 2026" required>
              @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-0">
              <label for="description" class="form-label">Deskripsi</label>
              <div id="quill-editor" style="min-height: 220px; border-radius: 5px;">{!! old('description', isset($gallery) ? $gallery->description : '') !!}</div>
              <textarea class="d-none" id="description" name="description">{{ old('description', isset($gallery) ? $gallery->description : '') }}</textarea>
              @error('description')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        @isset($gallery)
          @if($gallery->images->count() > 0)
            <div class="mansaba-panel">
              <div class="mansaba-panel-head d-flex align-items-center justify-content-between">
                <h6 class="mansaba-panel-title">Foto Terunggah</h6>
                <span class="mansaba-badge is-neutral">{{ $gallery->images->count() }} foto</span>
              </div>
              <div class="mansaba-panel-body">
                <div class="row g-3">
                  @foreach($gallery->images as $gi)
                    <div class="col-6 col-sm-4 col-md-3">
                      <div class="position-relative" style="border:1px solid var(--bs-border-color,#e3e8e6); border-radius:5px; padding:4px; background:#f8faf9;">
                        <img src="{{ \App\Helpers\StorageHelper::url($gi->image) }}" alt="{{ $gallery->title }}" style="height:110px; width:100%; object-fit:cover; border-radius:4px; display:block;">
                        <button type="submit" form="delete-img-{{ $gi->id }}" class="mansaba-action-btn is-danger position-absolute top-0 end-0 m-2"
                          style="width:26px; height:26px; background:#ffffff;" title="Hapus Foto">
                          <i class="icon-base ti tabler-trash" style="font-size:0.85rem;"></i>
                        </button>
                      </div>
                    </div>
                  @endforeach
                </div>
                <div class="form-text mt-2">Klik ikon tempat sampah untuk menghapus foto tertentu.</div>
              </div>
            </div>
          @endif
        @endisset
      </div>

      <div class="col-lg-4">
        <div class="mansaba-panel mb-4">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Kategori</h6>
          </div>
          <div class="mansaba-panel-body">
            <label for="category" class="form-label">Pilih Kategori</label>
            <select class="form-select @error('category') is-invalid @enderror" id="category" name="category">
              <option value="">Pilih Kategori</option>
              <option value="Kegiatan" {{ old('category', isset($gallery) ? $gallery->category : '') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
              <option value="Akademik" {{ old('category', isset($gallery) ? $gallery->category : '') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
              <option value="Non-Akademik" {{ old('category', isset($gallery) ? $gallery->category : '') == 'Non-Akademik' ? 'selected' : '' }}>Non-Akademik</option>
              <option value="Fasilitas" {{ old('category', isset($gallery) ? $gallery->category : '') == 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
              <option value="Lainnya" {{ old('category', isset($gallery) ? $gallery->category : '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
            @error('category')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Unggah Foto</h6>
          </div>
          <div class="mansaba-panel-body">
            <label for="images" class="form-label">Pilih Gambar {!! isset($gallery) ? '' : '<span class="text-danger">*</span>' !!}</label>
            <input type="file" class="form-control @error('images.*') is-invalid @enderror" id="images" name="images[]"
              accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" multiple {{ isset($gallery) ? '' : 'required' }}>
            @error('images.*')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <div class="form-text mt-2">
              Bisa memilih lebih dari 1 foto sekaligus (`Ctrl + klik` atau `Shift + klik`).
              @isset($gallery) Foto baru akan ditambahkan ke album ini. @endisset
            </div>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="mansaba-form-actions">
          <a href="{{ route('admin.galleries.index') }}" class="mansaba-btn-outline">Batal</a>
          <button type="submit" class="mansaba-btn-primary">
            <i class="icon-base ti tabler-device-floppy"></i>
            {{ isset($gallery) ? 'Perbarui Galeri' : 'Simpan Galeri' }}
          </button>
        </div>
      </div>
    </div>
  </form>

  {{-- Form hapus foto individual di luar form utama (menghindari nested form tidak valid) --}}
  @isset($gallery)
    @foreach($gallery->images as $gi)
      <form id="delete-img-{{ $gi->id }}" action="{{ route('admin.galleries.image.delete', $gi->id) }}" method="POST" class="d-none" onsubmit="return confirm('Hapus foto ini?')">
        @csrf
        @method('DELETE')
      </form>
    @endforeach
  @endisset
@endsection

@section('page-script')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var quill = new Quill('#quill-editor', {
      theme: 'snow',
      placeholder: 'Tulis deskripsi album galeri di sini...',
      modules: {
        toolbar: [
          [{ 'header': [2, 3, false] }],
          ['bold', 'italic', 'underline'],
          [{ 'list': 'ordered'}, { 'list': 'bullet' }],
          ['link'],
          ['clean']
        ]
      }
    });

    var form = document.getElementById('gallery-form');
    var descInput = document.getElementById('description');
    if (form && descInput) {
      form.addEventListener('submit', function() {
        descInput.value = quill.root.innerHTML;
      });
    }
  });
</script>
@endsection
