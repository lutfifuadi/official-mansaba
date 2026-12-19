@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

$currentRoute = Route::currentRouteName() ?? '';
$roleMap = [
    'super_admin' => 'Super Admin',
    'admin' => 'Admin',
    'operator' => 'Operator',
    'editor' => 'Editor',
];
$userRoleLabel = Auth::check() ? ($roleMap[Auth::user()->role] ?? ucfirst((string) Auth::user()->role)) : 'Tamu';

$pageLabelMap = [
    'admin.dashboard' => 'Dasbor',
    'admin.news' => 'Berita',
    'admin.announcements' => 'Pengumuman',
    'admin.achievements' => 'Prestasi',
    'admin.extracurriculars' => 'Ekstrakurikuler',
    'admin.services' => 'Layanan',
    'admin.galleries' => 'Galeri',
    'admin.daftar-ulang.dashboard' => 'Ringkasan Daftar Ulang',
    'admin.daftar-ulang.index' => 'Verifikasi Daftar Periksa',
    'admin.daftar-ulang-siswa' => 'Data Siswa Daftar Ulang',
    'admin.daftar-ulang-periode' => 'Periode Daftar Ulang',
    'admin.visits' => 'Statistik Pengunjung',
    'admin.menus' => 'Menu Navigasi',
    'admin.settings' => 'Pengaturan Aplikasi',
    'admin.theme' => 'Tema & Tampilan',
    'admin.users' => 'Manajemen Pengguna',
    'admin.profile' => 'Profil Saya',
];

$navPageTitle = trim($__env->yieldContent('title'));
if ($navPageTitle === '') {
    foreach ($pageLabelMap as $key => $label) {
        if ($currentRoute === $key || str_starts_with($currentRoute, $key . '.')) {
            $navPageTitle = $label;
            break;
        }
    }
}
if ($navPageTitle === '') {
    $navPageTitle = 'Portal Admin';
}
$todayLabel = \Carbon\Carbon::now()->locale('id')->translatedFormat('D, d M Y');
@endphp

<!--  Brand demo (display only for navbar-full and hide on below xl) -->
@if (isset($navbarFull))
<div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4 ms-0">
  <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
    <span class="app-brand-logo demo">@include('_partials.macros')</span>
    <span class="app-brand-text demo menu-text fw-bold">{{ config('variables.templateName') }}</span>
  </a>

  @if (isset($menuHorizontal))
  <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
    <i class="icon-base ti tabler-x icon-sm d-flex align-items-center justify-content-center"></i>
  </a>
  @endif
</div>
@endif

<!-- Mobile sidebar toggle -->
@if (!isset($navbarHideToggle))
<div
  class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0{{ isset($menuHorizontal) ? ' d-xl-none ' : '' }} {{ isset($contentNavbar) ? ' d-xl-none ' : '' }}">
  <a class="nav-item nav-link mansaba-nav-icon-btn" href="javascript:void(0)" aria-label="Buka menu">
    <i class="icon-base ti tabler-menu-2 icon-md"></i>
  </a>
</div>
@endif

