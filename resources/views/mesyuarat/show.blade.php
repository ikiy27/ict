@extends('layouts.app')

@section('header-title', 'Detail Mesyuarat')
@section('header-sub', 'Pautan kehadiran, QR Code, sesi pendaftaran dan rekod kehadiran')

@section('content')
<style>
    .qr-kotak { background: #fff; border: 1px solid var(--border); border-radius: .75rem; padding: 14px; display: inline-block; }
    #qrKehadiran img, #qrKehadiran canvas { border: 8px solid #fff; }
    .mini-stat { display: grid; grid-template-columns: repeat(4, 1fr); gap: .6rem; }
    @media (max-width: 1000px) { .mini-stat { grid-template-columns: repeat(2, 1fr); } }
    .mini-stat .kotak { background: var(--primary-light); border-radius: .6rem; padding: .6rem .8rem; }
    .mini-stat .nil { font-size: 1.1rem; font-weight: 700; color: var(--navy); }
    .mini-stat .lbl { font-size: .68rem; color: var(--secondary); }
</style>

<div class="row">
                <!-- Maklumat & QR -->
                <div class="col-xl-4 mb-4">
                    <div class="card card-accent-top h-100">
                        <div class="card-header">
                            <h6 class="card-title"><i class="bi bi-info-circle mr-2 text-gold"></i>Bil. {{ $mesyuarat['bilangan'] }}</h6>
                            @if ($mesyuarat['status'] === 'Aktif')<span class="badge badge-hadir">Sesi Dibuka</span>
                            @else<span class="badge badge-belum">Sesi Ditutup</span>@endif
                        </div>
                        <div class="card-body">
                            <dl class="info-grid">
                                <dt>Tarikh</dt><dd>{{ $mesyuarat['tarikh'] }}</dd>
                                <dt>Masa</dt><dd>{{ $mesyuarat['masa'] }}</dd>
                                <dt>Tempat</dt><dd>{{ $mesyuarat['tempat'] }}</dd>
                                <dt>Pengerusi</dt><dd>{{ $mesyuarat['pengerusi'] }}</dd>
                            </dl>

                            <hr>
                            <h6 class="card-title mb-3"><i class="bi bi-qr-code mr-2 text-gold"></i>QR Code Kehadiran</h6>
                            <div class="text-center mb-3">
                                <div class="qr-kotak"><div id="qrKehadiran"></div></div>
                            </div>
                            <label class="form-label">Pautan Kehadiran</label>
                            <div class="input-group mb-3">
                                <input type="text" id="pautanKehadiran" class="form-control" readonly value="{{ $pautan }}">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-primary" id="btnSalin"><i class="bi bi-clipboard"></i></button>
                                </div>
                            </div>

                            <div class="d-flex gap-2 flex-wrap">
                                @if ($mesyuarat['status'] === 'Aktif')
                                    <button type="button" class="btn btn-warning btn-sesi" data-tindakan="tutup"><i class="bi bi-door-closed mr-1"></i>Tutup Sesi</button>
                                @else
                                    <button type="button" class="btn btn-success btn-sesi" data-tindakan="buka"><i class="bi bi-door-open mr-1"></i>Buka Sesi</button>
                                @endif
                                <button type="button" class="btn btn-secondary"><i class="bi bi-download mr-1"></i>Muat Turun QR</button>
                                <a href="{{ route('laporan.cetak', ['jenis' => 'senarai-kehadiran', 'bentuk' => 'pdf']) }}" target="_blank" class="btn btn-outline-navy"><i class="bi bi-file-earmark-pdf mr-1"></i>Laporan Kehadiran</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rekod kehadiran -->
                <div class="col-xl-8 mb-4">
                    <div class="card card-accent-navy h-100">
                        <div class="card-header">
                            <h6 class="card-title"><i class="bi bi-list-check mr-2 text-gold"></i>Rekod Kehadiran & Pembetulan</h6>
                            <span class="text-muted-sm">Pembetulan direkodkan dalam log audit</span>
                        </div>
                        <div class="card-body">
                            <div class="mini-stat mb-3">
                                <div class="kotak"><div class="nil">{{ $stat['fizikal'] }}</div><div class="lbl">Fizikal</div></div>
                                <div class="kotak"><div class="nil">{{ $stat['online'] }}</div><div class="lbl">Dalam Talian</div></div>
                                <div class="kotak"><div class="nil">{{ $stat['wakil'] }}</div><div class="lbl">Wakil</div></div>
                                <div class="kotak"><div class="nil">{{ $stat['belum'] + $stat['tidak'] }}</div><div class="lbl">Belum / Tidak</div></div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr><th>Nama</th><th>Kategori</th><th>Status</th><th>Masa</th><th>Tindakan</th></tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($rekod as $r)
                                            <tr>
                                                <td class="font-weight-600">{{ $r['nama'] }}<div class="text-muted-sm">{{ $r['jawatan'] }}</div></td>
                                                <td>{{ $r['kategori'] }}</td>
                                                <td>
                                                    @if ($r['status'] === 'Hadir secara fizikal')<span class="badge badge-hadir">Fizikal</span>
                                                    @elseif ($r['status'] === 'Hadir secara dalam talian')<span class="badge badge-online">Dalam Talian</span>
                                                    @elseif ($r['status'] === 'Hadir melalui wakil')<span class="badge badge-wakil">Wakil</span>
                                                    @elseif ($r['status'] === 'Tidak hadir')<span class="badge badge-tidak">Tidak Hadir</span>
                                                    @else<span class="badge badge-belum">Belum</span>@endif
                                                </td>
                                                <td>{{ $r['masa'] }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-secondary btn-sm btn-betul" data-nama="{{ $r['nama'] }}" data-status="{{ $r['status'] }}"><i class="bi bi-pencil-square mr-1"></i>Pembetulan</button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-muted-sm py-4">Tiada rekod kehadiran.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Modal pembetulan rekod kehadiran -->
<div class="modal fade" id="modalBetul" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: .75rem;">
            <div class="modal-header" style="background: var(--navy); color:#fff; border-radius: .75rem .75rem 0 0;">
                <h6 class="modal-title">Pembetulan Rekod Kehadiran</h6>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p class="mb-3" id="betulAhli" style="font-weight:600; color: var(--navy);"></p>
                <label class="form-label">Status Baharu</label>
                <select id="betulStatus" class="form-control mb-3">
                    <option>Hadir secara fizikal</option>
                    <option>Hadir secara dalam talian</option>
                    <option>Hadir melalui wakil</option>
                    <option>Tidak hadir</option>
                </select>
                <label class="form-label">Catatan Audit (wajib)</label>
                <textarea id="betulNota" class="form-control" rows="3" placeholder="Cth: pembetulan atas permintaan ahli disebabkan ralat status."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-gold" id="btnSimpanBetul">Simpan Pembetulan</button>
            </div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new QRCode(document.getElementById('qrKehadiran'), {
            text: document.getElementById('pautanKehadiran').value,
            width: 170, height: 170, colorDark: '#0b2447', colorLight: '#ffffff'
        });

        document.getElementById('btnSalin').addEventListener('click', function () {
            var pautan = document.getElementById('pautanKehadiran');
            pautan.select();
            document.execCommand('copy');
            Swal.fire({ icon: 'success', title: 'Pautan disalin', timer: 1200, showConfirmButton: false });
        });

        document.querySelectorAll('.btn-sesi').forEach(function (b) {
            b.addEventListener('click', function () {
                Swal.fire('Sesi ' + (b.dataset.tindakan === 'buka' ? 'Dibuka' : 'Ditutup'),
                    'Status pendaftaran kehadiran mesyuarat telah dikemas kini.', 'success');
            });
        });

        document.querySelectorAll('.btn-betul').forEach(function (b) {
            b.addEventListener('click', function () {
                document.getElementById('betulAhli').textContent = b.dataset.nama;
                document.getElementById('betulStatus').value = b.dataset.status;
                jQuery('#modalBetul').modal('show');
            });
        });

        document.getElementById('btnSimpanBetul').addEventListener('click', function () {
            if (!document.getElementById('betulNota').value.trim()) {
                Swal.fire('Catatan diperlukan', 'Sila isi catatan audit bagi pembetulan ini.', 'warning');
                return;
            }
            jQuery('#modalBetul').modal('hide');
            Swal.fire('Pembetulan disimpan', 'Rekod kehadiran dan log audit telah dikemas kini.', 'success');
        });
    });
</script>
@endpush
