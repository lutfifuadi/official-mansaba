@php
use Illuminate\Support\Facades\Route;

$containerFooter =
isset($configData['contentLayout']) && $configData['contentLayout'] === 'compact'
? 'container-xxl'
: 'container-fluid';

$footerText = $globalSettings['footer_text'] ?? '';
$showCredit = ($globalSettings['footer_show_credit'] ?? '1') === '1';
@endphp

<!-- Footer -->
<footer class="content-footer footer mansaba-footer-wrap">
  <div class="{{ $containerFooter }}">
    <div class="mansaba-footer d-flex align-items-center justify-content-between flex-md-row flex-column gap-2">
      <div class="mansaba-footer-left d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2">
        <span class="mansaba-footer-brand">MANSABA</span>
        <span class="mansaba-footer-dot">&middot;</span>
        <span class="mansaba-footer-copy">
          @if ($footerText)
            {{ $footerText }}
          @else
            &copy; {{ date('Y') }} MAN 1 Kota Bandung. Seluruh hak cipta dilindungi.
          @endif
        </span>
      </div>

      <div class="mansaba-footer-right d-flex flex-wrap align-items-center justify-content-center justify-content-md-end gap-3">
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="mansaba-footer-link">Website Publik</a>
        @if (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'admin']) && Route::has('admin.settings.index'))
          <a href="{{ route('admin.settings.index') }}" class="mansaba-footer-link">Pengaturan</a>
        @endif
        @if ($showCredit && !empty(config('variables.creatorName')))
          <span class="mansaba-footer-dot d-none d-sm-inline">&middot;</span>
          <span class="mansaba-footer-credit">
            Oleh <a href="{{ !empty(config('variables.creatorUrl')) ? config('variables.creatorUrl') : 'javascript:void(0);' }}" target="_blank" rel="noopener" class="mansaba-footer-link fw-semibold">{{ config('variables.creatorName') }}</a>
          </span>
        @endif
      </div>
    </div>
  </div>
</footer>
<!-- / Footer -->
