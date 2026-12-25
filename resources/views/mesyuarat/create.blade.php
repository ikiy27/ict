@extends('layouts.app')

@section('header-title', 'Wujudkan Mesyuarat Baharu')
@section('header-sub', 'Tetapkan maklumat mesyuarat serta tempoh pendaftaran kehadiran')

@section('content')
<form onsubmit="return false;">
            <div class="row">
                <div class="col-xl-8 mb-4">
                    <div class="card card-accent-navy h-100">
                        <div class="card-header"><h6 class="card-title"><i class="bi bi-calendar-plus mr-2 text-gold"></i>Maklumat Mesyuarat</h6></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Nama Mesyuarat</label>
                                    <input type="text" class="form-control" value="Mesyuarat Jawatankuasa Pemandu ICT (JPICT) Kementerian Dalam Negeri">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Bilangan Mesyuarat</label>
                                    <input type="text" class="form-control" placeholder="cth: 4/2025">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tahun</label>
                                    <input type="text" class="form-control" value="2025">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tarikh Mesyuarat</label>
                                    <input type="date" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Masa</label>
                                    <input type="time" class="form-control">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Tempat</label>
                                    <input type="text" class="form-control" value="Dewan Persidangan Utama, Aras 5, Kompleks KDN, Putrajaya">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Pengerusi Mesyuarat</label>
                                    <select class="form-control jpict-select">
                                        <option value=""></option>
                                        @foreach ($pengerusi as $p)
                                            <option value="{{ $p['id'] }}">{{ $p['nama'] }} &mdash; {{ $p['jawatan'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <h6 class="card-title mb-3"><i class="bi bi-door-open mr-2 text-gold"></i>Tempoh Pendaftaran Kehadiran</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tarikh & Masa Pembukaan</label>
                                    <input type="datetime-local" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tarikh & Masa Penutupan</label>
                                    <input type="datetime-local" class="form-control">
                                </div>
                            </div>

                            <div class="alert alert-info mb-0">
                                <i class="bi bi-lightbulb mr-2"></i>Sesi kehadiran boleh dibuka dan ditutup semula pada bila-bila masa dari halaman detail mesyuarat.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 mb-4">
                    <div class="card card-accent-top h-100">
                        <div class="card-header"><h6 class="card-title"><i class="bi bi-people mr-2 text-gold"></i>Senarai Ahli</h6></div>
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="salinAhli" checked>
                                <label class="form-check-label" for="salinAhli" style="font-size:.8rem;">
                                    Salin senarai ahli daripada mesyuarat sebelumnya
                                </label>
                            </div>
                            <label class="form-label">Mesyuarat Rujukan</label>
                            <select class="form-control jpict-select mb-3">
                                @foreach ($terdahulu as $m)
                                    <option value="{{ $m['id'] }}">Bil. {{ $m['bilangan'] }} &mdash; {{ $m['tarikh'] }}</option>
                                @endforeach
                            </select>
                            <button type="button" id="btnSimpan" class="btn btn-gold w-100"><i class="bi bi-save mr-2"></i>Simpan & Jana Pautan / QR</button>
                            <a href="{{ route('mesyuarat.index') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
            </form>

@endsection

@push('scripts')
<script>
    document.getElementById('btnSimpan').addEventListener('click', function () {
        Swal.fire({
            icon: 'success',
            title: 'Mesyuarat Disimpan',
            text: 'Pautan kehadiran dan QR Code telah dijana untuk mesyuarat ini.',
            confirmButtonColor: '#0b2447'
        });
    });
</script>
@endpush
