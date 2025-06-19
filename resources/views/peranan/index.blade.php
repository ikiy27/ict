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
                                            <h5 class="m-b-10">Pengurusan Peranan</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">Peranan</a></li>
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
                                            <h5>Senarai Peranan</h5>
                                        </div>
                                        <div class="col">
                                            <a class="btn btn-primary btn-sm float-right" href="{{ route('role.create') }}">Tambah Peranan</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-striped table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Nama Peranan</th>
                                                    <th>Senarai Kebenaran</th>
                                                    <th class="text-center">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($roles as $index => $role)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $role->peranan }}</td>
                                                        <td>
                                                            @if($role->permissions->isEmpty())
                                                                <a href="{{ route('role.editPermissions', $role->id) }}" class="btn btn-warning btn-sm">Tetapkan Kebenaran</a>
                                                            @else
                                                                @foreach ($role->permissions as $permission)
                                                                    <a href="{{ route('role.editPermissions', $role->id) }}" class="badge badge-info" title="Lihat & Tetapkan Kebenaran">
                                                                        {{ $permission->name }}
                                                                    </a>
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="{{ route('role.edit', $role->id) }}" class="btn btn-sm btn-primary">Edit</a>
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
