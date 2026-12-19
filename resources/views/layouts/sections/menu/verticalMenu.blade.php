@php
use Illuminate\Support\Facades\Route;
$configData = Helper::appClasses();
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu mansaba-sidebar" @foreach ($configData['menuAttributes'] as $attribute=>
  $value)
  {{ $attribute }}="{{ $value }}" @endforeach>

  <!-- ! Hide app brand if navbar-full -->
  @if (!isset($navbarFull))
  <div class="app-brand demo mansaba-sidebar-brand">
    <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
      <span class="app-brand-logo demo mansaba-brand-logo">
        @php $logo = $globalSettings['school_logo'] ?? ''; @endphp
        @if ($logo)
          <img src="{{ str_starts_with($logo, 'http') ? $logo : \App\Helpers\StorageHelper::url($logo) }}" alt="Logo">
        @else
          @include('_partials.macros')
        @endif
      </span>
      <span class="app-brand-text demo menu-text fw-bold mansaba-brand-text">{{ $globalSettings['app_name'] ?? config('variables.templateName') }}</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto mansaba-sidebar-toggle" title="Ciutkan / lebarkan menu">
      <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
      <i class="icon-base ti tabler-x d-block d-xl-none"></i>
    </a>
  </div>
  @endif

  <ul class="menu-inner py-2">
    @foreach ($menuData[0]->menu as $menu)
    {{-- menu headers --}}
    @if (isset($menu->menuHeader))
    <li class="menu-header small">
      <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
    </li>
    @else
    {{-- active menu method (supports both prefixed and unprefixed route names) --}}
    @php
    $activeClass = null;
    $currentRouteName = Route::currentRouteName() ?? '';
    $normalizedRoute = preg_replace('/^admin\./', '', $currentRouteName);
    $slugs = is_array($menu->slug) ? $menu->slug : [$menu->slug];

    foreach ($slugs as $slug) {
      if ($currentRouteName === $slug || $normalizedRoute === $slug) {
        $activeClass = 'active';
        break;
      }
      if (str_starts_with($currentRouteName, $slug . '.') || str_starts_with($normalizedRoute, $slug . '.') || str_starts_with($normalizedRoute, $slug . '-')) {
        $activeClass = isset($menu->submenu) ? 'active open' : 'active';
        break;
      }
    }

    if (!$activeClass && isset($menu->submenu)) {
      foreach ($menu->submenu as $child) {
        $childSlugs = is_array($child->slug) ? $child->slug : [$child->slug];
        foreach ($childSlugs as $cSlug) {
          if ($currentRouteName === $cSlug || $normalizedRoute === $cSlug || str_starts_with($normalizedRoute, $cSlug . '.')) {
            $activeClass = 'active open';
            break 2;
          }
        }
      }
    }
    @endphp

    {{-- main menu --}}
    <li class="menu-item {{ $activeClass }}">
      <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}"
        class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($menu->target) and
        !empty($menu->target)) target="_blank" @endif>
        @isset($menu->icon)
        <i class="{{ $menu->icon }}"></i>
        @endisset
        <div class="text-truncate">{{ isset($menu->name) ? __($menu->name) : '' }}</div>
        @isset($menu->badge)
        <div class="badge bg-{{ $menu->badge[0] }} rounded-pill ms-auto">{{ $menu->badge[1] }}</div>
        @endisset
      </a>

      {{-- submenu --}}
      @isset($menu->submenu)
      @include('layouts.sections.menu.submenu', ['menu' => $menu->submenu])
      @endisset
    </li>
    @endif
    @endforeach
  </ul>

  {{-- Flat Sidebar Footer --}}
  <div class="mansaba-sidebar-footer menu-text">
    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="mansaba-sidebar-footer-link">
      <i class="icon-base ti tabler-external-link"></i>
      <span class="text-truncate">Lihat Website Publik</span>
    </a>
  </div>

</aside>
