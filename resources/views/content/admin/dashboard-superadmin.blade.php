@php
  $configData = Helper::appClasses();
  $totalKonten = $totalBerita + $totalGaleri + $totalPrestasi + $totalEkskul;
  $trend = $visitYesterday > 0 ? round(($visitToday - $visitYesterday) / $visitYesterday * 100) : ($visitToday > 0 ? 100 : 0);
  $draftPercent = 100 - $totalPublishedPercent;
  $tanggalLengkap = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');
  $pageLabels = [
    '/' => 'Beranda',
    '/berita' => 'Berita',
    '/galeri' => 'Galeri',
    '/prestasi' => 'Prestasi',
    '/ekstrakurikuler' => 'Ekstrakurikuler',
    '/profil' => 'Profil Sekolah',
    '/layanan' => 'Layanan',
  ];
  $topPageUrl = $visitTopPage?->url ?? '-';
  $topPageLabel = $pageLabels[$topPageUrl] ?? $topPageUrl;
  $roleLabels = [
    'super_admin' => ['label' => 'Super Admin', 'desc' => 'Akses penuh sistem', 'color' => '#14533c', 'soft' => 'rgba(20, 83, 60, 0.1)'],
    'admin' => ['label' => 'Admin', 'desc' => 'Manajemen konten & tema', 'color' => '#0f766e', 'soft' => 'rgba(15, 118, 110, 0.1)'],
    'operator' => ['label' => 'Operator', 'desc' => 'Daftar ulang & berita', 'color' => '#0369a1', 'soft' => 'rgba(3, 105, 161, 0.1)'],
    'editor' => ['label' => 'Editor', 'desc' => 'Berita & prestasi', 'color' => '#b45309', 'soft' => 'rgba(180, 83, 9, 0.1)'],
  ];
  $weeklyTotal = array_sum($weeklyPublish);
  $breakdownTotal = max(1, array_sum($weeklyBreakdown));
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Dasbor')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/apex-charts/apex-charts.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('content')
<div class="mansaba-dash row g-4">

  {{-- 1. Executive Hero Banner --}}
  <div class="col-12">
    <div class="mansaba-hero">
      <div class="mansaba-hero-pattern" aria-hidden="true"></div>
      <div class="mansaba-hero-body d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
          <div class="mansaba-hero-meta d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="mansaba-hero-pill">
              <span class="mansaba-live-dot"></span>
              {{ number_format($visitOnline) }} pengunjung aktif
            </span>
            <span class="mansaba-hero-date">{{ $tanggalLengkap }}</span>
          </div>
          <h4 class="mansaba-hero-title mb-1">Assalamu'alaikum, {{ auth()->user()->name }}</h4>
          <p class="mansaba-hero-subtitle mb-0">
            Ringkasan operasional Portal Resmi MAN 1 Kota Bandung &mdash; total <strong>{{ number_format($totalKonten) }}</strong> konten terdaftar.
          </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.news.create') }}" class="btn mansaba-hero-btn-primary">
            <i class="icon-base ti tabler-plus me-1"></i> Berita Baru
          </a>
          <a href="{{ route('admin.daftar-ulang.index') }}" class="btn mansaba-hero-btn-ghost">
            <i class="icon-base ti tabler-user-check me-1"></i> Daftar Ulang
          </a>
          @if(in_array($role, ['super_admin', 'admin']))
          <a href="{{ route('admin.settings.index') }}" class="btn mansaba-hero-btn-ghost">
            <i class="icon-base ti tabler-settings me-1"></i> Pengaturan
          </a>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- 2. KPI Stat Row (4 Flat Executive Cards) --}}
  <div class="col-xl-3 col-sm-6">
    <div class="mansaba-card mansaba-kpi h-100">
      <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
          <span class="mansaba-kpi-label">Total Berita</span>
          <h3 class="mansaba-kpi-value mb-0">{{ number_format($totalBerita) }}</h3>
        </div>
        <div class="mansaba-kpi-icon mansaba-icon-emerald">
          <i class="icon-base ti tabler-news"></i>
        </div>
      </div>
      <div class="mansaba-kpi-foot d-flex align-items-center justify-content-between">
        <span class="mansaba-muted-sm">{{ number_format($beritaPublished) }} terbit &middot; {{ number_format($totalDraft) }} draf</span>
        <a href="{{ route('admin.news.index') }}" class="mansaba-kpi-link">Kelola <i class="icon-base ti tabler-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="mansaba-card mansaba-kpi h-100">
      <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
          <span class="mansaba-kpi-label">Galeri &amp; Prestasi</span>
          <h3 class="mansaba-kpi-value mb-0">{{ number_format($totalGaleri + $totalPrestasi) }}</h3>
        </div>
        <div class="mansaba-kpi-icon mansaba-icon-teal">
          <i class="icon-base ti tabler-trophy"></i>
        </div>
      </div>
      <div class="mansaba-kpi-foot d-flex align-items-center justify-content-between">
        <span class="mansaba-muted-sm">{{ number_format($totalGaleri) }} galeri &middot; {{ number_format($totalPrestasi) }} prestasi</span>
        <a href="{{ route('admin.achievements.index') }}" class="mansaba-kpi-link">Kelola <i class="icon-base ti tabler-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="mansaba-card mansaba-kpi h-100">
      <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
          <span class="mansaba-kpi-label">Ekstrakurikuler</span>
          <h3 class="mansaba-kpi-value mb-0">{{ number_format($totalEkskul) }}</h3>
        </div>
        <div class="mansaba-kpi-icon mansaba-icon-amber">
          <i class="icon-base ti tabler-users-group"></i>
        </div>
      </div>
      <div class="mansaba-kpi-foot d-flex align-items-center justify-content-between">
        <span class="mansaba-muted-sm">Unit kegiatan aktif</span>
        <a href="{{ route('admin.extracurriculars.index') }}" class="mansaba-kpi-link">Kelola <i class="icon-base ti tabler-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="mansaba-card mansaba-kpi h-100">
      <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
          <span class="mansaba-kpi-label">Kunjungan Hari Ini</span>
          <h3 class="mansaba-kpi-value mb-0">{{ number_format($visitToday) }}</h3>
        </div>
        <div class="mansaba-kpi-icon mansaba-icon-sky">
          <i class="icon-base ti tabler-chart-line"></i>
        </div>
      </div>
      <div class="mansaba-kpi-foot d-flex align-items-center justify-content-between">
        <span class="mansaba-muted-sm">{{ number_format($visitTodayUnique) }} pengunjung unik</span>
        <span class="mansaba-trend-badge {{ $trend >= 0 ? 'is-up' : 'is-down' }}">
          <i class="icon-base ti {{ $trend >= 0 ? 'tabler-trending-up' : 'tabler-trending-down' }}"></i>
          {{ $trend >= 0 ? '+' : '' }}{{ $trend }}%
        </span>
      </div>
    </div>
  </div>

  {{-- 3. Analytics Row: Publishing Trend + Content Ratio --}}
  <div class="col-xl-8 col-12">
    <div class="mansaba-card h-100 d-flex flex-column">
      <div class="mansaba-card-head d-flex flex-wrap align-items-start justify-content-between gap-2">
        <div>
          <h6 class="mansaba-card-title mb-1">Tren Penerbitan Mingguan</h6>
          <p class="mansaba-muted-sm mb-0">Jumlah berita yang terbit dalam 7 hari terakhir</p>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="mansaba-stat-chip">{{ number_format($weeklyTotal) }} terbit pekan ini</span>
        </div>
      </div>
      <div class="mansaba-card-body flex-grow-1 d-flex flex-column">
        <div id="mansabaWeeklyChart" style="min-height: 220px;"></div>

        <div class="mansaba-breakdown-grid mt-auto pt-3">
          <div class="mansaba-breakdown-item">
            <div class="d-flex align-items-center gap-2 mb-1">
              <span class="mansaba-dot" style="background:#14533c;"></span>
              <span class="mansaba-muted-sm">Berita Hari Ini</span>
            </div>
            <div class="fw-bold mansaba-text-strong">{{ number_format($weeklyBreakdown['news']) }}</div>
            <div class="mansaba-progress mt-2"><span style="width: {{ round($weeklyBreakdown['news'] / $breakdownTotal * 100) }}%; background:#14533c;"></span></div>
          </div>
          <div class="mansaba-breakdown-item">
            <div class="d-flex align-items-center gap-2 mb-1">
              <span class="mansaba-dot" style="background:#0f766e;"></span>
              <span class="mansaba-muted-sm">Galeri Hari Ini</span>
            </div>
            <div class="fw-bold mansaba-text-strong">{{ number_format($weeklyBreakdown['gallery']) }}</div>
            <div class="mansaba-progress mt-2"><span style="width: {{ round($weeklyBreakdown['gallery'] / $breakdownTotal * 100) }}%; background:#0f766e;"></span></div>
          </div>
          <div class="mansaba-breakdown-item">
            <div class="d-flex align-items-center gap-2 mb-1">
              <span class="mansaba-dot" style="background:#d97706;"></span>
              <span class="mansaba-muted-sm">Prestasi Hari Ini</span>
            </div>
            <div class="fw-bold mansaba-text-strong">{{ number_format($weeklyBreakdown['achievement']) }}</div>
            <div class="mansaba-progress mt-2"><span style="width: {{ round($weeklyBreakdown['achievement'] / $breakdownTotal * 100) }}%; background:#d97706;"></span></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-12">
    <div class="mansaba-card h-100 d-flex flex-column">
      <div class="mansaba-card-head">
        <h6 class="mansaba-card-title mb-1">Rasio Publikasi Konten</h6>
        <p class="mansaba-muted-sm mb-0">Perbandingan konten terbit dan draf</p>
      </div>
      <div class="mansaba-card-body d-flex flex-column justify-content-between">
        <div id="mansabaPublishRatio" style="min-height: 210px;"></div>

        <div class="mansaba-ratio-list pt-2">
          <div class="mansaba-ratio-row">
            <div class="d-flex align-items-center gap-2">
              <span class="mansaba-mini-icon mansaba-icon-emerald"><i class="icon-base ti tabler-circle-check"></i></span>
              <span class="mansaba-text-sm">Konten Terbit</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="fw-bold mansaba-text-strong">{{ number_format($totalPublished) }}</span>
              <span class="mansaba-pct-tag is-success">{{ $totalPublishedPercent }}%</span>
            </div>
          </div>
          <div class="mansaba-ratio-row">
            <div class="d-flex align-items-center gap-2">
              <span class="mansaba-mini-icon mansaba-icon-amber"><i class="icon-base ti tabler-edit"></i></span>
              <span class="mansaba-text-sm">Draf Berita</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="fw-bold mansaba-text-strong">{{ number_format($totalDraft) }}</span>
              <span class="mansaba-pct-tag is-warning">{{ $draftPercent }}%</span>
            </div>
          </div>
          <div class="mansaba-ratio-row">
            <div class="d-flex align-items-center gap-2">
              <span class="mansaba-mini-icon mansaba-icon-sky"><i class="icon-base ti tabler-users"></i></span>
              <span class="mansaba-text-sm">Pengguna Sistem</span>
            </div>
            <span class="fw-bold mansaba-text-strong">{{ number_format($totalPengguna) }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- 4. Middle Operational Row: Traffic | Users by Role | Recent Activity --}}
  <div class="col-xl-4 col-md-6">
    <div class="mansaba-card h-100 d-flex flex-column">
      <div class="mansaba-card-head d-flex align-items-start justify-content-between gap-2">
        <div>
          <h6 class="mansaba-card-title mb-1">Ringkasan Kunjungan</h6>
          <p class="mansaba-muted-sm mb-0">Statistik trafik &amp; perangkat</p>
        </div>
        <a href="{{ route('admin.visits.index') }}" class="mansaba-btn-outline-sm">Detail</a>
      </div>
      <div class="mansaba-card-body d-flex flex-column gap-3">
        <div class="mansaba-mini-grid">
          <div class="mansaba-mini-stat">
            <span class="mansaba-muted-xs">Minggu Ini</span>
            <div class="mansaba-mini-val">{{ number_format($visitWeek) }}</div>
          </div>
          <div class="mansaba-mini-stat">
            <span class="mansaba-muted-xs">Kemarin</span>
            <div class="mansaba-mini-val">{{ number_format($visitYesterday) }}</div>
          </div>
          <div class="mansaba-mini-stat">
            <span class="mansaba-muted-xs">Total Kunjungan</span>
            <div class="mansaba-mini-val">{{ number_format($visitTotal) }}</div>
          </div>
          <div class="mansaba-mini-stat">
            <span class="mansaba-muted-xs">Total Unik</span>
            <div class="mansaba-mini-val">{{ number_format($visitTotalUnique) }}</div>
          </div>
        </div>

        <div class="mansaba-sep"></div>

        <div class="d-flex align-items-center justify-content-between">
          <span class="mansaba-muted-sm">Halaman Terpopuler</span>
          <span class="mansaba-stat-chip">{{ $topPageLabel }} &middot; {{ number_format($visitTopPage?->total ?? 0) }}</span>
        </div>

        <div>
          <span class="mansaba-muted-xs d-block mb-2">Perangkat (Minggu Ini)</span>
          <div class="d-flex flex-wrap gap-2">
            @forelse ($visitByDevice as $device => $count)
              <span class="mansaba-device-chip">
                <i class="icon-base ti {{ $device === 'mobile' ? 'tabler-device-mobile' : ($device === 'tablet' ? 'tabler-device-tablet' : 'tabler-device-desktop') }}"></i>
                {{ ucfirst($device) }}: <strong>{{ number_format($count) }}</strong>
              </span>
            @empty
              <span class="mansaba-muted-sm">Belum ada data perangkat minggu ini.</span>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-md-6">
    <div class="mansaba-card h-100 d-flex flex-column">
      <div class="mansaba-card-head d-flex align-items-start justify-content-between gap-2">
        <div>
          <h6 class="mansaba-card-title mb-1">Pengguna Sistem</h6>
          <p class="mansaba-muted-sm mb-0">Distribusi berdasarkan peran</p>
        </div>
        @if(auth()->user()->isSuperAdmin())
          <a href="{{ route('admin.users.index') }}" class="mansaba-btn-outline-sm">Kelola</a>
        @endif
      </div>
      <div class="mansaba-card-body d-flex flex-column gap-3">
        @foreach($roleLabels as $key => $meta)
          @php
            $cnt = $userRoleCounts[$key] ?? 0;
            $pct = $totalPengguna > 0 ? round($cnt / $totalPengguna * 100) : 0;
          @endphp
          <div>
            <div class="d-flex align-items-center justify-content-between mb-1">
              <div>
                <div class="mansaba-text-sm fw-semibold">{{ $meta['label'] }}</div>
                <div class="mansaba-muted-xs">{{ $meta['desc'] }}</div>
              </div>
              <div class="text-end">
                <span class="fw-bold mansaba-text-strong">{{ $cnt }}</span>
                <span class="mansaba-muted-xs ms-1">({{ $pct }}%)</span>
              </div>
            </div>
            <div class="mansaba-progress">
              <span style="width: {{ $pct }}%; background-color: {{ $meta['color'] }};"></span>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-12">
    <div class="mansaba-card h-100 d-flex flex-column">
      <div class="mansaba-card-head">
        <h6 class="mansaba-card-title mb-1">Aktivitas Terbaru</h6>
        <p class="mansaba-muted-sm mb-0">Pembaruan konten terkini</p>
      </div>
      <div class="mansaba-card-body">
        <div class="mansaba-activity-list">
          @forelse($recentActivities as $activity)
            <div class="mansaba-activity-item">
              <div class="mansaba-mini-icon mansaba-icon-{{ $activity['tone'] ?? 'emerald' }} flex-shrink-0">
                <i class="icon-base ti {{ $activity['icon'] }}"></i>
              </div>
              <div class="mansaba-activity-content">
                <div class="mansaba-text-sm fw-semibold mansaba-activity-title" title="{{ $activity['title'] }}">{{ $activity['title'] }}</div>
                <div class="mansaba-muted-xs">
                  <span class="fw-medium">{{ $activity['type'] ?? 'Konten' }}</span> &middot; {{ $activity['time'] }}
                </div>
              </div>
            </div>
          @empty
            <div class="text-center mansaba-muted-sm py-4">Belum ada aktivitas terbaru.</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  {{-- 5. Latest News Flat Table --}}
  <div class="col-12">
    <div class="mansaba-card">
      <div class="mansaba-card-head d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
          <h6 class="mansaba-card-title mb-1">Berita Terbaru</h6>
          <p class="mansaba-muted-sm mb-0">Lima artikel terakhir yang ditambahkan ke portal</p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.news.create') }}" class="mansaba-btn-primary-sm">
            <i class="icon-base ti tabler-plus me-1"></i> Tambah
          </a>
          <a href="{{ route('admin.news.index') }}" class="mansaba-btn-outline-sm">Lihat Semua</a>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table mansaba-table mb-0">
          <thead>
            <tr>
              <th style="width:48px;">#</th>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Penulis</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th class="text-end" style="width:88px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($beritaTerbaru as $item)
              <tr>
                <td class="mansaba-muted-sm">{{ $loop->iteration }}</td>
                <td>
                  <div class="fw-semibold mansaba-text-strong text-truncate" style="max-width:340px;" title="{{ $item->title }}">
                    {{ $item->title }}
                  </div>
                </td>
                <td><span class="mansaba-cat-chip">{{ $item->category ?? 'Umum' }}</span></td>
                <td class="mansaba-text-sm">{{ $item->author }}</td>
                <td>
                  @if($item->is_published)
                    <span class="mansaba-status-chip is-published">Terbit</span>
                  @else
                    <span class="mansaba-status-chip is-draft">Draf</span>
                  @endif
                </td>
                <td class="mansaba-muted-sm text-nowrap">{{ $item->published_at ? $item->published_at->locale('id')->translatedFormat('d M Y') : '-' }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.news.edit', $item->id) }}" class="mansaba-btn-outline-sm">Ubah</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center mansaba-muted-sm py-4">Belum ada berita yang ditambahkan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
  const textColor = isDark ? '#94a3b8' : '#64748b';
  const gridColor = isDark ? 'rgba(255,255,255,0.08)' : '#eef2f1';
  const primaryGreen = '#14533c';
  const softGreen = isDark ? 'rgba(110, 231, 183, 0.22)' : '#d5e5dd';

  // 1. Real Weekly Publishing Bar Chart
  const weeklyEl = document.querySelector('#mansabaWeeklyChart');
  if (weeklyEl && typeof ApexCharts !== 'undefined') {
    const weeklyData = @json($weeklyPublish);
    const weeklyLabels = @json($weeklyLabels);
    const maxVal = Math.max(...weeklyData, 1);

    const barColors = weeklyData.map((v, i) => (i === weeklyData.length - 1 || v === maxVal && v > 0) ? primaryGreen : softGreen);

    new ApexCharts(weeklyEl, {
      chart: {
        type: 'bar',
        height: 215,
        toolbar: { show: false },
        fontFamily: 'inherit',
      },
      plotOptions: {
        bar: {
          columnWidth: '46%',
          borderRadius: 4,
          distributed: true,
        }
      },
      colors: barColors,
      dataLabels: { enabled: false },
      legend: { show: false },
      series: [{ name: 'Berita Terbit', data: weeklyData }],
      xaxis: {
        categories: weeklyLabels,
        axisBorder: { show: false },
        axisTicks: { show: false },
        labels: { style: { colors: textColor, fontSize: '12px', fontWeight: 500 } }
      },
      yaxis: {
        min: 0,
        forceNiceScale: true,
        labels: {
          style: { colors: textColor, fontSize: '12px' },
          formatter: (val) => Math.floor(val)
        }
      },
      grid: {
        borderColor: gridColor,
        strokeDashArray: 3,
        padding: { left: 4, right: 4 }
      },
      tooltip: {
        theme: isDark ? 'dark' : 'light',
        y: { formatter: (val) => val + ' berita' }
      }
    }).render();
  }

  // 2. Real Publish Ratio Radial Gauge
  const ratioEl = document.querySelector('#mansabaPublishRatio');
  if (ratioEl && typeof ApexCharts !== 'undefined') {
    new ApexCharts(ratioEl, {
      chart: {
        type: 'radialBar',
        height: 215,
        fontFamily: 'inherit',
      },
      series: [{{ $totalPublishedPercent }}],
      labels: ['Terbit'],
      colors: [primaryGreen],
      plotOptions: {
        radialBar: {
          startAngle: -135,
          endAngle: 135,
          hollow: { size: '68%' },
          track: {
            background: isDark ? 'rgba(255,255,255,0.08)' : '#e6efea',
            strokeWidth: '100%'
          },
          dataLabels: {
            name: {
              offsetY: 22,
              fontSize: '12px',
              fontWeight: 500,
              color: textColor
            },
            value: {
              offsetY: -12,
              fontSize: '30px',
              fontWeight: 700,
              color: isDark ? '#f8fafc' : '#0f172a',
              formatter: (val) => val + '%'
            }
          }
        }
      },
      stroke: { lineCap: 'butt', dashArray: 0 }
    }).render();
  }
});
</script>
@endsection
