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
                                            <li class="breadcrumb-item">
                                                <a href="{{ route('dashboard') }}"><i class="feather icon-home"></i></a>
                                            </li>
                                            <li class="breadcrumb-item">
                                                <a href="{{ route('dashboard') }}">Pengurusan Surat Permohonan</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        {{-- table index start --}}
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col">
                                            <h5>Senarai Surat Permohonan</h5>
                                        </div>
                                        <div class="col text-right">
                                            <a href="{{ route('suratPermohonan.create') }}" class="btn btn-primary">Daftar</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    {{-- Search Form --}}
                                    <!-- <div class="row mb-3">
                                        <div class="col text-right">
                                            <form action="{{ route('suratPermohonan.index') }}" method="GET" class="form-inline d-flex justify-content-end">
                                                <input type="text" name="tajuk" class="form-control mr-2" placeholder="Cari Tajuk" value="{{ request('tajuk') }}">
                                                <input type="text" name="tarikh_permohonan" class="form-control mr-2" placeholder="Cari Tarikh" value="{{ request('tarikh_permohonan') }}">
                                                <select name="status" class="form-control mr-2">
                                                    <option value="">Semua Status</option>
                                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Diluluskan</option>
                                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Baru</option>
                                                </select>
                                                <button type="submit" class="btn btn-primary">Cari</button>
                                            </form>
                                        </div>
                                    </div> -->

                                    {{-- Table --}}
                                    <div class="dt-responsive table-responsive">
                                        <table id="dom-table" class="table table-striped table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Tajuk</th>
                                                    <th>Tarikh Permohonan</th>
                                                    <th>Surat Permohonan</th>
                                                    <th>Status</th>
                                                    <th>Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $counter = 1 @endphp
                                                @foreach ($model as $item)
                                                    <tr>
                                                        <td class="col-1">{{ $counter++ }}</td>
                                                        <td>{{ $item->tajuk }}</td>
                                                        <td>{{ $item->tarikh_permohonan }}</td>
                                                        <td>
                                                            @if($item->attachment)
                                                                <a href="{{ asset('storage/' . $item->attachment) }}" target="_blank">Lihat Lampiran</a>
                                                            @else
                                                                Tiada Lampiran
                                                            @endif
                                                        </td>
                                                        <td>{{ config('optionHandler.status.' . $item->status, 'Unknown') }}</td>
                                                        <td>
                                                            <a href="{{ route('suratPermohonan.show', $item->id) }}" title="Lihat Butiran"><i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="{{ route('suratPermohonan.edit', $item->id) }}" title="Edit"><i class="bi bi-pencil-square"></i>
                                                            </a>
                                                            <form action="{{ route('suratPermohonan.destroy', $item->id) }}" 
                                                                method="POST" style="display:inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"  class="text-danger border-0 bg-transparent p-0"  title="Hapus" 
                                                                        onclick="return confirm('Adakah anda pasti?')"><i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- table index end --}}

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection