@extends('layouts.app')

@section('content')
<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">

                        <!-- Breadcrumb Section -->
                        <div class="page-header mb-4">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">JKR Hulu Langat</h5>
                                            <ul class="breadcrumb bg-transparent p-0 mb-0">
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('dashboard') }}"><i class="feather icon-home"></i></a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('permohonanProjek.index') }}">Pengurusan Permohonan Projek</a>
                                                </li>
                                                <li class="breadcrumb-item active">Butiran Permohonan Projek</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Main Card -->
                        <div class="col-sm-12">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Butiran Permohonan Projek</h5>
                                </div>
                                <div class="card-body">

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>Tajuk:</strong>
                                                <p class="mb-0">{{ $permohonanProjek->tajuk }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <strong>Penerangan:</strong>
                                                <p class="mb-0">{{ $permohonanProjek->penerangan }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <strong>Pemohon:</strong>
                                                <p class="mb-0">{{ $permohonanProjek->pemohon }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <strong>Pegawai Bertugas:</strong>
                                                <p class="mb-0">
                                                    {{ $permohonanProjek->assignedUser->name ?? 'Tiada' }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>Syarikat:</strong>
                                                <p class="mb-0">{{ $permohonanProjek->syarikat }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <strong>Tarikh Permohonan:</strong>
                                                <p class="mb-0">{{ $permohonanProjek->tarikh_permohonan }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <strong>Status:</strong>
                                                <p class="mb-0">
                                                    {{ config('optionHandler.status.' . $permohonanProjek->status) ?? '-' }}
                                                </p>
                                            </div>
                                            <div class="mb-3">
                                                <strong>Lampiran:</strong>
                                                <p class="mb-0">
                                                    @if($permohonanProjek->attachment)
                                                        <a href="{{ asset('storage/' . $permohonanProjek->attachment) }}" target="_blank">📎 Lihat Lampiran</a>
                                                    @else
                                                        Tiada Lampiran
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <a href="{{ route('permohonanProjek.index') }}" class="btn btn-outline-secondary">
                                            <i class="feather icon-arrow-left me-1"></i> Kembali
                                        </a>
                                    </div>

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
