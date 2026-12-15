@extends('layouts.dashboard')
@section('title', __('Kepuasan Masyarakat — E-Zakat'))
@section('page-title', __('Kepuasan Masyarakat'))
@section('page-sub', $count . ' ' . __('responden survei'))

@section('head')
<style>
    .skm-card { border:1px solid #DCCFBA; background:#F6F2E7; }
    body.dark-mode .skm-card { border:1px solid rgba(255,255,255,0.10); background:rgba(255,255,255,0.05); }
    .skm-title { color:#14261C; }
    body.dark-mode .skm-title { color:#ffffff; }
    .skm-muted { color:rgba(20,38,28,.62); }
    body.dark-mode .skm-muted { color:rgba(245,222,179,.95); }
    .skm-chip { background:rgba(20,38,28,.08); color:#14261C; border:1px solid rgba(20,38,28,.14); }
    body.dark-mode .skm-chip { background:rgba(255,255,255,.10); color:rgba(245,222,179,.8); border:1px solid rgba(255,255,255,.12); }
    .skm-stat-label { color:#14261C !important; }
    body.dark-mode .skm-stat-label { color:rgba(255,255,255,.85) !important; }
    .skm-chart-title { color:#14261C; }
    body.dark-mode .skm-chart-title { color:#EFECE4 !important; }
    .skm-big-num { color:#2E6B47; }
    body.dark-mode .skm-big-num { color:#EFECE4 !important; }
    .chart-wrap { position:relative; height:300px; }
    /* Badge pil distribusi skor 1★–3★ (rendah) — inline agar tak tertahan cache CSS eksternal */
    .skm-badge-zero { background:#EFECE4 !important; color:#14261C !important; border:1px solid #C2B280 !important; }
    body.dark-mode .skm-badge-zero { background:rgba(255,255,255,.10) !important; color:#ffffff !important; border-color:transparent !important; }
    /* Accordion bawah (Rata-rata per pertanyaan & Daftar jawaban responden) */
    .skm-acc summary { list-style:none; cursor:pointer; }
    .skm-acc summary::-webkit-details-marker { display:none; }
    .skm-acc[open] .skm-acc-icon { transform: rotate(180deg); }
    /* Pengaman Light Mode: paksa gelap walau OS gelap (dark: media aktif) */
    html:not(.dark) .skm-acc-label { color:#14261C !important; }
    html:not(.dark) .skm-acc-muted { color:#475569 !important; }
    html:not(.dark) .skm-acc-icon { color:#14261C !important; }
    html:not(.dark) .skm-acc-badge { background:#F4F1EA !important; color:#14261C !important; border-color:#C2B280 !important; }
    /* Light Mode: jamin semua teks detail accordion gelap & terbaca (walau OS gelap) */
    html:not(.dark) body:not(.dark) #skm-detail-accordions :is(h2, h3, h4, p, span, svg) { color:#14261C !important; }
    html:not(.dark) body:not(.dark) #skm-detail-accordions .skm-acc-badge { background:#F4F1EA !important; color:#14261C !important; border:1px solid rgba(194,178,128,.7) !important; }
    /* Light Mode: jaga dropdown filter Tahun/Triwulan & tombol Reset tetap kontras di atas kartu putih */
    html:not(.dark) body:not(.dark) #skm-filter-form select.skm-filter-select,
    html:not(.dark) body:not(.dark) #skm-filter-form select.skm-filter-select option {
        background-color: #F4F1EA !important;
        border: 1px solid rgba(194, 178, 128, 0.7) !important;
        color: #14261C !important;
    }
    html:not(.dark) body:not(.dark) #skm-filter-form .skm-filter-reset {
        background-color: #F4F1EA !important;
        border: 1px solid rgba(194, 178, 128, 0.7) !important;
        color: #14261C !important;
    }
    html:not(.dark) body:not(.dark) #skm-filter-form .skm-filter-reset i {
        background-color: transparent !important;
        color: #14261C !important;
    }
    html:not(.dark) body:not(.dark) #skm-filter-form .skm-filter-reset:hover {
        background-color: #EAE4D7 !important;
    }
</style>
@endsection

@section('content')
<div class="p-5 lg:p-8">

    {{-- PENJELASAN TOP --}}
    <div class="rounded-xl skm-card p-5 mb-6 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="w-11 h-11 rounded-full bg-gold/20 text-gold flex items-center justify-center shrink-0"><i class="fa-solid fa-clipboard-question"></i></div>
        <div class="flex-1">
            <div class="font-bold skm-title text-sm">{{ __('Survei Kepuasan Masyarakat (SKM)') }}</div>
            <p class="text-xs skm-muted mt-1">{{ __('Halaman ini menampilkan rekapitulasi hasil kuesioner kepuasan masyarakat terhadap layanan E-Zakat, terdiri dari 10 pertanyaan dengan skala 1–5 (1 = sangat tidak puas, 5 = sangat puas). Sajikan dalam bentuk grafik untuk memudahkan evaluasi kualitas layanan.') }}</p>
        </div>
        @php $exportParams = array_filter(['year' => $filterYear, 'quarter' => $filterQuarter]); @endphp
        <a href="{{ route('admin.skm.export', $exportParams) }}" class="inline-flex items-center gap-2 bg-olive hover:bg-olive2 text-white text-xs font-bold px-4 py-2.5 rounded-full shadow-md transition active:scale-[0.98] shrink-0">
            <i class="fa-solid fa-file-excel"></i> {{ __('Export Excel') }}
        </a>
    </div>

    {{-- FILTER TRIWULAN & TAHUN --}}
    <form id="skm-filter-form" method="GET" action="{{ route('admin.skm') }}" class="rounded-xl bg-white border border-[#C2B280]/40 p-4 mb-6 dark:bg-[#163022] dark:border-white/10 shadow-sm grid grid-cols-2 sm:grid-cols-4 gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold skm-stat-label mb-1" style="color:#14261C">{{ __('Tahun') }}</label>
            <select name="year" class="skm-filter-select w-full border border-[#C2B280]/70 rounded-xl px-3 py-2 text-sm bg-[#F4F1EA] text-[#14261C] dark:bg-[#163022] dark:border-white/10 dark:text-white outline-none focus:border-gold">
                <option value="">{{ __('Semua Tahun') }}</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" @selected($filterYear === $y)>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold skm-stat-label mb-1" style="color:#14261C">{{ __('Triwulan') }}</label>
            <select name="quarter" class="skm-filter-select w-full border border-[#C2B280]/70 rounded-xl px-3 py-2 text-sm bg-[#F4F1EA] text-[#14261C] dark:bg-[#163022] dark:border-white/10 dark:text-white outline-none focus:border-gold">
                <option value="">{{ __('Semua Triwulan') }}</option>
                @for($q = 1; $q <= 4; $q++)
                    <option value="{{ $q }}" @selected($filterQuarter === $q)>{{ __('Triwulan') }} {{ $q }} ({{ \App\Http\Controllers\SkmController::quarterLabel($q) }})</option>
                @endfor
            </select>
        </div>
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-olive hover:bg-olive2 text-white text-xs font-bold px-4 py-2.5 rounded-full shadow-md transition active:scale-[0.98]">
            <i class="fa-solid fa-filter"></i> {{ __('Terapkan') }}
        </button>
        <a href="{{ route('admin.skm') }}" class="skm-filter-reset inline-flex items-center justify-center gap-2 bg-[#F4F1EA] border border-[#C2B280]/70 text-[#14261C] text-xs font-bold px-4 py-2.5 rounded-full transition hover:bg-[#EAE4D7] dark:bg-transparent dark:border-white/15 dark:text-white dark:hover:bg-white/10">
            <i class="fa-solid fa-rotate-left"></i> {{ __('Reset') }}
        </a>
    </form>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="rounded-xl bg-white border border-[#C2B280]/40 p-5 dark:bg-[#163022] dark:border-white/10 shadow-sm">
            <div class="text-3xl font-extrabold skm-big-num text-[#2E6B47]">{{ $count }}</div>
            <div class="text-xs skm-stat-label font-semibold mt-1" style="color:#14261C">{{ __('Total responden') }}</div>
        </div>
        <div class="rounded-xl bg-white border border-[#C2B280]/40 p-5 dark:bg-[#163022] dark:border-white/10 shadow-sm">
            <div class="text-3xl font-extrabold skm-big-num text-[#2E6B47]">{{ $overall }}</div>
            <div class="text-xs skm-stat-label font-semibold mt-1" style="color:#14261C">{{ __('Rata-rata keseluruhan') }}</div>
        </div>
        <div class="rounded-xl bg-white border border-[#C2B280]/40 p-5 dark:bg-[#163022] dark:border-white/10 shadow-sm flex flex-col justify-between">
            <div class="flex items-center gap-2 flex-wrap">
                @foreach($dist as $s => $c)
                <span class="text-[10px] px-2 py-1 rounded-full {{ $s >= 4 ? 'bg-[#2E6B47] text-white font-bold' : 'skm-badge-zero font-semibold' }}\">{{ $s }}★ {{ $c }}</span>
                @endforeach
            </div>
            <div class="text-xs skm-stat-label font-semibold mt-2" style="color:#14261C">{{ __('Distribusi jawaban (1–5)') }}</div>
        </div>
    </div>

    {{-- GRAFIK --}}
    <div class="rounded-xl bg-white border border-[#C2B280]/40 p-5 mb-6 dark:bg-[#163022] dark:border-white/10 shadow-sm">
        <div class="font-bold skm-chart-title text-sm mb-4"><i class="fa-solid fa-chart-column text-[#2E6B47] dark:text-gold mr-2"></i>{{ __('Grafik Rata-rata Skor per Pertanyaan') }}</div>
        @if($count > 0)
            <div class="chart-wrap"><canvas id="skmChart"></canvas></div>
        @else
            <div class="text-xs skm-stat-label" style="color:#14261C">{{ __('Belum ada data untuk grafik.') }}</div>
        @endif
    </div>

    {{-- RINCIAN PER PERTANYAAN — ACCORDION --}}
    <div id="skm-detail-accordions">
    <details class="skm-acc mb-6 rounded-2xl bg-white border border-[#C2B280]/50 dark:bg-[#14261C]/95 dark:border-white/10 overflow-hidden group">
        <summary class="flex items-center justify-between gap-3 px-5 py-3.5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gold/20 text-gold flex items-center justify-center shrink-0"><i class="fa-solid fa-chart-simple"></i></div>
                <span class="text-sm font-semibold skm-acc-label text-[#14261C] dark:text-white">{{ __('Rata-rata skor per pertanyaan (1–5)') }}</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="skm-acc-badge text-xs font-medium px-2.5 py-0.5 rounded-full bg-[#F4F1EA] text-[#14261C] border border-[#C2B280] dark:bg-white/10 dark:text-white dark:border-white/15">{{ count($averages) }} {{ __('Pertanyaan') }}</span>
                <i class="fa-solid fa-chevron-down skm-acc-icon w-4 h-4 text-[#14261C] dark:text-white transition-transform duration-200"></i>
            </div>
        </summary>
        <div class="px-5 pb-4">
            @forelse($averages as $i => $avg)
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex-1 text-xs sm:text-sm skm-acc-label text-[#14261C] dark:text-white">{{ $questions[$i] }}</div>
                    <div class="w-10 text-right text-xs sm:text-sm font-extrabold {{ $avg >= 4 ? 'text-gold' : 'text-[#14261C] dark:text-white' }}\">{{ number_format($avg, 2, ',', '.') }}</div>
                </div>
            @empty
                <div class="text-xs sm:text-sm skm-acc-muted text-slate-600 dark:text-white/75">{{ __('Belum ada data.') }}</div>
            @endforelse
        </div>
    </details>

    {{-- DAFTAR JAWABAN RESPONDEN — ACCORDION --}}
    <details class="skm-acc mb-6 rounded-2xl bg-white border border-[#C2B280]/50 dark:bg-[#14261C]/95 dark:border-white/10 overflow-hidden group">
        <summary class="flex items-center justify-between gap-3 px-5 py-3.5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gold/20 text-gold flex items-center justify-center shrink-0"><i class="fa-solid fa-users"></i></div>
                <span class="text-sm font-semibold skm-acc-label text-[#14261C] dark:text-white">{{ __('Daftar jawaban responden') }}</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="skm-acc-badge text-xs font-medium px-2.5 py-0.5 rounded-full bg-[#F4F1EA] text-[#14261C] border border-[#C2B280] dark:bg-white/10 dark:text-white dark:border-white/15">{{ count($responses) }} {{ __('Responden') }}</span>
                <i class="fa-solid fa-chevron-down skm-acc-icon w-4 h-4 text-[#14261C] dark:text-white transition-transform duration-200"></i>
            </div>
        </summary>
        <div class="px-5 pb-5 space-y-3">
            @forelse($responses as $rsp)
                <div class="rounded-2xl bg-[#F9F7F2] border border-[#C2B280]/50 dark:bg-white/5 dark:border-white/10 p-4">
                    <div class="flex justify-between items-center gap-2 text-xs sm:text-sm mb-2">
                        <span class="font-bold skm-acc-label text-[#14261C] dark:text-white">{{ $rsp->user ? $rsp->user->name : __('Tamu / anonim') }}</span>
                        <span class="skm-acc-muted text-slate-600 dark:text-white/75 shrink-0">{{ $rsp->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex gap-1 flex-wrap">
                        @foreach($rsp->answers as $a)
                            <span class="w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-bold {{ $a >= 4 ? 'bg-gold text-oliveDark' : 'bg-[#EFECE4] text-[#14261C] border border-[#C2B280] dark:bg-white/10 dark:text-white dark:border-white/15' }}\">{{ $a }}</span>
                        @endforeach
                    </div>
                    @if($rsp->comment)
                        <p class="mt-3 text-xs sm:text-sm italic skm-acc-muted text-slate-600 dark:text-white/75">“{{ $rsp->comment }}”</p>
                    @endif
                </div>
            @empty
                <div class="text-center py-12 skm-acc-muted text-slate-600 dark:text-white/75 text-sm">{{ __('Belum ada jawaban survei.') }}</div>
            @endforelse
        </div>
    </details>
    </div>
</div>
@endsection

@section('scripts')
@if($count > 0)
<script>
window.ezOnReady(function () {
    var canvas = document.getElementById('skmChart');
    if (!canvas || typeof Chart === 'undefined') return;

    function getPalette(isDark) {
        if (isDark) return {
            border: '#4ADE80',
            fillTop: 'rgba(74,222,128,0.35)',
            fillBottom: 'rgba(74,222,128,0.05)',
            point: '#4ADE80', pointBorder: '#4ADE80',
            tick: '#CBD5E1',
            grid: 'rgba(255,255,255,0.08)'
        };
        return {
            border: '#2E6B47',
            fillTop: 'rgba(46,107,71,0.30)',
            fillBottom: 'rgba(46,107,71,0.03)',
            point: '#2E6B47', pointBorder: '#2E6B47',
            tick: '#334155',
            grid: 'rgba(20,38,28,0.08)'
        };
    }

    var labels = {!! json_encode(collect($averages)->keys()->map(fn ($i) => 'Q' . ($i + 1))->values()) !!};
    var data = {!! json_encode(array_values($averages)) !!};
    var pal = getPalette(document.body.classList.contains('dark-mode'));
    var chart = null;

    function render() {
        if (chart) chart.destroy();
        chart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Rata-rata skor',
                    data: data,
                    backgroundColor: pal.border,
                    borderColor: pal.border,
                    borderWidth: 1.5,
                    borderRadius: 6,
                    maxBarThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) { return 'Skor: ' + ctx.parsed.y.toFixed(2); }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 5,
                        ticks: { color: pal.tick, stepSize: 1 },
                        grid: { color: pal.grid }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: pal.tick }
                    }
                }
            }
        });
    }

    function applyTheme() {
        var next = getPalette(document.body.classList.contains('dark-mode'));
        Object.assign(pal, next);
        if (chart) {
            chart.data.datasets[0].backgroundColor = pal.border;
            chart.data.datasets[0].borderColor = pal.border;
            chart.options.scales.y.ticks.color = pal.tick;
            chart.options.scales.y.grid.color = pal.grid;
            chart.options.scales.x.ticks.color = pal.tick;
            chart.update();
        }
    }

    render();

    // Sinkronisasi real-time: saat tema berubah tanpa refresh
    var obs = new MutationObserver(applyTheme);
    obs.observe(document.body, { attributes: true, attributeFilter: ['class'] });
});
</script>
@endif
@endsection
