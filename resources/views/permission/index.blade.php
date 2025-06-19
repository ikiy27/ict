@extends('layouts.app')

@section('content')
<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">                                                      
                                        <div class="page-header-title">
                                            <h5 class="m-b-10">Pengurusan Kebenaran</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">Kebenaran</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col">
                                            <h5>Senarai Kebenaran</h5>
                                        </div>
                                        <div class="col">
                                            <a class="btn btn-primary btn-sm float-right" href="{{ route('permission.create') }}">Tambah Kebenaran</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-striped table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Nama Kebenaran</th>
                                                    <th class="text-center">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($permissions as $index => $permission)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $permission->name }}</td>
                                                        <td class="text-center">
                                                            <a href="{{ route('permission.edit', $permission->id) }}" class="btn btn-sm btn-primary">Edit</a>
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
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
