@extends('layouts/contentNavbarLayout')

@section('title', 'Manajemen Pengguna')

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
        <i class="icon-base ti tabler-users"></i>
      </div>
      <div>
        <h5 class="mansaba-page-title mb-0">Manajemen Pengguna</h5>
        <p class="mansaba-page-subtitle">Kelola akun dan hak akses pengelola Portal Admin</p>
      </div>
    </div>
    <a href="{{ route('admin.users.create') }}" class="mansaba-btn-primary">
      <i class="icon-base ti tabler-plus"></i> Tambah Pengguna
    </a>
  </div>

  <div class="mansaba-panel">
    <div class="mansaba-panel-head d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <h6 class="mansaba-panel-title">Daftar Pengguna</h6>
        <span class="mansaba-badge is-neutral">{{ $users->total() }} akun</span>
      </div>
      <div class="mansaba-search-wrap">
        <i class="icon-base ti tabler-search"></i>
        <input type="text" class="mansaba-search-input" data-table-search="#table-users" placeholder="Cari nama, email, peran...">
      </div>
    </div>

    <div class="table-responsive">
      <table class="table mansaba-table mb-0" id="table-users">
        <thead>
          <tr>
            <th style="width:52px;">#</th>
            <th>Pengguna</th>
            <th>Email</th>
            <th>Peran</th>
            <th class="text-end" style="width:104px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $item)
            <tr>
              <td class="mansaba-muted-sm">{{ $users->firstItem() + $loop->index }}</td>
              <td>
                <div class="d-flex align-items-center gap-3">
                  <span class="mansaba-mini-icon mansaba-icon-emerald fw-bold" style="width:34px;height:34px;">
                    {{ strtoupper(substr($item->name, 0, 1)) }}
                  </span>
                  <span class="fw-semibold mansaba-text-strong">{{ $item->name }}</span>
                </div>
              </td>
              <td class="mansaba-muted-sm">{{ $item->email }}</td>
              <td>
                @php
                  $roleMeta = match($item->role) {
                    'super_admin' => ['label' => 'Super Admin', 'tone' => 'is-danger'],
                    'admin' => ['label' => 'Admin', 'tone' => 'is-emerald'],
                    'operator' => ['label' => 'Operator', 'tone' => 'is-info'],
                    'editor' => ['label' => 'Editor', 'tone' => 'is-warning'],
                    default => ['label' => ucfirst($item->role), 'tone' => 'is-neutral'],
                  };
                @endphp
                <span class="mansaba-badge {{ $roleMeta['tone'] }}">{{ $roleMeta['label'] }}</span>
              </td>
              <td>
                <div class="d-flex align-items-center justify-content-end gap-1">
                  <a href="{{ route('admin.users.edit', $item->id) }}" class="mansaba-action-btn" title="Ubah">
                    <i class="icon-base ti tabler-pencil"></i>
                  </a>
                  <form action="{{ route('admin.users.destroy', $item->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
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
                  <div class="mansaba-empty-icon"><i class="icon-base ti tabler-users-minus"></i></div>
                  <div class="fw-semibold mansaba-text-strong mb-1">Belum ada data pengguna</div>
                  <p class="mansaba-muted-sm mb-3">Tambahkan akun administrator atau operator baru.</p>
                  <a href="{{ route('admin.users.create') }}" class="mansaba-btn-primary">
                    <i class="icon-base ti tabler-plus"></i> Tambah Pengguna
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($users->hasPages())
      <div class="mansaba-panel-foot d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="mansaba-muted-xs">Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} pengguna</span>
        {{ $users->links() }}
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
