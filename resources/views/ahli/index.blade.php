@extends('layouts.app')

@section('header-title', 'Pengurusan Ahli JPICT')
@section('header-sub', 'Tambah, kemas kini, nyahaktif dan import senarai ahli mesyuarat')

@section('content')
<div class="card card-accent-top">
                <div class="card-header">
                    <h6 class="card-title"><i class="bi bi-people mr-2 text-gold"></i>Senarai Ahli JPICT</h6>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button" class="btn btn-outline-navy btn-sm" data-toggle="modal" data-target="#modalImport"><i class="bi bi-file-earmark-arrow-up mr-1"></i>Import Excel / CSV</button>
                        <a href="{{ route('ahli.parameter') }}" class="btn btn-secondary btn-sm"><i class="bi bi-sliders mr-1"></i>Parameter</a>
                        <a href="{{ route('ahli.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-person-plus mr-1"></i>Tambah Ahli</a>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('ahli.index') }}" class="d-flex gap-2 flex-wrap align-items-end mb-3">
                        <div style="width: 320px;">
                            <label class="form-label">Carian</label>
                            <input type="text" name="q" class="form-control" placeholder="Nama, jawatan atau bahagian..." value="{{ request('q') }}">
                        </div>
                        <div style="width: 220px;">
                            <label class="form-label">Kategori Keahlian</label>
                            <select name="kategori" class="form-control">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategori as $k)
                                    <option value="{{ $k }}" {{ $filterKategori === $k ? 'selected' : '' }}>{{ $k }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search mr-1"></i>Cari</button>
                        <a href="{{ route('ahli.index') }}" class="btn btn-secondary">Set Semula</a>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Penuh</th><th>Jawatan</th><th>Gred</th><th>Bahagian / Agensi</th><th>E-mel</th><th>Kategori</th><th>Status</th><th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($senarai as $a)
                                    <tr>
                                        <td class="font-weight-600">{{ $a['nama'] }}<div class="text-muted-sm">{{ $a['gelaran'] }}</div></td>
                                        <td>{{ $a['jawatan'] }}</td>
                                        <td>{{ $a['gred'] }}</td>
                                        <td>{{ $a['bahagian'] }}</td>
                                        <td>{{ $a['email'] }}</td>
                                        <td><span class="badge badge-wakil">{{ $a['kategori'] }}</span></td>
                                        <td>@if ($a['aktif'])<span class="badge badge-hadir">Aktif</span>@else<span class="badge badge-belum">Tidak Aktif</span>@endif</td>
                                        <td class="text-nowrap">
                                            <a href="{{ route('ahli.create') }}" class="btn btn-secondary btn-sm"><i class="bi bi-pencil mr-1"></i>Kemas Kini</a>
                                            <button type="button" class="btn btn-{{ $a['aktif'] ? 'warning' : 'success' }} btn-sm btn-toggle" data-nama="{{ $a['nama'] }}" data-aktif="{{ $a['aktif'] ? '1' : '0' }}">
                                                {{ $a['aktif'] ? 'Nyahaktif' : 'Aktifkan' }}
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center text-muted-sm py-4">Tiada ahli sepadan carian.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="text-muted-sm mt-3 mb-0"><i class="bi bi-info-circle mr-1"></i>Sejarah kehadiran kekal walaubagaimana perubahan maklumat ahli, termasuk pertukaran jawatan dan wakil.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Modal import -->
<div class="modal fade" id="modalImport" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: .75rem;">
            <div class="modal-header" style="background: var(--navy); color:#fff; border-radius: .75rem .75rem 0 0;">
                <h6 class="modal-title">Import Senarai Ahli</h6>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <label class="form-label">Fail Excel / CSV</label>
                <input type="file" class="form-control mb-3" accept=".xlsx,.csv">
                <div class="alert alert-info mb-0">
                    Format lajur: <strong>Nama Penuh, Gelaran, Jawatan, Gred, Bahagian/Jabatan/Agensi, E-mel, Kategori Keahlian</strong>.
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-secondary mr-auto" onclick="event.preventDefault(); Swal.fire('Templat', 'Fail templat akan dimuat turun oleh pentadbir.', 'info');">Muat Turun Templat</a>
                <button type="button" class="btn btn-gold" onclick="Swal.fire('Import selesai', 'Senarai ahli telah dikemas kini.', 'success');">Import</button>
            </div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-toggle').forEach(function (b) {
        b.addEventListener('click', function () {
            var aktif = b.dataset.aktif === '1';
            Swal.fire({
                title: (aktif ? 'Nyahaktifkan' : 'Aktifkan') + ' ahli ini?',
                text: b.dataset.nama,
                icon: 'question', showCancelButton: true,
                confirmButtonText: 'Ya', cancelButtonText: 'Batal', confirmButtonColor: '#0b2447'
            }).then(function (r) { if (r.isConfirmed) Swal.fire('Berjaya', 'Status keahlian telah dikemas kini.', 'success'); });
        });
    });
</script>
@endpush
