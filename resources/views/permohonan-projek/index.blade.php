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
                                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Pengurusan Projek</a></li>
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
                                            <h5>Senarai Permohonan Projek</h5>
                                        </div>
                                        <div class="col text-right">
                                            <a href="{{ route('permohonanProjek.create') }}" class="btn btn-primary">Daftar</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="dt-responsive table-responsive">
                                        <table id="dom-table" class="table table-striped table-bordered nowrap ">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Tajuk</th>
                                                    <!-- <th>Penerangan</th> -->
                                                    <th>Tarikh Mohon</th>
                                                    <!-- <th>Pemohon</th> -->
                                                    <th>Lampiran</th>
                                                    <th>Status</th>
                                                    <th>Milestone</th>
                                                    <th>Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $counter = 1 @endphp
                                                @foreach ($model as $item)
                                                    <tr>
                                                        <td class="col-1">{{ $counter++ }}</td>
                                                        <td>{{ $item->tajuk }}</td>
                                                        <!-- <td>{{ $item->penerangan }}</td> -->
                                                        <td>{{ $item->tarikh_permohonan }}</td>
                                                        <!-- <td>{{ $item->pemohon }}</td> -->
                                                        <td>
                                                            @if($item->attachment)
                                                                <a href="{{ asset('storage/' . $item->attachment) }}" target="_blank">Lampiran</a>
                                                            @else
                                                                Tiada Lampiran
                                                            @endif
                                                        </td>
                                                        <td>{{ config('optionHandler.status.' . $item->status, 'Unknown') }}</td>
                                                        <td>
                                                            <a href="{{ route('milestone.show', $item->id) }}" class="btn btn-primary btn-sm">Milestone</a>
                                                        </td>                                                        
                                                        <td>
                                                            <a href="{{ route('permohonanProjek.show', $item->id) }}" title="Lihat Butiran"><i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="{{ route('permohonanProjek.edit', $item->id) }}" title="Edit"><i class="bi bi-pencil-square"></i>
                                                            </a>
                                                            <form action="{{ route('permohonanProjek.destroy', $item->id) }}" 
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

