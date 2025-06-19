@extends('layouts.app')

@section('content')
<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="container-fluid"> {{-- Add this line --}}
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
                                            <a href="{{ route('suratPermohonan.index') }}">Pengurusan Permohonan Projek</a>
                                        </li>
                                        <li class="breadcrumb-item active">Butiran Permohonan Projek</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Butiran Permohonan Projek Section -->
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Butiran Permohonan Projek</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Tajuk:</strong>
                                    <p class="mb-0">{{ $suratPermohonan->tajuk }}</p>
                                </div>
                                <div class="mb-3">
                                    <strong>Penerangan:</strong>
                                    <p class="mb-0">{{ $suratPermohonan->penerangan }}</p>
                                </div>
                                <div class="mb-3">
                                    <strong>Pemohon:</strong>
                                    <p class="mb-0">{{ $suratPermohonan->pemohon }}</p>
                                </div>
                                <div class="mb-3">
                                    <strong>Pegawai Bertugas:</strong>
                                    <p class="mb-0">
                                        {{ $suratPermohonan->assignedUser->name ?? 'Tiada' }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Syarikat:</strong>
                                    <p class="mb-0">{{ $suratPermohonan->syarikat }}</p>
                                </div>
                                <div class="mb-3">
                                    <strong>Tarikh Permohonan:</strong>
                                    <p class="mb-0">{{ $suratPermohonan->tarikh_permohonan }}</p>
                                </div>
                                <div class="mb-3">
                                    <strong>Status:</strong>
                                    <p class="mb-0">
                                        {{ config('optionHandler.status.' . $suratPermohonan->status) ?? '-' }}
                                    </p>
                                </div>
                                <div class="mb-3">
                                    <strong>Lampiran:</strong>
                                    <p class="mb-0">
                                        @if($suratPermohonan->attachment)
                                            <a href="{{ asset('storage/' . $suratPermohonan->attachment) }}" target="_blank">📎 Lihat Lampiran</a>
                                        @else
                                            Tiada Lampiran
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('suratPermohonan.index') }}" class="btn btn-outline-secondary">
                                <i class="feather icon-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Progress Section -->
                <div class="card mt-4">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">Kemaskini Status Surat Permohonan</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('progress.store', $suratPermohonan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="progress_note" class="form-label">Catatan</label>
                                <textarea name="progress_note" id="progress_note" class="form-control" rows="3" required>{{ old('progress_note') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="progress_attachment" class="form-label">Lampiran (jika ada)</label>
                                <input type="file" name="progress_attachment" id="progress_attachment" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-success">Kemaskini Status</button>
                        </form>
                    </div>
                </div>

                {{-- Senarai Kemajuan --}}
                @if($suratPermohonan->progresses && $suratPermohonan->progresses->count())
                    <div class="card mt-3">
                        <div class="card-header">
                            <h6 class="mb-0">Senarai Tindakan Pegawai</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-group">
                                @foreach($suratPermohonan->progresses as $progress)
                                    <li class="list-group-item">
                                        <strong>{{ $progress->created_at->format('d/m/Y H:i') }}</strong>:
                                        {{ $progress->progress_note }}
                                        @if($progress->progress_attachment)
                                            <br>
                                            <a href="{{ asset('storage/' . $progress->progress_attachment) }}" target="_blank">📎 Lihat Lampiran</a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection