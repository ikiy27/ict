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
                                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                                                            class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{ route('dashboard') }}">
                                                        {{ isset($permohonanProjek) ? 'Kemaskini Surat Permohonan' : 'Daftar Surat Permohonan' }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->

                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col">
                                                <h5>{{ isset($permohonanProjek) ? 'Kemaskini Rekod Surat Permohonan' : 'Daftar Rekod Baru Surat Permohonan' }}</h5>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body">

                                        @if ($message = Session::get('success'))
                                            <div class="alert alert-success" role="alert">
                                                {{ $message }}
                                            </div>
                                        @endif

                                        @if ($message = Session::get('error'))
                                            <div class="alert alert-danger" role="alert">
                                                {{ $message }}
                                            </div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger" role="alert">
                                                <ul>
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <form action="{{ isset($permohonanProjek) ? route('permohonanProjek.update', $permohonanProjek->id) : route('permohonanProjek.store') }}" 
                                        method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @if (isset($permohonanProjek))
                                                @method('PUT')
                                            @endif

                                            <div class="form-group">
                                                <label for="tajuk">Tajuk</label>
                                                <input type="text" name="tajuk" id="tajuk" class="form-control" value="{{ old('tajuk', $permohonanProjek->tajuk ?? '') }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="penerangan">Penerangan</label>
                                                <textarea name="penerangan" id="penerangan" class="form-control" rows="4" required>{{ old('penerangan', $permohonanProjek->penerangan ?? '') }}</textarea>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-md-6">
                                                    <label for="pemohon">Pemohon</label>
                                                    <input type="text" name="pemohon" id="pemohon" class="form-control" value="{{ old('pemohon', $permohonanProjek->pemohon ?? '') }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="syarikat">Syarikat</label>
                                                    <input type="text" name="syarikat" id="syarikat" class="form-control" value="{{ old('syarikat', $permohonanProjek->syarikat ?? '') }}" required>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-md-6">
                                                    <label for="tarikh_permohonan">Tarikh Permohonan</label>
                                                    <input type="date" name="tarikh_permohonan" id="tarikh_permohonan" class="form-control" value="{{ old('tarikh_permohonan', $permohonanProjek->tarikh_permohonan ?? '') }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="attachment">Lampiran</label>
                                                    <input type="file" name="attachment" id="attachment" class="form-control-file">
                                                </div>
                                            </div>

                                            <div class="form-group text-right">
                                                <a href="{{ route('permohonanProjek.index') }}" class="btn btn-secondary">Kembali</a>
                                                <button type="submit" class="btn btn-primary">{{ isset($permohonanProjek) ? 'Kemaskini' : 'Hantar' }}</button>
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