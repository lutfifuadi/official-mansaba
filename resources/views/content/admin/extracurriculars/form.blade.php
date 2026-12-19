@extends('layouts/contentNavbarLayout')

@section('title', isset($extracurricular) ? 'Ubah Ekstrakurikuler' : 'Tambah Ekstrakurikuler')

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
      <div class="mansaba-page-icon mansaba-icon-sky">
        <i class="icon-base ti tabler-users-group"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">{{ isset($extracurricular) ? 'Ubah Ekstrakurikuler' : 'Tambah Ekstrakurikuler Baru' }}</h5>
        <p class="mansaba-page-subtitle">{{ isset($extracurricular) ? 'Perbarui profil, pembina, atau jadwal kegiatan' : 'Tambahkan unit ekstrakurikuler baru ke portal' }}</p>
      </div>
    </div>
    <a href="{{ route('admin.extracurriculars.index') }}" class="mansaba-btn-outline">
      <i class="icon-base ti tabler-arrow-left"></i> Kembali
    </a>
  </div>

  <form id="extracurricular-form" class="mansaba-form" action="{{ isset($extracurricular) ? route('admin.extracurriculars.update', $extracurricular->id) : route('admin.extracurriculars.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($extracurricular)
      @method('PUT')
    @endisset

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Profil Kegiatan</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="name" class="form-label">Nama Ekstrakurikuler <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name', isset($extracurricular) ? $extracurricular->name : '') }}" placeholder="Contoh: Pramuka, Paskibra, ROHIS" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-0">
              <label for="description" class="form-label">Deskripsi</label>
              <div id="quill-editor" style="min-height: 240px; border-radius: 5px;">{!! old('description', isset($extracurricular) ? $extracurricular->description : '') !!}</div>
              <textarea class="d-none" id="description" name="description">{{ old('description', isset($extracurricular) ? $extracurricular->description : '') }}</textarea>
              @error('description')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="mansaba-panel mb-4">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Pembina &amp; Jadwal</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="coach" class="form-label">Pembina</label>
              <input type="text" class="form-control @error('coach') is-invalid @enderror" id="coach" name="coach"
                value="{{ old('coach', isset($extracurricular) ? $extracurricular->coach : '') }}" placeholder="Nama guru pembina">
              @error('coach')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="category" class="form-label">Kategori</label>
              <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category"
                value="{{ old('category', isset($extracurricular) ? $extracurricular->category : '') }}" placeholder="Contoh: Olahraga, Seni, Keagamaan">
              @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-0">
              <label for="schedule" class="form-label">Jadwal Latihan</label>
              <input type="text" class="form-control @error('schedule') is-invalid @enderror" id="schedule" name="schedule"
                value="{{ old('schedule', isset($extracurricular) ? $extracurricular->schedule : '') }}" placeholder="Contoh: Senin &amp; Rabu, 15.00–17.00">
              @error('schedule')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Gambar / Logo</h6>
          </div>
          <div class="mansaba-panel-body">
            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image"
              accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
            <div class="form-text mb-2">Format: JPG, PNG, GIF, atau WebP.</div>
            @error('image')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            @isset($extracurricular)
              @if($extracurricular->image)
                <div class="mansaba-preview-box mt-2">
                  <img src="{{ \App\Helpers\StorageHelper::url($extracurricular->image) }}" alt="{{ $extracurricular->name }}">
                  <div class="form-text mt-2">Kosongkan jika tidak ingin mengganti gambar.</div>
                </div>
              @endif
            @endisset
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="mansaba-form-actions">
          <a href="{{ route('admin.extracurriculars.index') }}" class="mansaba-btn-outline">Batal</a>
          <button type="submit" class="mansaba-btn-primary">
            <i class="icon-base ti tabler-device-floppy"></i>
            {{ isset($extracurricular) ? 'Perbarui Ekstrakurikuler' : 'Simpan Ekstrakurikuler' }}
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
      placeholder: 'Tulis deskripsi ekstrakurikuler di sini...',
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
    var form = document.getElementById('extracurricular-form');
    var input = document.getElementById('description');
    if (form && input) {
      form.addEventListener('submit', function() { input.value = quill.root.innerHTML; });
    }
  });
</script>
@endsection
