@extends('layouts.app')

@section('header-title', 'Dashboard Urus Setia JPICT')
@section('header-sub', 'Pemantauan kehadiran Mesyuarat JPICT Bil. ' . $mesyuarat['bilangan'] . ' secara masa nyata')

@section('content')
<style>
    .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }
    @media (max-width: 1400px) { .kpi-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 1000px) { .kpi-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 620px) { .kpi-grid { grid-template-columns: 1fr; } }

    .kpi-card {
        background: #fff; border-radius: var(--radius); padding: 1.1rem 1.25rem;
        box-shadow: var(--shadow); border: 1px solid var(--border); border-top: 3px solid var(--navy);
        display: flex; align-items: center; justify-content: space-between; gap: .75rem; height: 100%;
    }
    .kpi-card.gold { border-top-color: var(--gold); }
    .kpi-card .kpi-value { font-size: 1.6rem; font-weight: 700; color: var(--navy); line-height: 1.2; }
    .kpi-card .kpi-label { font-size: .76rem; font-weight: 500; color: var(--secondary); }
    .kpi-card .kpi-sub { font-size: .68rem; color: #93a1b8; }
    .kpi-ico {
        width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex: none;
    }
    .kpi-ico.navy { background: #eaf0f9; color: var(--navy); }
    .kpi-ico.gold { background: var(--gold-soft); color: var(--gold-dark); }
    .kpi-ico.green { background: #e9f7ef; color: var(--success); }
    .kpi-ico.red { background: #fdecec; color: var(--danger); }
    .kpi-ico.blue { background: #e7f0fd; color: #1e3a8a; }
    .kpi-ico.grey { background: #eef0f4; color: #475569; }

    .chart-card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--border); }
    .chart-card .chart-header { padding: 1rem 1.25rem .5rem; display: flex; align-items: center; justify-content: space-between; }
    .chart-card .chart-header h6 { font-size: .875rem; font-weight: 600; color: var(--navy); margin: 0; }
    .chart-card .chart-body { padding: .5rem 1rem 1rem; }

    .banner {
        background: linear-gradient(135deg, var(--navy) 0%, var(--navy-3) 100%);
        border-radius: var(--radius); padding: 1.1rem 1.4rem; color: #fff; display: flex;
        align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem;
        box-shadow: 0 8px 22px rgba(11,36,71,.3); flex-wrap: wrap;
    }
    .banner .b-ico { width: 46px; height: 46px; background: rgba(200,164,77,.25); border: 1px solid var(--gold); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: var(--gold); flex: none; }
    .banner h5 { font-size: 1rem; font-weight: 600; margin: 0; }
    .banner p { font-size: .78rem; opacity: .85; margin: 2px 0 0; }
    .btn-banner { background: var(--gold); color: var(--navy); padding: .5rem 1.1rem; border-radius: .5rem; font-size: .78rem; font-weight: 600; text-decoration: none; }
    .btn-banner:hover { background: #fff; color: var(--navy); text-decoration: none; }
</style>

<!-- Sepanduk mesyuarat semasa -->
            <div class="banner">
                <div class="d-flex align-items-center">
                    <div class="b-ico"><i class="bi bi-calendar2-check"></i></div>
                    <div class="ml-3">
                        <h5>{{ $mesyuarat['nama'] }} &mdash; Bil. {{ $mesyuarat['bilangan'] }}</h5>
                        <p>{{ $mesyuarat['tarikh'] }} &bull; {{ $mesyuarat['masa'] }} &bull; {{ $mesyuarat['tempat'] }}</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('kehadiran.daftar') }}" class="btn-banner"><i class="bi bi-pencil-square mr-1"></i> Daftar Kehadiran</a>
                    <a href="{{ route('mesyuarat.show', $mesyuarat['id']) }}" class="btn-banner" style="background:#fff;"><i class="bi bi-qr-code mr-1"></i> QR & Pautan</a>
                </div>
            </div>

            <!-- KPI cards -->
            <div class="kpi-grid mb-4">
                <div class="kpi-card"><div><div class="kpi-value">{{ $jumlahAhli }}</div><div class="kpi-label">Jumlah Ahli JPICT</div><div class="kpi-sub">Ahli aktif berdaftar</div></div><div class="kpi-ico navy"><i class="bi bi-people-fill"></i></div></div>
                <div class="kpi-card gold"><div><div class="kpi-value">{{ $jumlahHadir }}</div><div class="kpi-label">Jumlah Hadir</div><div class="kpi-sub">Fizikal + dalam talian + wakil</div></div><div class="kpi-ico green"><i class="bi bi-check2-circle"></i></div></div>
                <div class="kpi-card"><div><div class="kpi-value">{{ $online }}</div><div class="kpi-label">Dalam Talian</div><div class="kpi-sub">Hadir secara maya</div></div><div class="kpi-ico blue"><i class="bi bi-camera-video"></i></div></div>
                <div class="kpi-card"><div><div class="kpi-value">{{ $wakil }}</div><div class="kpi-label">Melalui Wakil</div><div class="kpi-sub">Kehadiran diwakili</div></div><div class="kpi-ico gold"><i class="bi bi-person-badge"></i></div></div>
                <div class="kpi-card"><div><div class="kpi-value">{{ $tidakHadir }}</div><div class="kpi-label">Tidak Hadir</div><div class="kpi-sub">Dengan sebab dicatat</div></div><div class="kpi-ico red"><i class="bi bi-x-circle"></i></div></div>
                <div class="kpi-card"><div><div class="kpi-value">{{ $belum }}</div><div class="kpi-label">Belum Mengesahkan</div><div class="kpi-sub">Menunggu pengesahan ahli</div></div><div class="kpi-ico grey"><i class="bi bi-hourglass-split"></i></div></div>
                <div class="kpi-card gold"><div><div class="kpi-value">{{ $peratus }}%</div><div class="kpi-label">Peratus Kehadiran</div><div class="kpi-sub">Mesyuarat Bil. {{ $mesyuarat['bilangan'] }}</div></div><div class="kpi-ico navy"><i class="bi bi-graph-up-arrow"></i></div></div>
                <div class="kpi-card"><div><div class="kpi-value">4</div><div class="kpi-label">Mesyuarat Direkodkan</div><div class="kpi-sub">Termasuk arkib {{"2024"}}</div></div><div class="kpi-ico navy"><i class="bi bi-archive"></i></div></div>
            </div>

            <!-- Carta -->
            <div class="row">
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="chart-card h-100">
                        <div class="chart-header"><h6><i class="bi bi-pie-chart-fill mr-2 text-gold"></i>Status Kehadiran</h6></div>
                        <div class="chart-body"><div id="carta-donut"></div></div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="chart-card h-100">
                        <div class="chart-header"><h6><i class="bi bi-bar-chart-fill mr-2 text-gold"></i>Kehadiran Mengikut Bahagian / Agensi</h6></div>
                        <div class="chart-body"><div id="carta-bar"></div></div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-12 mb-4">
                    <div class="chart-card h-100">
                        <div class="chart-header"><h6><i class="bi bi-graph-up mr-2 text-gold"></i>Trend Kehadiran Mengikut Mesyuarat</h6></div>
                        <div class="chart-body"><div id="carta-line"></div></div>
                    </div>
                </div>
            </div>

            <!-- Senarai kehadiran masa nyata -->
            <div class="card card-accent-top">
                <div class="card-header">
                    <h6 class="card-title"><i class="bi bi-activity mr-2 text-gold"></i>Senarai Kehadiran Masa Nyata</h6>
                    <span class="text-muted-sm">Dikemas kini secara automatik</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr><th>Nama Ahli</th><th>Bahagian / Agensi</th><th>Status</th><th>Masa Pengesahan</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($senaraiNyata as $r)
                                    <tr>
                                        <td class="font-weight-600">{{ $r['nama'] }}</td>
                                        <td>{{ $r['bahagian'] }}</td>
                                        <td>
                                            @if ($r['status'] === 'Hadir secara fizikal')<span class="badge badge-hadir">Fizikal</span>
                                            @elseif ($r['status'] === 'Hadir secara dalam talian')<span class="badge badge-online">Dalam Talian</span>
                                            @elseif ($r['status'] === 'Hadir melalui wakil')<span class="badge badge-wakil">Wakil</span>
                                            @elseif ($r['status'] === 'Tidak hadir')<span class="badge badge-tidak">Tidak Hadir</span>
                                            @else<span class="badge badge-belum">Belum</span>@endif
                                        </td>
                                        <td>{{ $r['masa'] }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted-sm py-4">Tiada rekod kehadiran.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var warna = ['#0b2447', '#2a7de1', '#c8a44d', '#c0392b', '#94a3b8'];

        // Donut status kehadiran
        new ApexCharts(document.querySelector('#carta-donut'), {
            chart: { type: 'donut', height: 320, fontFamily: 'Inter, sans-serif' },
            series: [{!! json_encode([$stat['fizikal'], $stat['online'], $stat['wakil'], $stat['tidak'], $stat['belum']]) !!}],
            labels: ['Fizikal', 'Dalam Talian', 'Wakil', 'Tidak Hadir', 'Belum Sahkan'],
            colors: warna,
            legend: { position: 'bottom', fontSize: '12px', fontWeight: 500 },
            dataLabels: { enabled: true, style: { fontSize: '11px', fontWeight: 600 } },
            stroke: { width: 2, colors: ['#fff'] },
            plotOptions: { pie: { donut: { size: '62%', labels: { show: true, total: { show: true, label: 'Jumlah Ahli', fontSize: '12px', color: '#5f6b7d' } } } } }
        }).render();

        // Bar kehadiran mengikut bahagian
        new ApexCharts(document.querySelector('#carta-bar'), {
            chart: { type: 'bar', height: 320, fontFamily: 'Inter, sans-serif', toolbar: { show: false } },
            series: [{ name: 'Hadir', data: {!! json_encode(array_values($statBahagian)) !!} }],
            xaxis: { categories: {!! json_encode(array_keys($statBahagian)) !!}, labels: { trim: true, maxHeight: 120, style: { fontSize: '10px' } } },
            colors: ['#0b2447'],
            plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '70%' } },
            dataLabels: { enabled: true, style: { fontSize: '11px', colors: ['#1d2733'] } },
            grid: { borderColor: '#e3e9f2' }
        }).render();

        // Line trend mesyuarat
        new ApexCharts(document.querySelector('#carta-line'), {
            chart: { type: 'line', height: 320, fontFamily: 'Inter, sans-serif', toolbar: { show: false } },
            series: [
                { name: 'Hadir', data: {!! json_encode($trend['hadir']) !!} },
                { name: 'Jumlah Ahli', data: {!! json_encode($trend['jumlah']) !!} }
            ],
            xaxis: { categories: {!! json_encode($trend['labels']) !!} },
            colors: ['#c8a44d', '#0b2447'],
            stroke: { curve: 'smooth', width: 3 },
            markers: { size: 5 },
            legend: { position: 'top' },
            grid: { borderColor: '#e3e9f2' }
        }).render();
    });
</script>
@endpush
