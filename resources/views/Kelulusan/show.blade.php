@extends('layouts.app')

@section('content')
<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">

                        <!-- [ breadcrumb ] start -->
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <h5 class="m-b-10">JKR Hulu Langat</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="{{ route('kelulusan.index') }}">Pengurusan Kelulusan</a></li>
                                            <li class="breadcrumb-item"><a href="#">Butiran Kelulusan</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->

                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Butiran Kelulusan</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Tajuk:</strong> {{ $record->tajuk ?? $record->nama_projek }}</p>
                                            <p><strong>Penerangan:</strong> {{ $record->penerangan ?? '-' }}</p>
                                            <p><strong>Pemohon:</strong> {{ $record->pemohon ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Syarikat:</strong> {{ $record->syarikat ?? '-' }}</p>
                                            <p><strong>Tarikh Permohonan:</strong> {{ $record->tarikh_permohonan }}</p>
                                            <p><strong>Lampiran:</strong>
                                                @if($record->attachment)
                                                    <a href="{{ asset('storage/' . $record->attachment) }}" target="_blank">Lihat Lampiran</a>
                                                @else
                                                    Tiada Lampiran
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Form to Update Status -->
                                    <form action="{{ route('kelulusan.updateStatus', $record->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label for="assign_to">Tugaskan Kepada</label>
                                                <select name="assign_to" id="assign_to" class="form-control" required>
                                                    <option value="">-- Sila Pilih Pegawai --</option>
                                                    @foreach($users as $user)
                                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="status">Keputusan</label>
                                                <div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="status" id="statusLulus" value="2" required>
                                                        <label class="form-check-label" for="statusLulus">
                                                            Lulus
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="status" id="statusTolak" value="3" required>
                                                        <label class="form-check-label" for="statusTolak">
                                                            Tolak
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="status" id="statusBatal" value="4" required>
                                                        <label class="form-check-label" for="statusBatal">
                                                            Batal
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="ulasan">Ulasan</label>
                                            <textarea name="ulasan" id="ulasan" class="form-control" rows="4" required></textarea>
                                        </div>

                                        <div class="text-right">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                            <a href="{{ route('kelulusan.index') }}" class="btn btn-secondary">Kembali</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection