@extends('layouts.app')

@section('header-title', 'Sejarah Kehadiran')
@section('header-sub', 'Rekod kehadiran merentas mesyuarat JPICT yang telah diadakan')

@section('content')
<style>
    .ringkasa { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    @media (max-width: 820px) { .ringkasa { grid-template-columns: 1fr; } }
    .ringkasa .kad {
        background: #fff; border-radius: var(--radius); box-shadow: var(--shadow);
        border: 1px solid var(--border); border-top: 3px solid var(--gold); padding: 1rem 1.25rem;
    }
    .ringkasa .nil { font-size: 1.5rem; font-weight: 700; color: var(--navy); }
    .ringkasa .lbl { font-size: .75rem; color: var(--secondary); font-weight: 500; }
    .penapis { display: flex; gap: .6rem; flex-wrap: wrap; align-items: flex-end; }
</style>

<div class="card card-accent-navy mb-4">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h6 class="card-title mb-1">{{ $ahli['nama'] ?? 'Ahli JPICT' }}</h6>
                        <p class="text-muted-sm mb-0">{{ $ahli['jawatan'] ?? '' }} &bull; {{ $ahli['bahagian'] ?? '' }}</p>
                    </div>
                    <span class="badge badge-hadir"><i class="bi bi-person-check mr-1"></i>{{ $ahli['kategori'] ?? 'Ahli' }}</span>
                </div>
            </div>

            <div class="ringkasa mb-4">
                <div class="kad"><div class="nil">{{ $jumlahMesyuarat }}</div><div class="lbl">Jumlah Mesyuarat Direkodkan</div></div>
                <div class="kad"><div class="nil">{{ $jumlahHadir }}</div><div class="lbl">Jumlah Kehadiran</div></div>
                <div class="kad"><div class="nil">{{ $peratus }}%</div><div class="lbl">Peratus Kehadiran Keseluruhan</div></div>
            </div>

            <div class="card card-accent-top">
                <div class="card-header">
                    <h6 class="card-title"><i class="bi bi-clock-history mr-2 text-gold"></i>Rekod Kehadiran Individu</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('sejarah') }}" class="penapis mb-3">
                        <div>
                            <label class="form-label">Tahun</label>
                            <select name="tahun" class="form-control" style="width:160px;">
                                <option value="">Semua Tahun</option>
                                @foreach ($tahun as $t)
                                    <option value="{{ $t }}" {{ $filterTahun === $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Bilangan Mesyuarat</label>
                            <select name="bilangan" class="form-control" style="width:180px;">
                                <option value="">Semua Bilangan</option>
                                @foreach ($bilangan as $b)
                                    <option value="{{ $b }}" {{ $filterBil === $b ? 'selected' : '' }}>Bil. {{ $b }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel mr-1"></i>Tapis</button>
                        <a href="{{ route('sejarah') }}" class="btn btn-secondary">Set Semula</a>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Bil. Mesyuarat</th><th>Tarikh</th><th>Status Kehadiran</th><th>Masa Pengesahan</th><th>Maklumat Wakil / Sebab</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rekod as $r)
                                    <tr>
                                        <td class="font-weight-600">{{ $r['bilangan'] }}</td>
                                        <td>{{ $r['tarikh'] }}</td>
                                        <td>
                                            @if ($r['status'] === 'Hadir secara fizikal')<span class="badge badge-hadir">Fizikal</span>
                                            @elseif ($r['status'] === 'Hadir secara dalam talian')<span class="badge badge-online">Dalam Talian</span>
                                            @elseif ($r['status'] === 'Hadir melalui wakil')<span class="badge badge-wakil">Wakil</span>
                                            @elseif ($r['status'] === 'Tidak hadir')<span class="badge badge-tidak">Tidak Hadir</span>
                                            @else<span class="badge badge-belum">Belum</span>@endif
                                        </td>
                                        <td>{{ $r['masa'] }}</td>
                                        <td>
                                            @if (!empty($r['wakil']))
                                                {{ $r['wakil']['nama'] }} ({{ $r['wakil']['jawatan'] }} &bull; {{ $r['wakil']['email'] }})
                                            @elseif (!empty($r['sebab']))
                                                {{ $r['sebab'] }}
                                            @else
                                                <span class="text-muted-sm">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted-sm py-4">Tiada rekod bagi penapis ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

@endsection
