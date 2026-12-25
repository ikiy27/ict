@extends('layouts.app')

@section('header-title', 'Pendaftaran Kehadiran')
@section('header-sub', 'Mesyuarat JPICT Bil. ' . $mesyuarat['bilangan'] . ' / ' . $mesyuarat['tahun'])

@section('content')
<style>
    .info-mesyuarat dt { font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; color: var(--secondary); font-weight: 600; }
    .info-mesyuarat dd { font-size: .875rem; color: var(--dark); font-weight: 500; margin-bottom: .7rem; }

    .status-pilihan { display: grid; grid-template-columns: repeat(2, 1fr); gap: .6rem; }
    @media (max-width: 620px) { .status-pilihan { grid-template-columns: 1fr; } }
    .status-pilihan .pilihan {
        border: 1.5px solid var(--border); border-radius: .6rem; padding: .7rem .8rem; cursor: pointer;
        display: flex; align-items: center; gap: .6rem; font-size: .8rem; font-weight: 500; background: #fff;
        transition: all .15s ease;
    }
    .status-pilihan .pilihan:hover { border-color: var(--gold); }
    .status-pilihan .pilihan.dipilih { border-color: var(--navy); background: var(--primary-light); box-shadow: 0 0 0 3px rgba(28,74,140,.1); }
    .status-pilihan input { display: none; }
    .status-pilihan .pilihan i { font-size: 1rem; color: var(--navy); }

    .maklumat-ahli .form-control { background: #f6f8fc; }
    .status-hadir { color: var(--success); font-weight: 600; }
</style>

@if (session('sudah_hadir'))
                <div class="alert alert-success mb-3">
                    <i class="bi bi-check-circle mr-2"></i> Kehadiran anda telah direkodkan pada {{ session('sudah_hadir') }}. Pendaftaran berulang bagi mesyuarat ini telah disekan.
                </div>
            @endif

            <div class="row">
                <!-- Maklumat mesyuarat -->
                <div class="col-xl-4 mb-4">
                    <div class="card card-accent-top h-100">
                        <div class="card-header"><h6 class="card-title"><i class="bi bi-info-circle mr-2 text-gold"></i>Maklumat Mesyuarat Semasa</h6></div>
                        <div class="card-body">
                            <dl class="info-mesyuarat mb-0">
                                <dt>Nama Mesyuarat</dt><dd>{{ $mesyuarat['nama'] }}</dd>
                                <dt>Bilangan / Tahun</dt><dd>{{ $mesyuarat['bilangan'] }} / {{ $mesyuarat['tahun'] }}</dd>
                                <dt>Tarikh</dt><dd>{{ $mesyuarat['tarikh'] }}</dd>
                                <dt>Masa</dt><dd>{{ $mesyuarat['masa'] }}</dd>
                                <dt>Tempat</dt><dd>{{ $mesyuarat['tempat'] }}</dd>
                                <dt>Pengerusi</dt><dd>{{ $mesyuarat['pengerusi'] }}</dd>
                            </dl>
                            <hr>
                            <p class="text-muted-sm mb-1"><i class="bi bi-door-open mr-1"></i> Pendaftaran dibuka: {{ $mesyuarat['pendaftaran_buka'] }}</p>
                            <p class="text-muted-sm mb-0"><i class="bi bi-door-closed mr-1"></i> Pendaftaran ditutup: {{ $mesyuarat['pendaftaran_tutup'] }}</p>
                        </div>
                    </div>
                </div>

                <!-- Borang kehadiran -->
                <div class="col-xl-8 mb-4">
                    <div class="card card-accent-navy h-100">
                        <div class="card-header">
                            <h6 class="card-title"><i class="bi bi-pencil-square mr-2 text-gold"></i>Pengesahan Kehadiran</h6>
                            <span class="badge badge-hadir">Sesi Dibuka</span>
                        </div>
                        <div class="card-body">

                            <div class="form-group">
                                <label class="form-label" for="cariAhli">Cari & Pilih Nama Ahli Mesyuarat</label>
                                <select id="cariAhli" class="form-control jpict-select">
                                    <option value=""></option>
                                    @foreach ($ahli as $a)
                                        <option value="{{ $a['id'] }}"
                                                data-nama="{{ $a['nama'] }}"
                                                data-gelaran="{{ $a['gelaran'] }}"
                                                data-jawatan="{{ $a['jawatan'] }}"
                                                data-gred="{{ $a['gred'] }}"
                                                data-bahagian="{{ $a['bahagian'] }}"
                                                data-email="{{ $a['email'] }}"
                                                data-kategori="{{ $a['kategori'] }}">{{ $a['nama'] }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted-sm">Taip nama untuk mencari. Maklumat ahli akan diisi secara automatik.</small>
                            </div>

                            <div class="maklumat-ahli">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nama Penuh</label>
                                        <input type="text" id="fNama" class="form-control" readonly placeholder="-">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Gelaran</label>
                                        <input type="text" id="fGelaran" class="form-control" readonly placeholder="-">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jawatan</label>
                                        <input type="text" id="fJawatan" class="form-control" readonly placeholder="-">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Gred</label>
                                        <input type="text" id="fGred" class="form-control" readonly placeholder="-">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Bahagian / Jabatan / Agensi</label>
                                        <input type="text" id="fBahagian" class="form-control" readonly placeholder="-">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">E-mel Rasmi</label>
                                        <input type="text" id="fEmail" class="form-control" readonly placeholder="-">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Kategori Keahlian JPICT</label>
                                        <input type="text" id="fKategori" class="form-control" readonly placeholder="-">
                                    </div>
                                    <div class="col-md-6 mb-3 d-flex align-items-end">
                                        <div class="alert alert-info mb-0 w-100 py-2"><i class="bi bi-shield-check mr-2"></i>Semak maklumat sebelum mengesahkan.</div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <label class="form-label">Status Kehadiran</label>
                            <div class="status-pilihan mb-3">
                                <label class="pilihan"><input type="radio" name="status" value="Hadir secara fizikal"><i class="bi bi-person-check"></i> Hadir secara fizikal</label>
                                <label class="pilihan"><input type="radio" name="status" value="Hadir secara dalam talian"><i class="bi bi-camera-video"></i> Hadir secara dalam talian</label>
                                <label class="pilihan"><input type="radio" name="status" value="Hadir melalui wakil"><i class="bi bi-person-badge"></i> Hadir melalui wakil</label>
                                <label class="pilihan"><input type="radio" name="status" value="Tidak hadir"><i class="bi bi-person-x"></i> Tidak hadir dengan sebab</label>
                            </div>

                            <div id="blokWakil" style="display:none;">
                                <div class="card mb-3" style="border:1px solid var(--gold) !important;">
                                    <div class="card-body">
                                        <h6 class="card-title mb-3"><i class="bi bi-person-plus mr-2 text-gold"></i>Maklumat Wakil</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-2"><label class="form-label">Nama Wakil</label><input type="text" class="form-control" placeholder="Nama penuh wakil"></div>
                                            <div class="col-md-4 mb-2"><label class="form-label">Jawatan Wakil</label><input type="text" class="form-control" placeholder="Jawatan wakil"></div>
                                            <div class="col-md-4 mb-2"><label class="form-label">E-mel Wakil</label><input type="email" class="form-control" placeholder="wakil@moha.gov.my"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="blokSebab" style="display:none;" class="mb-3">
                                <label class="form-label">Sebab Tidak Hadir</label>
                                <textarea class="form-control" rows="2" placeholder="Nyatakan sebab keciciran..."></textarea>
                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <span class="text-muted-sm"><i class="bi bi-clock mr-1"></i>Tarikh & masa pengesahan direkodkan secara automatik oleh sistem.</span>
                                <div>
                                    <span id="masaSah" class="status-hadir mr-3 d-none"></span>
                                    <button type="button" id="btnSah" class="btn btn-gold"><i class="bi bi-check2-square mr-2"></i>Sahkan Kehadiran</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var pilih = document.getElementById('cariAhli');
        var sudah = false;

        pilih.addEventListener('change', function () {
            var opt = pilih.options[pilih.selectedIndex];
            var isi = function (id, v) { document.getElementById(id).value = opt.getAttribute(v) || '-'; };
            isi('fNama', 'data-nama');
            isi('fGelaran', 'data-gelaran');
            isi('fJawatan', 'data-jawatan');
            isi('fGred', 'data-gred');
            isi('fBahagian', 'data-bahagian');
            isi('fEmail', 'data-email');
            isi('fKategori', 'data-kategori');
        });

        document.querySelectorAll('input[name="status"]').forEach(function (r) {
            r.addEventListener('change', function () {
                document.querySelectorAll('.status-pilihan .pilihan').forEach(function (l) { l.classList.remove('dipilih'); });
                r.closest('.pilihan').classList.add('dipilih');
                document.getElementById('blokWakil').style.display = r.value === 'Hadir melalui wakil' ? '' : 'none';
                document.getElementById('blokSebab').style.display = r.value === 'Tidak hadir' ? '' : 'none';
            });
        });

        document.getElementById('btnSah').addEventListener('click', function () {
            var nama = document.getElementById('fNama').value;
            var statusEl = document.querySelector('input[name="status"]:checked');

            if (!nama || nama === '-') {
                Swal.fire('Pilih nama ahli', 'Sila pilih nama anda daripada senarai terlebih dahulu.', 'warning');
                return;
            }
            if (!statusEl) {
                Swal.fire('Pilih status', 'Sila pilih status kehadiran anda.', 'warning');
                return;
            }
            if (sudah) {
                Swal.fire('Pendaftaran berulang', 'Kehadiran bagi ahli ini telah direkodkan untuk mesyuarat ini.', 'info');
                return;
            }

            sudah = true;
            var masa = new Date().toLocaleString('ms-MY', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
            var tanda = document.getElementById('masaSah');
            tanda.textContent = 'Disahkan pada ' + masa;
            tanda.classList.remove('d-none');
            document.getElementById('btnSah').disabled = true;
            document.getElementById('btnSah').textContent = 'Kehadiran Telah Direkodkan';

            Swal.fire({
                icon: 'success',
                title: 'Kehadiran Disahkan',
                html: '<strong>' + nama + '</strong><br>' + statusEl.value + '<br>Masa pengesahan: ' + masa,
                confirmButtonColor: '#0b2447'
            });
        });
    });
</script>
@endpush
