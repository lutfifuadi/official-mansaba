@extends('layouts/contentNavbarLayout')

@section('title', isset($achievement) ? 'Ubah Prestasi' : 'Tambah Prestasi')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/quill/editor.scss', 'resources/assets/vendor/libs/select2/select2.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/quill/quill.js', 'resources/assets/vendor/libs/select2/select2.js'])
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
        <i class="icon-base ti tabler-trophy"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">{{ isset($achievement) ? 'Ubah Prestasi' : 'Tambah Prestasi Baru' }}</h5>
        <p class="mansaba-page-subtitle">{{ isset($achievement) ? 'Perbarui rincian capaian, tingkat lomba, atau dokumentasi' : 'Catat prestasi baru siswa MAN 1 Kota Bandung' }}</p>
      </div>
    </div>
    <a href="{{ route('admin.achievements.index') }}" class="mansaba-btn-outline">
      <i class="icon-base ti tabler-arrow-left"></i> Kembali
    </a>
  </div>

  <form id="achievement-form" class="mansaba-form" action="{{ isset($achievement) ? route('admin.achievements.update', $achievement->id) : route('admin.achievements.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($achievement)
      @method('PUT')
    @endisset

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Informasi Prestasi</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="title" class="form-label">Judul Prestasi <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                value="{{ old('title', isset($achievement) ? $achievement->title : '') }}" placeholder="Contoh: Medali Emas Olimpiade Matematika" required>
              @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="student_name" class="form-label">Nama Siswa <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('student_name') is-invalid @enderror" id="student_name" name="student_name"
                value="{{ old('student_name', isset($achievement) ? $achievement->student_name : '') }}" placeholder="Nama lengkap siswa / tim" required>
              @error('student_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-0">
              <label for="description" class="form-label">Deskripsi</label>
              <div id="quill-editor" style="min-height: 220px; border-radius: 5px;">{!! old('description', isset($achievement) ? $achievement->description : '') !!}</div>
              <textarea class="d-none" id="description" name="description">{{ old('description', isset($achievement) ? $achievement->description : '') }}</textarea>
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
            <h6 class="mansaba-panel-title">Klasifikasi &amp; Tanggal</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
              <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                <option value="">Pilih Kategori</option>
                <option value="Akademik" {{ old('category', isset($achievement) ? $achievement->category : '') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                <option value="Non-Akademik" {{ old('category', isset($achievement) ? $achievement->category : '') == 'Non-Akademik' ? 'selected' : '' }}>Non-Akademik</option>
              </select>
              @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="level" class="form-label">Tingkat <span class="text-danger">*</span></label>
              <select class="form-select @error('level') is-invalid @enderror" id="level" name="level" required>
                <option value="">Pilih Tingkat</option>
                <option value="Internasional" {{ old('level', isset($achievement) ? $achievement->level : '') == 'Internasional' ? 'selected' : '' }}>Internasional</option>
                <option value="Nasional" {{ old('level', isset($achievement) ? $achievement->level : '') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                <option value="Provinsi" {{ old('level', isset($achievement) ? $achievement->level : '') == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                <option value="Kota" {{ old('level', isset($achievement) ? $achievement->level : '') == 'Kota' ? 'selected' : '' }}>Kota</option>
              </select>
              @error('level')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="achievement_date" class="form-label">Tanggal Prestasi</label>
              <input type="date" class="form-control @error('achievement_date') is-invalid @enderror" id="achievement_date" name="achievement_date"
                value="{{ old('achievement_date', isset($achievement) && $achievement->achievement_date ? $achievement->achievement_date->format('Y-m-d') : '') }}">
              @error('achievement_date')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-0">
              <label for="extracurricular_ids" class="form-label">Ekstrakurikuler Terkait</label>
              <select class="select2 form-select @error('extracurricular_ids') is-invalid @enderror" id="extracurricular_ids" name="extracurricular_ids[]" multiple data-placeholder="Pilih Ekstrakurikuler">
                @foreach($extracurriculars ?? [] as $ekskul)
                  <option value="{{ $ekskul->id }}"
                    {{ isset($achievement) && $achievement->extracurriculars->contains($ekskul->id) ? 'selected' : '' }}
                    {{ in_array($ekskul->id, old('extracurricular_ids', [])) ? 'selected' : '' }}>
                    {{ $ekskul->name }}
                  </option>
                @endforeach
              </select>
              <div class="form-text">Opsional. Dapat memilih lebih dari satu.</div>
              @error('extracurricular_ids')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Foto Dokumentasi</h6>
          </div>
          <div class="mansaba-panel-body">
            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image"
              accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
            <div class="form-text mb-2">Format: JPG, PNG, GIF, atau WebP.</div>
            @error('image')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            @isset($achievement)
              @if($achievement->image)
                <div class="mansaba-preview-box mt-2">
                  <img src="{{ \App\Helpers\StorageHelper::url($achievement->image) }}" alt="{{ $achievement->title }}">
                  <div class="form-text mt-2">Kosongkan jika tidak ingin mengganti gambar.</div>
                </div>
              @endif
            @endisset
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="mansaba-form-actions">
          <a href="{{ route('admin.achievements.index') }}" class="mansaba-btn-outline">Batal</a>
          <button type="submit" class="mansaba-btn-primary">
            <i class="icon-base ti tabler-device-floppy"></i>
            {{ isset($achievement) ? 'Perbarui Prestasi' : 'Simpan Prestasi' }}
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
      placeholder: 'Tulis deskripsi prestasi di sini...',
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
    var form = document.getElementById('achievement-form');
    var input = document.getElementById('description');
    if (form && input) {
      form.addEventListener('submit', function() { input.value = quill.root.innerHTML; });
    }

    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
      var $ekskulSelect = jQuery('#extracurricular_ids');
      if ($ekskulSelect.length) {
        $ekskulSelect.wrap('<div class="position-relative"></div>').select2({
          placeholder: $ekskulSelect.data('placeholder') || 'Pilih Ekstrakurikuler',
          dropdownParent: $ekskulSelect.parent()
        });
      }
    }
  });
</script>
@endsection
