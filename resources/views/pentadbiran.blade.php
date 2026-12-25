@extends('layouts.app')

@section('header-title', 'Pentadbiran Sistem')
@section('header-sub', 'Capaian Super Admin bagi pengurusan keseluruhan sistem')

@section('content')
<div class="card card-accent-navy mb-4">
                <div class="card-body">
                    <h6 class="card-title mb-1"><i class="bi bi-shield-lock mr-2 text-gold"></i>{{ $tajuk }}</h6>
                    <p class="text-muted-sm mb-0">Antara muka bagi {{ strtolower($tajuk) }}. Fungsi pengurusan sebenar akan dihubungkan kepada pengesahan pengguna dan audit log pada fasa pelaksanaan.</p>
                </div>
            </div>

            <div class="card card-accent-top">
                <div class="card-header">
                    <h6 class="card-title"><i class="bi bi-people mr-2 text-gold"></i>Peranan Pengguna Sistem</h6>
                    <button type="button" class="btn btn-gold btn-sm" onclick="Swal.fire('Pengguna Baharu', 'Borang pendaftaran pengguna akan dipaparkan.', 'info');"><i class="bi bi-plus-lg mr-1"></i>Tambah</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Nama</th><th>Peranan</th><th>Modul Capaian</th><th>Status</th><th>Tindakan</th></tr></thead>
                            <tbody>
                                @foreach ($peranan as $kod => $label)
                                    <tr>
                                        <td class="font-weight-600">{{ \App\Support\DemoData::namaPeranan($kod) }}</td>
                                        <td><span class="badge badge-wakil">{{ $label }}</span></td>
                                        <td class="text-muted-sm">{{ implode(', ', \App\Helpers\AccessHelper::aksesPeranan($kod)) }}</td>
                                        <td><span class="badge badge-hadir">Aktif</span></td>
                                        <td class="text-nowrap">
                                            <button type="button" class="btn btn-secondary btn-sm btn-adm"><i class="bi bi-pencil mr-1"></i>Kemas Kini</button>
                                            <button type="button" class="btn btn-warning btn-sm btn-adm"><i class="bi bi-slash-circle"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-adm').forEach(function (b) {
        b.addEventListener('click', function () {
            Swal.fire('Antara muka', 'Tindakan pentadbiran akan dihubungkan pada fasa pelaksanaan.', 'info');
        });
    });
</script>
@endpush
