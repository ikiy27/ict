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
                                            <li class="breadcrumb-item"><a href="{{ route('permission.index') }}">Kebenaran</a></li>
                                            <li class="breadcrumb-item">
                                                {{ isset($permission) ? 'Kemaskini' : 'Tambah' }}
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
                                    <h5>{{ isset($permission) ? 'Kemaskini Kebenaran' : 'Tambah Kebenaran' }}</h5>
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

                                    <form action="{{ isset($permission) ? route('permission.update', $permission->id) : route('permission.store') }}" method="POST">
                                        @csrf
                                        @if(isset($permission))
                                            @method('PUT')
                                        @endif

                                        <div class="form-group">
                                            <label for="name">Nama Kebenaran</label>
                                            <input type="text" name="name" class="form-control" value="{{ old('name', $permission->name ?? '') }}" required>
                                        </div>

                                        <button type="submit" class="btn btn-{{ isset($permission) ? 'primary' : 'success' }} mt-3">
                                            {{ isset($permission) ? 'Kemaskini' : 'Simpan' }}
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
