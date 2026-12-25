@extends('layouts.app')

@section('header-title', 'Tambah / Kemas Kini Ahli')
@section('header-sub', 'Pendaftaran maklumat ahli Mesyuarat JPICT KDN')

@section('content')
<form onsubmit="return false;">
                <div class="card card-accent-navy">
                    <div class="card-header"><h6 class="card-title"><i class="bi bi-person-plus mr-2 text-gold"></i>Maklumat Ahli JPICT</h6></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Nama Penuh</label>
                                <input type="text" class="form-control" placeholder="Nama penuh mengikut kad pengenalan">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Gelaran</label>
                                <input type="text" class="form-control" placeholder="cth: Tuan / Puan / YBrs.">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jawatan</label>
                                <input type="text" class="form-control" placeholder="Jawatan semasa">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gred</label>
                                <input type="text" class="form-control" placeholder="cth: Jusa B / Khas C / F41">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bahagian / Jabatan / Agensi</label>
                                <select class="form-control jpict-select">
                                    <option value=""></option>
                                    @foreach ($bahagian as $b)
                                        <option value="{{ $b['id'] }}">{{ $b['nama'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">E-mel Rasmi</label>
                                <input type="email" class="form-control" placeholder="nama@moha.gov.my">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori Keahlian JPICT</label>
                                <select class="form-control jpict-select">
                                    <option value=""></option>
                                    @foreach ($kategori as $k)
                                        <option>{{ $k['nama'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Wakil Tetap (pilihan)</label>
                                <input type="text" class="form-control" placeholder="Nama wakil tetap bagi ahli ini">
                            </div>
                            <div class="col-md-12">
                                <div class="alert alert-info mb-0"><i class="bi bi-clock-history mr-2"></i>Sejarah kehadiran ahli dikekalkan sepenuhnya apabila jawatan atau maklumat dikemas kini.</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body border-top d-flex gap-2">
                        <button type="button" class="btn btn-gold" onclick="Swal.fire('Disimpan', 'Maklumat ahli telah dikemas kini.', 'success');"><i class="bi bi-save mr-2"></i>Simpan</button>
                        <a href="{{ route('ahli.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </form>

@endsection
