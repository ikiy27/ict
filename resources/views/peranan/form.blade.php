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
                                            <li class="breadcrumb-item"><a href="{{ route('role.index') }}">Peranan</a></li>
                                            <li class="breadcrumb-item">
                                                {{ isset($role) ? 'Kemaskini' : 'Tambah' }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->

                        <!-- [ form ] start -->
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>{{ isset($role) ? 'Kemaskini Peranan' : 'Tambah Peranan' }}</h5>
                                </div>
                                <div class="card-body">

                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success">{{ $message }}</div>
                                    @endif

                                    @if ($message = Session::get('error'))
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @endif

                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <form action="{{ isset($role) ? route('role.update', $role->id) : route('role.store') }}" method="POST">
                                        @csrf
                                        @if(isset($role))
                                            @method('PUT')
                                        @endif

                                        <div class="form-group">
                                            <label for="peranan">Nama Peranan</label>
                                            <input type="text" name="peranan" class="form-control" value="{{ old('peranan', $role->peranan ?? '') }}" required>
                                        </div>

                                        <button type="submit" class="btn btn-{{ isset($role) ? 'primary' : 'success' }} mt-3">
                                            {{ isset($role) ? 'Kemaskini' : 'Simpan' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- [ form ] end -->

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
