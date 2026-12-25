@extends('layouts.app')

@section('header-title', 'Parameter Keahlian')
@section('header-sub', 'Konfigurasi kategori keahlian serta bahagian, jabatan dan agensi')

@section('content')
<div class="row">
                <div class="col-xl-6 mb-4">
                    <div class="card card-accent-top h-100">
                        <div class="card-header">
                            <h6 class="card-title"><i class="bi bi-tags mr-2 text-gold"></i>Kategori Keahlian</h6>
                            <button type="button" class="btn btn-outline-navy btn-sm" onclick="Swal.fire('Tambah Kategori', 'Borang kategori baharu akan dipaparkan.', 'info');"><i class="bi bi-plus-lg mr-1"></i>Tambah</button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead><tr><th>Kategori</th><th>Keterangan</th><th>Status</th><th></th></tr></thead>
                                    <tbody>
                                        @foreach ($kategori as $k)
                                            <tr>
                                                <td class="font-weight-600">{{ $k['nama'] }}</td>
                                                <td>{{ $k['deskripsi'] }}</td>
                                                <td>@if ($k['aktif'])<span class="badge badge-hadir">Aktif</span>@else<span class="badge badge-belum">Tidak Aktif</span>@endif</td>
                                                <td class="text-nowrap">
                                                    <button type="button" class="btn btn-secondary btn-sm btn-param"><i class="bi bi-pencil mr-1"></i></button>
                                                    <button type="button" class="btn btn-warning btn-sm btn-param"><i class="bi bi-slash-circle"></i></button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 mb-4">
                    <div class="card card-accent-navy h-100">
                        <div class="card-header">
                            <h6 class="card-title"><i class="bi bi-building mr-2 text-gold"></i>Bahagian / Jabatan / Agensi</h6>
                            <button type="button" class="btn btn-outline-navy btn-sm" onclick="Swal.fire('Tambah Bahagian', 'Borang bahagian / jabatan / agensi baharu akan dipaparkan.', 'info');"><i class="bi bi-plus-lg mr-1"></i>Tambah</button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead><tr><th>Nama</th><th>Jenis</th><th>Status</th><th></th></tr></thead>
                                    <tbody>
                                        @foreach ($bahagian as $b)
                                            <tr>
                                                <td class="font-weight-600">{{ $b['nama'] }}</td>
                                                <td><span class="badge badge-wakil">{{ $b['jenis'] }}</span></td>
                                                <td>@if ($b['aktif'])<span class="badge badge-hadir">Aktif</span>@else<span class="badge badge-belum">Tidak Aktif</span>@endif</td>
                                                <td class="text-nowrap">
                                                    <button type="button" class="btn btn-secondary btn-sm btn-param"><i class="bi bi-pencil mr-1"></i></button>
                                                    <button type="button" class="btn btn-warning btn-sm btn-param"><i class="bi bi-slash-circle"></i></button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-param').forEach(function (b) {
        b.addEventListener('click', function () {
            Swal.fire('Antara muka', 'Tindakan konfigurasi akan dihubungkan kepada pangkalan data pada fasa pelaksanaan.', 'info');
        });
    });
</script>
@endpush