<div class="navbar-nav-right d-flex align-items-center w-100" id="navbar-collapse">
  <!-- Left: Context Breadcrumb & Page Title -->
  <div class="mansaba-nav-context d-flex flex-column justify-content-center me-auto min-w-0">
    <div class="mansaba-nav-breadcrumb d-none d-sm-flex align-items-center gap-1">
      <a href="{{ route('admin.dashboard') }}" class="mansaba-nav-crumb-link">Portal Admin</a>
      <i class="icon-base ti tabler-chevron-right mansaba-nav-crumb-sep"></i>
      <span class="text-truncate">{{ $navPageTitle }}</span>
    </div>
    <h6 class="mansaba-nav-title mb-0 text-truncate">{{ $navPageTitle }}</h6>
  </div>

  <!-- Right: Utilities & User Menu -->
  <ul class="navbar-nav flex-row align-items-center ms-auto gap-2">
    <!-- Compact Date Badge -->
    <li class="nav-item d-none d-lg-flex align-items-center">
      <span class="mansaba-nav-date">
        <i class="icon-base ti tabler-calendar-event"></i>
        <span>{{ $todayLabel }}</span>
      </span>
    </li>

    @if ($configData['hasCustomizer'] == true)
    <!-- Style Switcher -->
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle hide-arrow mansaba-nav-icon-btn" id="nav-theme" href="javascript:void(0);"
        data-bs-toggle="dropdown" title="Ubah mode tampilan">
        <i class="icon-base ti tabler-sun icon-md theme-icon-active"></i>
      </a>
      <ul class="dropdown-menu dropdown-menu-end mansaba-nav-dropdown" aria-labelledby="nav-theme">
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="light"
            aria-pressed="false">
            <i class="icon-base ti tabler-sun me-2"></i><span>Terang</span>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="true">
            <i class="icon-base ti tabler-moon-stars me-2"></i><span>Gelap</span>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="system"
            aria-pressed="false">
            <i class="icon-base ti tabler-device-desktop-analytics me-2"></i><span>Sistem</span>
          </button>
        </li>
      </ul>
    </li>
    @endif

    <!-- Quick Link: Public Website -->
    <li class="nav-item d-none d-sm-flex">
      <a class="nav-link mansaba-nav-icon-btn" href="{{ url('/') }}" target="_blank" rel="noopener" title="Lihat Website Publik" aria-label="Lihat Website Publik">
        <i class="icon-base ti tabler-world icon-md"></i>
      </a>
    </li>

    <!-- Subtle vertical divider -->
    <li class="nav-item d-none d-sm-flex align-items-center">
      <span class="mansaba-nav-divider"></span>
    </li>

    <!-- User Dropdown -->
    <li class="nav-item navbar-dropdown dropdown-user dropdown">
      <a class="nav-link dropdown-toggle hide-arrow mansaba-nav-user-btn" href="javascript:void(0);" data-bs-toggle="dropdown">
        <div class="mansaba-nav-avatar avatar-online">
          <img src="{{ Auth::user() ? Auth::user()->profile_photo_url : asset('assets/img/avatars/1.png') }}" alt="{{ Auth::user()->name ?? 'Pengguna' }}" />
        </div>
        <div class="d-none d-md-flex flex-column text-start lh-sm">
          <span class="mansaba-nav-user-name text-truncate">{{ Auth::check() ? Auth::user()->name : 'Pengguna' }}</span>
          <span class="mansaba-nav-user-role">{{ $userRoleLabel }}</span>
        </div>
        <i class="icon-base ti tabler-chevron-down d-none d-md-inline-flex mansaba-nav-user-caret"></i>
      </a>
      <ul class="dropdown-menu dropdown-menu-end mansaba-nav-dropdown">
        <li class="mansaba-dropdown-head">
          <div class="d-flex align-items-center gap-2">
            <div class="mansaba-nav-avatar">
              <img src="{{ Auth::user() ? Auth::user()->profile_photo_url : asset('assets/img/avatars/1.png') }}" alt="{{ Auth::user()->name ?? 'Pengguna' }}" />
            </div>
            <div class="min-w-0">
              <div class="mansaba-nav-user-name text-truncate">{{ Auth::check() ? Auth::user()->name : 'Pengguna' }}</div>
              <div class="mansaba-nav-user-role">{{ $userRoleLabel }}</div>
            </div>
          </div>
        </li>
        <li><div class="dropdown-divider my-1"></div></li>
        <li>
          <a class="dropdown-item" href="{{ Route::has('admin.profile') ? route('admin.profile') : 'javascript:void(0);' }}">
            <i class="icon-base ti tabler-user me-2"></i><span>Profil Saya</span>
          </a>
        </li>
        @if (Auth::check() && in_array(Auth::user()->role, ['super_admin', 'admin']) && Route::has('admin.settings.index'))
        <li>
          <a class="dropdown-item" href="{{ route('admin.settings.index') }}">
            <i class="icon-base ti tabler-settings me-2"></i><span>Pengaturan Aplikasi</span>
          </a>
        </li>
        @endif
        <li><div class="dropdown-divider my-1"></div></li>
        @if (Auth::check())
        <li>
          <a class="dropdown-item mansaba-dropdown-logout" href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="icon-base ti tabler-logout me-2"></i><span>Keluar</span>
          </a>
        </li>
        <form method="POST" id="logout-form" action="{{ route('logout') }}" class="d-none">
          @csrf
        </form>
        @else
        <li>
          <a class="dropdown-item" href="{{ Route::has('login') ? route('login') : url('auth/login-basic') }}">
            <i class="icon-base ti tabler-login me-2"></i><span>Masuk</span>
          </a>
        </li>
        @endif
      </ul>
    </li>
    <!--/ User -->
  </ul>
</div>
