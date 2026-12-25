@extends('layouts.app')

@section('header-title', 'Modul Laporan')
@section('header-sub', 'Jana dan eksport laporan kehadiran dalam format PDF dan Excel')

@section('content')
<style>
    .senarai-laporan { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    @media (max-width: 1200px) { .senarai-laporan { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 700px) { .senarai-laporan { grid-template-columns: 1fr; } }
    .kad-laporan {
        background: #fff; border-radius: var(--radius); box-shadow: var(--shadow);
        border: 1px solid var(--border); border-top: 3px solid var(--navy); padding: 1.1rem 1.2rem;
        display: flex; flex-direction: column; gap: .6rem; height: 100%;
    }
    .kad-laporan .iko { width: 42px; height: 42px; border-radius: 12px; background: var(--gold-soft); color: var(--gold-dark); display: flex; align-items: center; justify-content: center; font-size: 1.05rem; }
    .kad-laporan h6 { font-size: .875rem; font-weight: 600; color: var(--navy); margin: 0; }
    .kad-laporan p { font-size: .74rem; color: var(--secondary); margin: 0; flex: 1; }
</style>

<div class="card card-accent-top mb-4">
                <div class="card-body">
                    <form class="d-flex gap-2 flex-wrap align-items-end">
                        <div style="width: 260px;">
                            <label class="form-label">Mesyuarat</label>
                            <select class="form-control">
                                @foreach ($senarai as $m)
                                    <option>Bil. {{ $m['bilangan'] }} &mdash; {{ $m['tarikh'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="width: 160px;">
                            <label class="form-label">Tahun</label>
                            <select class="form-control"><option>2025</option><option>2024</option></select>
                        </div>
                        <div style="width: 220px;">
                            <label class="form-label">Bahagian / Jabatan / Agensi</label>
                            <select class="form-control"><option>Semua Bahagian / Agensi</option></select>
                        </div>
                        <button type="button" class="btn btn-primary"><i class="bi bi-funnel mr-1"></i>Tapis</button>
                    </form>
                </div>
            </div>

            <div class="senarai-laporan">

                <div class="kad-laporan">
                    <div class="iko"><i class="bi bi-list-check"></i></div>
                    <h6>Senarai Kehadiran Setiap Mesyuarat</h6>
                    <p>Senarai penuh status kehadiran ahli bagi sesuatu bilangan mesyuarat.</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('laporan.cetak', ['jenis' => 'senarai-kehadiran', 'bentuk' => 'pdf']) }}" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-pdf mr-1"></i>PDF</a>
                        <a href="{{ route('laporan.cetak', ['jenis' => 'senarai-kehadiran', 'bentuk' => 'excel']) }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel mr-1"></i>Excel</a>
                    </div>
                </div>

                <div class="kad-laporan">
                    <div class="iko"><i class="bi bi-person-lines-fill"></i></div>
                    <h6>Laporan Kehadiran Individu</h6>
                    <p>Sejarah, jumlah hadir dan peratus kehadiran bagi setiap ahli JPICT.</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('laporan.cetak', ['jenis' => 'individu', 'bentuk' => 'pdf']) }}" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-pdf mr-1"></i>PDF</a>
                        <a href="{{ route('laporan.cetak', ['jenis' => 'individu', 'bentuk' => 'excel']) }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel mr-1"></i>Excel</a>
                    </div>
                </div>

                <div class="kad-laporan">
                    <div class="iko"><i class="bi bi-calendar3"></i></div>
                    <h6>Laporan Kehadiran Tahunan</h6>
                    <p>Ringkasan kehadiran semua mesyuarat sepanjang tahun terpilih.</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('laporan.cetak', ['jenis' => 'tahunan', 'bentuk' => 'pdf']) }}" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-pdf mr-1"></i>PDF</a>
                        <a href="{{ route('laporan.cetak', ['jenis' => 'tahunan', 'bentuk' => 'excel']) }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel mr-1"></i>Excel</a>
                    </div>
                </div>

                <div class="kad-laporan">
                    <div class="iko"><i class="bi bi-building"></i></div>
                    <h6>Laporan Mengikut Jabatan dan Agensi</h6>
                    <p>Statistik kehadiran dikelolahkan mengikut bahagian, jabatan dan agensi.</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('laporan.cetak', ['jenis' => 'bahagian', 'bentuk' => 'pdf']) }}" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-pdf mr-1"></i>PDF</a>
                        <a href="{{ route('laporan.cetak', ['jenis' => 'bahagian', 'bentuk' => 'excel']) }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel mr-1"></i>Excel</a>
                    </div>
                </div>

                <div class="kad-laporan">
                    <div class="iko"><i class="bi bi-bar-chart-steps"></i></div>
                    <h6>Perbandingan Kehadiran Antara Mesyuarat</h6>
                    <p>Perbandingan jumlah dan peratus hadir merentas bilangan mesyuarat.</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('laporan.cetak', ['jenis' => 'perbandingan', 'bentuk' => 'pdf']) }}" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-pdf mr-1"></i>PDF</a>
                        <a href="{{ route('laporan.cetak', ['jenis' => 'perbandingan', 'bentuk' => 'excel']) }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel mr-1"></i>Excel</a>
                    </div>
                </div>

                <div class="kad-laporan">
                    <div class="iko"><i class="bi bi-person-x"></i></div>
                    <h6>Senarai Ahli Tidak Hadir</h6>
                    <p>Ahli yang tidak hadir beserta sebab keciciran bagi mesyuarat terpilih.</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('laporan.cetak', ['jenis' => 'tidak-hadir', 'bentuk' => 'pdf']) }}" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-pdf mr-1"></i>PDF</a>
                        <a href="{{ route('laporan.cetak', ['jenis' => 'tidak-hadir', 'bentuk' => 'excel']) }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel mr-1"></i>Excel</a>
                    </div>
                </div>

            </div>

@endsection
