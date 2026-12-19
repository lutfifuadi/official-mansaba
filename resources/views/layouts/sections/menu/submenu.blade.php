@php
use Illuminate\Support\Facades\Route;
@endphp

<ul class="menu-sub">
  @if (isset($menu))
    @foreach ($menu as $submenu)

    {{-- active menu method (supports both prefixed and unprefixed route names) --}}
    @php
      $activeClass = null;
      $active = $configData["layout"] === 'vertical' ? 'active open' : 'active';
      $currentRouteName = Route::currentRouteName() ?? '';
      $normalizedRoute = preg_replace('/^admin\./', '', $currentRouteName);
      $slugs = is_array($submenu->slug) ? $submenu->slug : [$submenu->slug];

      foreach ($slugs as $slug) {
        if ($currentRouteName === $slug || $normalizedRoute === $slug) {
          $activeClass = 'active';
          break;
        }
        // Highlight resource sub-pages (e.g. daftar-ulang-siswa.create / .edit)
        $baseSlug = preg_replace('/\.index$/', '', $slug);
        if ($baseSlug !== 'daftar-ulang' && (str_starts_with($normalizedRoute, $baseSlug . '.') || str_starts_with($currentRouteName, $baseSlug . '.'))) {
          $activeClass = isset($submenu->submenu) ? $active : 'active';
          break;
        }
      }
    @endphp

      <li class="menu-item {{$activeClass}}">
        <a href="{{ isset($submenu->url) ? url($submenu->url) : 'javascript:void(0)' }}" class="{{ isset($submenu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($submenu->target) and !empty($submenu->target)) target="_blank" @endif>
          @if (isset($submenu->icon))
          <i class="{{ $submenu->icon }}"></i>
          @endif
          <div>{{ isset($submenu->name) ? __($submenu->name) : '' }}</div>
          @isset($submenu->badge)
            <div class="badge bg-{{ $submenu->badge[0] }} rounded-pill ms-auto">{{ $submenu->badge[1] }}</div>
          @endisset
        </a>

        {{-- submenu --}}
        @if (isset($submenu->submenu))
          @include('layouts.sections.menu.submenu',['menu' => $submenu->submenu])
        @endif
      </li>
    @endforeach
  @endif
</ul>
