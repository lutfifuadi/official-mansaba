@extends('layouts/contentNavbarLayout')

@section('title', isset($service) ? 'Ubah Layanan' : 'Tambah Layanan')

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
      <div class="mansaba-page-icon mansaba-icon-teal">
        <i class="icon-base ti tabler-apps"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">{{ isset($service) ? 'Ubah Layanan' : 'Tambah Layanan Baru' }}</h5>
        <p class="mansaba-page-subtitle">{{ isset($service) ? 'Perbarui detail, persyaratan, prosedur, atau tautan layanan' : 'Tambahkan layanan publik baru untuk warga madrasah' }}</p>
      </div>
    </div>
    <a href="{{ route('admin.services.index') }}" class="mansaba-btn-outline">
      <i class="icon-base ti tabler-arrow-left"></i> Kembali
    </a>
  </div>

  <form id="service-form" class="mansaba-form" action="{{ isset($service) ? route('admin.services.update', $service->id) : route('admin.services.store') }}" method="POST">
    @csrf
    @isset($service)
      @method('PUT')
    @endisset

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="mansaba-panel mb-4">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Informasi Utama</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="name" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name', isset($service) ? $service->name : '') }}" placeholder="Contoh: Legalisir Ijazah Daring" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Deskripsi</label>
              <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4"
                placeholder="Deskripsi lengkap tentang layanan ini...">{{ old('description', isset($service) ? $service->description : '') }}</textarea>
              @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-0">
              <label for="contact_person" class="form-label">Kontak Penanggung Jawab</label>
              <input type="text" class="form-control @error('contact_person') is-invalid @enderror" id="contact_person" name="contact_person"
                value="{{ old('contact_person', isset($service) ? $service->contact_person : '') }}" placeholder="Contoh: Bpk. Ahmad Fauzi (Waka Kesiswaan) — 0812-3456-7890">
              @error('contact_person')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>

        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Persyaratan &amp; Prosedur</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="requirements" class="form-label">Persyaratan</label>
                <textarea class="form-control @error('requirements') is-invalid @enderror" id="requirements" name="requirements" rows="5"
                  placeholder="Tulis satu persyaratan per baris...">{{ old('requirements', isset($service) ? $service->requirements : '') }}</textarea>
                <div class="form-text">Tulis setiap persyaratan dalam baris terpisah.</div>
                @error('requirements')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="procedures" class="form-label">Prosedur</label>
                <textarea class="form-control @error('procedures') is-invalid @enderror" id="procedures" name="procedures" rows="5"
                  placeholder="Tulis satu langkah per baris...">{{ old('procedures', isset($service) ? $service->procedures : '') }}</textarea>
                <div class="form-text">Tulis setiap langkah dalam baris terpisah.</div>
                @error('procedures')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="mansaba-panel">
          <div class="mansaba-panel-head">
            <h6 class="mansaba-panel-title">Tampilan &amp; Tautan</h6>
          </div>
          <div class="mansaba-panel-body">
            <div class="mb-3">
              <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
              <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                <option value="">Pilih Kategori</option>
                @foreach(['Akademik', 'Administrasi', 'Kesiswaan', 'Kepegawaian', 'Teknis/IT', 'Lainnya'] as $cat)
                  <option value="{{ $cat }}" {{ old('category', isset($service) ? $service->category : '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
              </select>
              @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="url" class="form-label">URL Layanan</label>
              <input type="url" class="form-control @error('url') is-invalid @enderror" id="url" name="url"
                value="{{ old('url', isset($service) ? $service->url : '') }}" placeholder="https://...">
              <div class="form-text">Biarkan kosong atau isi <code>#</code> jika belum tersedia.</div>
              @error('url')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="icon" class="form-label">Ikon (Tabler)</label>
              <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon"
                value="{{ old('icon', isset($service) ? $service->icon : '') }}" placeholder="contoh: building-arch">
              <div class="form-text">Referensi: <a href="https://tabler-icons.io" target="_blank" rel="noopener">Tabler Icons</a>.</div>
              @error('icon')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row g-3 mb-3">
              <div class="col-6">
                <label for="icon_color" class="form-label">Warna Ikon</label>
                <input type="color" class="form-control form-control-color w-100 @error('icon_color') is-invalid @enderror" id="icon_color" name="icon_color"
                  value="{{ old('icon_color', isset($service) ? $service->icon_color : '#14533c') }}" style="height:38px; padding:3px;">
                @error('icon_color')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-6">
                <label for="sort_order" class="form-label">Urutan</label>
                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order" name="sort_order"
                  value="{{ old('sort_order', isset($service) ? $service->sort_order : 0) }}" min="0">
                @error('sort_order')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="p-3" style="border:1px solid var(--bs-border-color,#e3e8e6); border-radius:5px; background:#f8faf9;">
              <div class="form-check form-switch mb-0">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                  {{ old('is_active', isset($service) ? $service->is_active : true) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="is_active">Layanan Aktif</label>
              </div>
              <div class="form-text mt-1 mb-0">Tampilkan layanan ini pada halaman publik.</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="mansaba-form-actions">
          <a href="{{ route('admin.services.index') }}" class="mansaba-btn-outline">Batal</a>
          <button type="submit" class="mansaba-btn-primary">
            <i class="icon-base ti tabler-device-floppy"></i>
            {{ isset($service) ? 'Perbarui Layanan' : 'Simpan Layanan' }}
          </button>
        </div>
      </div>
    </div>
  </form>
@endsection
